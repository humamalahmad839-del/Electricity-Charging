<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\ChargingSession;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Station;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class Analytics extends Controller
{
public function index(Request $request)
    {
        $stationId = $request->input('station_id');
        $fromDate  = $request->input('from_date');
        $toDate    = $request->input('to_date');

        $startAt = $fromDate ? Carbon::parse($fromDate)->startOfDay() : null;
        $endAt   = $toDate ? Carbon::parse($toDate)->endOfDay() : null;

        $stations = Station::orderBy('name')->get();

        // 1) فلترة الحجوزات
        $reservationsQuery = Reservation::query()
            ->when($stationId, fn($q) => $q->where('station_id', $stationId))
            ->when($startAt, fn($q) => $q->where('created_at', '>=', $startAt))
            ->when($endAt, fn($q) => $q->where('created_at', '<=', $endAt));

        $totalReservations     = (clone $reservationsQuery)->count();
        $confirmedReservations = (clone $reservationsQuery)->where('status', 'Confirmed')->count();
        $inProgressCount       = (clone $reservationsQuery)->where('status', 'InProgress')->count();
        $completedReservations = (clone $reservationsQuery)->where('status', 'Completed')->count();

        // 2) فلترة الجلسات
        $sessionsQuery = ChargingSession::query()
            ->when($stationId, function ($q) use ($stationId) {
                $q->whereHas('reservation', fn($rq) => $rq->where('station_id', $stationId));
            })
            ->when($startAt, fn($q) => $q->where('created_at', '>=', $startAt))
            ->when($endAt, fn($q) => $q->where('created_at', '<=', $endAt));

        $totalSessions     = (clone $sessionsQuery)->count();
        $totalEnergyKwh    = round((float) (clone $sessionsQuery)->sum('energy_delivered_kwh'), 2);
        $totalOverstayFees = round((float) (clone $sessionsQuery)->sum('overstay_fee_accrued'), 2);

        // 3) فلترة المدفوعات / الإيرادات
        $paymentsQuery = Payment::query()
            ->whereRaw('LOWER(status) = ?', ['paid'])
            ->when($stationId, function ($q) use ($stationId) {
                $q->whereHas('chargingSession.reservation', fn($rq) => $rq->where('station_id', $stationId));
            })
            ->when($startAt, fn($q) => $q->where('created_at', '>=', $startAt))
            ->when($endAt, fn($q) => $q->where('created_at', '<=', $endAt));

        $totalRevenue    = round((float) (clone $paymentsQuery)->sum('total_amount'), 2);
        $totalEnergyCost = round((float) (clone $paymentsQuery)->sum('energy_cost'), 2);
        $paymentsCount   = (clone $paymentsQuery)->count();

        // 4) عدد المستخدمين
        $totalUsers = User::count();

        // 5) آخر الحجوزات والجلسات لعرضها في التقرير
        $recentReservations = (clone $reservationsQuery)
            ->with(['user', 'station', 'charger'])
            ->latest()
            ->take(8)
            ->get();

        // 6) بيانات الإيرادات حسب الأشهر (لرسم بياني واضح)
        $monthlyLabels = [];
        $monthlyRevenue = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthStart = Carbon::create(now()->year, $m, 1)->startOfMonth();
            $monthEnd   = (clone $monthStart)->endOfMonth();

            $monthlyLabels[] = $monthStart->format('M');
            $monthlyRevenue[] = round((float) Payment::query()
                ->whereRaw('LOWER(status) = ?', ['paid'])
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->when($stationId, function ($q) use ($stationId) {
                    $q->whereHas('chargingSession.reservation', fn($rq) => $rq->where('station_id', $stationId));
                })
                ->sum('total_amount'), 2);
        }

        return view('content.dashboard.dashboards-analytics', compact(
            'stations',
            'stationId',
            'fromDate',
            'toDate',
            'totalUsers',
            'totalReservations',
            'confirmedReservations',
            'inProgressCount',
            'completedReservations',
            'totalSessions',
            'totalEnergyKwh',
            'totalOverstayFees',
            'totalRevenue',
            'totalEnergyCost',
            'paymentsCount',
            'recentReservations',
            'monthlyLabels',
            'monthlyRevenue'
        ));
    }
}
