<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChargingSession;
use App\Models\Connector;
use App\Models\Reservation;
use App\Models\Vehicle;
use App\Services\ChargerService;
use App\services\ChargingSimulationService;
use App\services\ReservationService;
use Illuminate\Http\Request;

class ChargingSessionManagementController extends Controller
{

    public function __construct(protected ChargingSimulationService $simulationService, protected ReservationService $reservationService, protected ChargerService $chargerService) {}

    /**
     * عرض جميع جلسات الشحن
     */
    public function index(ChargingSimulationService $service)
    {
        // 1. استبدال get() بـ paginate() لتقسيم الصفحات
        $sessions = ChargingSession::with(['reservation.vehicle', 'reservation.connector','payment', 'reservation'])
            ->latest()
            ->paginate(10); // يمكنك تغيير الرقم 10 حسب عدد العناصر التي تريدها في الصفحة

        // 2. استخدام through() بدلاً من transform() لكي تحافظ على كائن الـ Paginator
        $sessions->through(function ($session) use ($service) {
            $liveProgress = $service->getLiveProgress($session);

            // حقن القيم الحية المؤقتة
            $session->live_energy = $liveProgress['energy_delivered'];
            $session->live_soc = $liveProgress['current_soc'];
            $session->live_status = $liveProgress['status'];

            return $session;
        });

        return view('content.admin.sessions.index', compact('sessions'));
    }

    /**
     * عرض الجلسات التي بلغت الهدف وتحتاج لإيقاف يدوي من المدير (Need Manager Stop)
     */
    public function needsStop()
    {
        // $this->authorize('sessions.view');

        $sessions = ChargingSession::where('charging_status', 'InProgress')
            ->whereColumn('current_soc', '>=', 'target_soc')
            ->with(['reservation.user', 'reservation.vehicle', 'reservation.station', 'reservation.charger'])
            ->get();

        return view('content.admin.sessions.needs_stop', compact('sessions'));
    }

    /**
     * تأكيد وصول السائق وبدء جلسة الشحن (Start Charging)
     */
    public function startFromReservation(Reservation $reservation)
    {
        // 1. التحقق من عدم تكرار الجلسة
        $existingSession = ChargingSession::where('reservation_id', $reservation->id)->first();
        if ($existingSession) {
            return redirect()->back()->with('error', 'A charging session has already been started for this reservation.');
        }

        // 2. التحقق من أن الحالة هي confirmed
        if (strtolower(trim($reservation->status)) !== 'confirmed') {
            return redirect()->back()->with('error', 'Only confirmed reservations can be started.');
        }

        // 3. حساب القدرة الفعلية لتخزينها في العمود الإجباري
        $connector = $reservation->connector;
        $vehicle = $reservation->vehicle;

        $vehicleMaxPower = ($connector && $connector->power_type === 'AC')
            ? ($vehicle->max_ac_charging_power_kw ?? 0)
            : ($vehicle->max_dc_charging_power_kw ?? 0);

        $actualPower = min($connector->max_power_kw ?? 0, $vehicleMaxPower);

        // 4. إنشاء جلسة الشحن مع تمرير actual_power_kw
        $session = ChargingSession::create([
            'reservation_id'    => $reservation->id,
            'station_id'        => $reservation->station_id,
            'charger_id'        => $reservation->charger_id,
            'connector_id'      => $reservation->connector_id,
            'user_id'           => $reservation->user_id,
            'actual_start_time' => now(),
            'current_soc'       => $reservation->current_soc_at_booking,
            'target_soc'        => $reservation->target_soc,
            'actual_power_kw'   => $actualPower, // <-- تم إضافتها هنا لحل الخطأ
            'charging_status'   => 'InProgress',
        ]);

        // 5. تحديث الحجز والمقابس
        $reservation->update(['status' => 'InProgress']);

        if ($reservation->connector) {
            $reservation->connector->update(['status' => 'CHARGING']);
        }

        if ($reservation->charger) {
            $reservation->charger->update(['status' => 'charging']);
        }

        return redirect()->back()->with('success', 'Charging session started successfully.');
    }


    /**
     * إيقاف الشحن يدوياً عبر مدير المحطة (Stop Charging)
     */
    public function stopCharging(Request $request, $id)
    {
        // $this->authorize('sessions.update');

        try {
            $session = ChargingSession::findOrFail($id);
            $reason = $request->input('reason', 'TargetReached');

            $this->simulationService->stopChargingSession($session, $reason);

            return back()->with('success', "Charging session #{$session->id} stopped. Grace period (10 mins) started.");
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * تأكيد مغادرة السيارة وحساب التكلفة النهائية (Confirm Departure)
     */
    public function confirmDeparture(Request $request, $id)
    {
        // $this->authorize('sessions.update');

        try {
            $session = ChargingSession::findOrFail($id);

            $result = $this->simulationService->confirmDeparture($session);

            return back()->with('success', "Departure confirmed. Final cost: $" . number_format($result['final_cost'], 2));
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
