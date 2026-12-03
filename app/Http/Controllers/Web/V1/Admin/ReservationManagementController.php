<?php

namespace App\Http\Controllers\Web\V1\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\User;
use App\services\ReservationService;
use Illuminate\Http\Request;

class ReservationManagementController extends Controller
{
    public function __construct(protected ReservationService $reservationService) {}

    /**
     * عرض جميع الحجوزات في لوحة التحكم للإدارة
     */
    public function index()
    {
        $reservations = Reservation::with(['user', 'vehicle', 'station', 'charger', 'connector'])
            ->latest()
            ->paginate(15);

        return view('content.admin.reservations.index', compact('reservations'));
    }

    /**
     * إلغاء الحجز بواسطة الإدارة
     */
    public function cancelByAdmin(Request $request, $id)
    {
        try {
            $reservation = Reservation::findOrFail($id);
            $reason = $request->input('reason', 'Admin Cancellation');

            $this->reservationService->cancelReservation($reservation, 'Manager', $reason);

            return back()->with('success', 'Reservation cancelled successfully by admin.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * إعادة تفعيل إمكانية الحجز للمستخدم المحظور (Unblock User)
     */
    public function unblockUser($userId)
    {
        $user = User::findOrFail($userId);
        $user->update([
            'is_booking_blocked' => false,
            'no_show_count' => 0
        ]);

        return back()->with('success', "User {$user->name} has been unblocked successfully.");
    }
}
