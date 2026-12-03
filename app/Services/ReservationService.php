<?php

namespace App\services;

use App\Models\Charger;
use App\Models\Connector;
use App\Models\Reservation;
use App\Models\Vehicle;
use Carbon\Carbon;
use Exception;

class ReservationService
{
  public function __construct() {}

    public function calculateRequiredEnergy(float $batteryCapacity, float $currentSoc, float $targetSoc): float
    {
        return ($batteryCapacity * ($targetSoc - $currentSoc)) / 100;
    }

    public function calculateActualPower(Connector $connector, Vehicle $vehicle, string $powerType): float
    {
        $vehicleMaxPower = ($powerType === 'AC') ? $vehicle->max_ac_charging_power_kw : $vehicle->max_dc_charging_power_kw;
        return min($connector->max_power_kw, $vehicleMaxPower);
    }

    public function calculateDurationMinutes(float $requiredEnergy, float $actualPower): int
    {
        if ($actualPower <= 0) return 0;
        $hours = $requiredEnergy / $actualPower;
        return (int) ceil($hours * 60);
    }

    public function getCompatibleConnectors(int $stationId, Vehicle $vehicle): array
    {
        $chargers = Charger::where('station_id', $stationId)
            ->where('status', 'active')
            ->with('connectors')
            ->get();

        $compatibleOptions = [];

        foreach ($chargers as $ch) {
            foreach ($ch->connectors as $connector) {
                $isSupported = ($connector->connector_type === $vehicle->connector_type);

                // هنا يمكننا لاحقاً إضافة فحص تداخل الأوقات (Time-Overlap) بدلاً من الاعتماد المطلق على status المقبس فقط
                if ($isSupported && strtoupper($connector->status) === 'AVAILABLE') {
                    $compatibleOptions[] = [
                        'charger_id' => $ch->id,
                        'charger_model' => $ch->model,
                        'max_power_kw' => $ch->max_power_kw,
                        'connector_id' => $connector->id,
                        'connector_number' => $connector->connector_number,
                        'connector_type' => $connector->connector_type,
                        'power_type' => $connector->power_type,
                        'charger_object' => $ch,
                        'connector_object' => $connector,
                    ];
                }
            }
        }

        return $compatibleOptions;
    }

    public function createReservation(array $data): Reservation
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            throw new Exception("Unauthenticated user.");
        }

        if ($user->is_booking_blocked || ($user->no_show_count ?? 0) >= 3) {
            throw new Exception("Booking is temporarily blocked due to 3 consecutive no-shows or late cancellations.");
        }

        $vehicle = Vehicle::findOrFail($data['vehicle_id']);

        if ($data['target_soc'] <= $data['current_soc_at_booking']) {
            throw new Exception("Target SOC must be greater than Current SOC.");
        }

        $compatibleOptions = $this->getCompatibleConnectors($data['station_id'], $vehicle);

        if (empty($compatibleOptions)) {
            throw new Exception("No compatible chargers found in this station for your vehicle.");
        }

        $selectedOption = null;
        if (!empty($data['charger_id']) && !empty($data['connector_id'])) {
            foreach ($compatibleOptions as $option) {
                if ($option['charger_id'] == $data['charger_id'] && $option['connector_id'] == $data['connector_id']) {
                    $selectedOption = $option;
                    break;
                }
            }
            if (!$selectedOption) {
                throw new Exception("The selected charger/connector is not available.");
            }
        } else {
            $selectedOption = $compatibleOptions[0];
        }

        $charger = $selectedOption['charger_object'];
        $connector = $selectedOption['connector_object'];

        $requiredEnergy = $this->calculateRequiredEnergy(
            $vehicle->battery_capacity,
            $data['current_soc_at_booking'],
            $data['target_soc']
        );

        $actualPower = $this->calculateActualPower($connector, $vehicle, $connector->power_type);
        $durationMinutes = $this->calculateDurationMinutes($requiredEnergy, $actualPower);

        $startTime = Carbon::parse($data['start_time']);
        $arrivalDeadline = (clone $startTime)->addMinutes(10);
        $estimatedEndTime = (clone $startTime)->addMinutes($durationMinutes);

        // 1. المرحلة الأولى: إنشاء الحجز (Reservation Creation) -> Reservation -> Confirmed فقط
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'vehicle_id' => $vehicle->id,
            'station_id' => $data['station_id'],
            'charger_id' => $charger->id,
            'connector_id' => $connector->id,
            'start_time' => $startTime,
            'arrival_deadline' => $arrivalDeadline,
            'current_soc_at_booking' => $data['current_soc_at_booking'],
            'target_soc' => $data['target_soc'],
            'energy_required_kwh' => $requiredEnergy,
            'estimated_duration_min' => $durationMinutes,
            'estimated_end_time' => $estimatedEndTime,
            'status' => 'Confirmed',
        ]);

        // تم إلغاء تعديل حالة الشاحن والمقبس هنا لتبقى متاحة للحجوزات المستقبلية الأخرى

        return $reservation;
    }

    public function cancelReservation(Reservation $reservation, string $cancelledBy = 'User', ?string $reason = null): bool
    {
        if ($reservation->status !== 'Confirmed') {
            throw new Exception("Reservation cannot be cancelled because it is not active.");
        }

        $startTime = Carbon::parse($reservation->start_time);
        $now = Carbon::now();
        $isLateCancellation = $now->diffInMinutes($startTime, false) < 60;

        $reservation->status = 'Cancelled';
        $reservation->cancelled_by = $cancelledBy;
        $reservation->cancellation_reason = $reason ?? ($isLateCancellation ? 'LateCancellation' : 'UserCancelled');
        $reservation->save();

        if ($cancelledBy === 'User' && $isLateCancellation) {
            $user = $reservation->user;
            $user->no_show_count = ($user->no_show_count ?? 0) + 1;
            if ($user->no_show_count >= 3) {
                $user->is_booking_blocked = true;
            }
            $user->save();
        }

        return true;
    }
}
