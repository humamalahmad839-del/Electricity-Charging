@extends('layouts/contentNavbarLayout')

@section('title', 'Dashboard - EV Charging Analytics')

@section('content')
{{-- Filter Bar by Station and Date --}}
<div class="card mb-6">
    <div class="card-body">
        <form method="GET" action="{{ route('dashboard') }}" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label for="station_id" class="form-label">Station</label>
                <select name="station_id" id="station_id" class="form-select">
                    <option value="">All Stations</option>
                    @foreach($stations as $station)
                        <option value="{{ $station->id }}" {{ (string) $stationId === (string) $station->id ? 'selected' : '' }}>
                            {{ $station->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label for="from_date" class="form-label">From Date</label>
                <input type="date" name="from_date" id="from_date" value="{{ $fromDate }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label for="to_date" class="form-label">To Date</label>
                <input type="date" name="to_date" id="to_date" value="{{ $toDate }}" class="form-control">
            </div>

            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- General Statistics Cards --}}
<div class="row">
    <div class="col-lg-3 col-md-6 col-6 mb-6">
        <div class="card h-100">
            <div class="card-body">
                <span class="fw-medium d-block mb-1">Total Users</span>
                <h3 class="card-title mb-2">{{ number_format($totalUsers) }}</h3>
                <small class="text-muted">Registered platform users</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6 mb-6">
        <div class="card h-100">
            <div class="card-body">
                <span class="fw-medium d-block mb-1">Total Reservations</span>
                <h3 class="card-title mb-2">{{ number_format($totalReservations) }}</h3>
                <small class="text-success fw-medium">Completed: {{ $completedReservations }} | Active: {{ $inProgressCount }}</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6 mb-6">
        <div class="card h-100">
            <div class="card-body">
                <span class="fw-medium d-block mb-1">Charging Sessions & Energy</span>
                <h3 class="card-title mb-2">{{ number_format($totalSessions) }}</h3>
                <small class="text-info fw-medium">Energy: {{ number_format($totalEnergyKwh, 2) }} kWh</small>
            </div>
        </div>
    </div>

    <div class="col-lg-3 col-md-6 col-6 mb-6">
        <div class="card h-100">
            <div class="card-body">
                <span class="fw-medium d-block mb-1">Total Paid Revenue</span>
                <h3 class="card-title text-success mb-2">${{ number_format($totalRevenue, 2) }}</h3>
                <small class="text-muted">Paid txns: {{ $paymentsCount }} | Overstay: ${{ number_format($totalOverstayFees, 2) }}</small>
            </div>
        </div>
    </div>
</div>

{{-- Monthly Revenue Summary + Recent Reservations --}}
<div class="row">
    <div class="col-lg-5 mb-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title m-0">Monthly Revenue ({{ now()->year }})</h5>
                <span class="badge bg-label-primary">USD</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-borderless">
                        <thead>
                            <tr>
                                <th>Month</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($monthlyLabels as $index => $label)
                                <tr>
                                    <td>{{ $label }}</td>
                                    <td class="text-end fw-medium">${{ number_format($monthlyRevenue[$index], 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-7 mb-6">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title m-0">Recent Reservations</h5>
                <span class="badge bg-label-info">{{ $recentReservations->count() }} records</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Station</th>
                                <th>Status</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentReservations as $res)
                                <tr>
                                    <td>{{ $res->id }}</td>
                                    <td>{{ optional($res->user)->name ?? '—' }}</td>
                                    <td>{{ optional($res->station)->name ?? '—' }}</td>
                                    <td>
                                        <span class="badge bg-label-primary">{{ $res->status }}</span>
                                    </td>
                                    <td>{{ optional($res->created_at)->format('Y-m-d H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No reservations match the selected filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection