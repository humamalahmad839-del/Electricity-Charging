<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReservationRequest;
use App\Models\Reservation;
use App\Models\Vehicle;
use App\services\ReservationService;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function __construct(protected ReservationService $reservationService) {}

    /**
     * إنشاء حجز جديد وتطبيق قواعد الاختيار التلقائي للشاحن وحساب الطاقة
     */
    /**
     * 1. عرض الشواحن والمقابس المتوافقة المتاحة للمستخدم ليختار منها
     */
    public function getCompatibleChargers(Request $request)
    {
        $request->validate([
            'station_id' => 'required|exists:stations,id',
            'vehicle_id' => 'required|exists:vehicles,id',
        ]);

        $vehicle = Vehicle::findOrFail($request->vehicle_id);
        $options = $this->reservationService->getCompatibleConnectors($request->station_id, $vehicle);

        return response()->json([
            'success' => true,
            'data' => array_map(function($opt) {
                return [
                    'charger_id' => $opt['charger_id'],
                    'charger_model' => $opt['charger_model'],
                    'max_power_kw' => $opt['max_power_kw'],
                    'connector_id' => $opt['connector_id'],
                    'connector_number' => $opt['connector_number'],
                    'connector_type' => $opt['connector_type'],
                    'power_type' => $opt['power_type'],
                ];
            }, $options)
        ]);
    }

    /**
     * 2. إنشاء حجز جديد
     */
    public function store(ReservationRequest $request)
    {
        try {
            $reservation = $this->reservationService->createReservation($request->validated());

            return response()->json([
                'success' => true,
                'message' => 'Reservation created successfully.',
                'data' => $reservation->load(['station', 'charger', 'connector', 'vehicle'])
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * 3. استعراض الحجوزات الخاصة بالسائق الحالي فقط
     */
    public function index()
    {
        $user = auth('sanctum')->user();
        $reservations = Reservation::where('user_id', $user->id)
            ->with(['station', 'charger', 'connector', 'vehicle'])
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $reservations
        ]);
    }

    /**
     * 4. إلغاء الحجز من قبل السائق
     */
    public function cancel(Request $request, $id)
    {
        try {
            $user = auth('sanctum')->user();
            $reservation = Reservation::where('user_id', $user->id)->findOrFail($id);

            $this->reservationService->cancelReservation($reservation, 'User', $request->input('reason'));

            return response()->json([
                'success' => true,
                'message' => 'Reservation cancelled successfully.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 400);
        }
    }
}
