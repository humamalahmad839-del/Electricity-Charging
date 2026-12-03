<?php

namespace App\services;

use App\Models\ChargingSession;
use Carbon\Carbon;

class ChargingSimulationService
{
public function __construct() {}

    public function getLiveProgress(ChargingSession $session): array
    {
        if ($session->charging_status !== 'InProgress') {
            return [
                'energy_delivered' => $session->energy_delivered_kwh,
                'current_soc' => $session->current_soc,
                'status' => $session->charging_status,
            ];
        }

        $startTime = Carbon::parse($session->actual_start_time);
        $elapsedHours = $startTime->diffInSeconds(now()) / 3600;

        $maxDurationHours = ($session->reservation->estimated_duration_min ?? 60) / 60;
        $elapsedHours = min($elapsedHours, $maxDurationHours);

        $connector = $session->reservation->connector;
        $vehicle = $session->reservation->vehicle;

        $vehicleMaxPower = ($connector->power_type === 'AC')
            ? $vehicle->max_ac_charging_power_kw
            : $vehicle->max_dc_charging_power_kw;

        $actualPower = min($connector->max_power_kw, $vehicleMaxPower);

        $energyDelivered = $elapsedHours * $actualPower;
        $requiredEnergy = $session->reservation->energy_required_kwh;

        $isCompleted = false;
        if ($energyDelivered >= $requiredEnergy) {
            $energyDelivered = $requiredEnergy;
            $isCompleted = true;
        }

        $batteryCapacity = $vehicle->battery_capacity_kwh ?? 75.0;
        $socAdded = ($energyDelivered / $batteryCapacity) * 100;
        $currentSoc = min($session->current_soc_at_booking + $socAdded, $session->target_soc);

        if ($isCompleted && $session->charging_status === 'InProgress') {
            $session->update([
                'energy_delivered_kwh' => round($energyDelivered, 2),
                'current_soc' => round($currentSoc, 1),
                'charging_status' => 'Completed',
                'actual_end_time' => now(),
            ]);

            // ملاحظة: حسب خطتك، عند توقف الشحن هنا لا نتحكم بتغيير حالة المقبس والشاحن فوراً إلا عند المغادرة
        }

        return [
            'energy_delivered' => round($energyDelivered, 2),
            'current_soc' => round($currentSoc, 1),
            'status' => $isCompleted ? 'Completed' : 'InProgress',
        ];
    }

    /**
     * المرحلة الثالثة: Stop Charging
     * reservation -> in progress, session -> completed, charger/connector -> لا تتغير حالتهما
     */
    public function stopChargingSession(ChargingSession $session, string $reason = 'TargetReached'): ChargingSession
    {
        $now = Carbon::now();

        $startTime = Carbon::parse($session->actual_start_time);
        $elapsedHours = min(
            $startTime->diffInSeconds($now) / 3600,
            ($session->reservation->estimated_duration_min ?? 60) / 60
        );

        $connector = $session->reservation->connector;
        $vehicle = $session->reservation->vehicle;

        if ($connector && $vehicle) {
            $vehicleMaxPower = ($connector->power_type === 'AC')
                ? $vehicle->max_ac_charging_power_kw
                : $vehicle->max_dc_charging_power_kw;

            $actualPower = min($connector->max_power_kw, $vehicleMaxPower);
            $energyDelivered = $elapsedHours * $actualPower;
            $requiredEnergy = $session->reservation->energy_required_kwh ?? 0;

            $session->energy_delivered_kwh = round(min($energyDelivered, $requiredEnergy), 2);

            $batteryCapacity = $vehicle->battery_capacity_kwh ?? 75.0;
            $socAdded = ($session->energy_delivered_kwh / $batteryCapacity) * 100;
            $session->current_soc = min(($session->current_soc ?? 0) + $socAdded, $session->target_soc);
        }

        // تحديث الجلسة إلى Completed
        $session->actual_end_time = $now;
        $session->charging_status = 'Completed';
        $session->session_end_reason = $reason;
        $session->grace_period_end_time = (clone $now)->addMinutes(10);

        $pricePerKwh = $session->reservation->station->price_per_kwh ?? 4000;
        $energyCost = $session->energy_delivered_kwh * $pricePerKwh;
        $session->final_cost = $energyCost;
        $session->save();

        // الحجز يبقى InProgress حسب خطتك
        if ($session->reservation) {
            $session->reservation->update([
                'status' => 'InProgress'
            ]);
            // الشاحن والمقبس لا تتغير حالتهما هنا
        }

        return $session;
    }

    /**
     * المرحلة الرابعة: Confirm Departure
     * reservation -> in progress, session -> نفسها (Completed), charger -> available, connector -> available
     */
    public function confirmDeparture(ChargingSession $session): array
    {
        $now = Carbon::now();
        $session->vacated_at = $now;

        $overstayFee = 0;
        if ($session->grace_period_end_time && $now->greaterThan($session->grace_period_end_time)) {
            $extraMinutes = Carbon::parse($session->grace_period_end_time)->diffInMinutes($now);
            $intervals = ceil($extraMinutes / 5);
            $overstayFee = $intervals * 0.1; 
        }

        $session->overstay_fee_accrued = $overstayFee;

        $pricePerKwh = $session->reservation->station->price_per_kwh ?? 0.4;
        $energyCost = $session->energy_delivered_kwh * $pricePerKwh;

        $finalCost = $energyCost + $overstayFee;
        $session->final_cost = $finalCost;
        $session->save();

        // تحرير الشاحن والمقبس ليصبحا Available، والحجز يبقى InProgress لحين الدفع
        if ($session->reservation) {
            $session->reservation->update(['status' => 'InProgress']);

            if ($session->reservation->connector) {
                $session->reservation->connector->update(['status' => 'AVAILABLE']);
            }
            if ($session->reservation->charger) {
                // يعتمد على حالة بقية المقابس، أو نجعله active/available
                $charger = $session->reservation->charger;
                $hasOtherBusy = $charger->connectors()->where('status', '!=', 'AVAILABLE')->exists();
                if (!$hasOtherBusy) {
                    $charger->update(['status' => 'active']);
                }
            }
        }

        return [
            'energy_delivered_kwh' => $session->energy_delivered_kwh,
            'energy_cost' => $energyCost,
            'overstay_fee' => $overstayFee,
            'final_cost' => $finalCost,
        ];
    }
}
