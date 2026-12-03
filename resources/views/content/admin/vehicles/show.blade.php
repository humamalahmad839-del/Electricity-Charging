@extends('layouts/contentNavbarLayout')

@section('title', 'Vehicle Details')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header & Action Buttons -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Vehicle #{{ $vehicle->id }} Details</h1>
            <p class="text-muted small mb-0">
                {{ $vehicle->make ?? $vehicle->manufacturer }} {{ $vehicle->model }} ({{ $vehicle->model_year ?? $vehicle->year }})
            </p>
        </div>
        <div class="gap-2">
            <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary">Back to List</a>
            <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-primary">Edit Vehicle</a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Vehicle Info Card -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">Vehicle Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th class="ps-0 text-muted" style="width: 45%;">Manufacturer / Make:</th>
                                <td class="fw-bold">{{ $vehicle->make ?? $vehicle->manufacturer }}</td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Model:</th>
                                <td class="fw-bold">{{ $vehicle->model }}</td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Manufacture Year:</th>
                                <td>{{ $vehicle->model_year ?? $vehicle->year }}</td>
                            </tr>
                            <!-- الحقول الجديدة: رقم اللوحة والـ VIN -->
                            <tr>
                                <th class="ps-0 text-muted">License Plate:</th>
                                <td>
                                    <span class="badge bg-label-dark text-uppercase">
                                        {{ $vehicle->license_plate ?? 'N/A' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">VIN Number:</th>
                                <td><code>{{ $vehicle->vin ?? 'N/A' }}</code></td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Battery Capacity:</th>
                                <td>{{ $vehicle->battery_capacity_kwh ?? $vehicle->battery_capacity }} kWh</td>
                            </tr>
                            <!-- الحقول الجديدة: أقصى قدرة شحن AC و DC -->
                            <tr>
                                <th class="ps-0 text-muted">Max AC Charging Power:</th>
                                <td>
                                    <span class="badge bg-label-info">
                                        {{ $vehicle->max_ac_charging_power_kw ? $vehicle->max_ac_charging_power_kw . ' kW' : 'N/A' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Max DC Charging Power:</th>
                                <td>
                                    <span class="badge bg-label-warning">
                                        {{ $vehicle->max_dc_charging_power_kw ? $vehicle->max_dc_charging_power_kw . ' kW' : 'N/A' }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Connector Type:</th>
                                <td><span class="badge bg-info text-dark">{{ $vehicle->connector_type ?? 'N/A' }}</span></td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Default Vehicle:</th>
                                <td>
                                    @if($vehicle->is_default)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <th class="ps-0 text-muted">Registered At:</th>
                                <td>{{ $vehicle->created_at?->format('Y-m-d H:i') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Owner Info Card -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">Owner Details</h5>
                </div>
                <div class="card-body">
                    @if($vehicle->user)
                        <table class="table table-borderless">
                            <tbody>
                                <tr>
                                    <th class="ps-0 text-muted" style="width: 35%;">User ID:</th>
                                    <td>#{{ $vehicle->user->id }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 text-muted">Full Name:</th>
                                    <td class="fw-bold">{{ $vehicle->user->full_name }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 text-muted">Email:</th>
                                    <td>{{ $vehicle->user->email }}</td>
                                </tr>
                                <tr>
                                    <th class="ps-0 text-muted">Phone:</th>
                                    <td>{{ $vehicle->user->phone ?? 'N/A' }}</td>
                                </tr>
                            </tbody>
                        </table>
                    @else
                        <p class="text-muted">No owner information associated with this vehicle.</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Charging Sessions -->
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="card-title mb-0 text-primary">Recent Charging Sessions</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#Session ID</th>
                                    <th>Station</th>
                                    <th>Started At</th>
                                    <th>Energy Consumed</th>
                                    <th>Total Cost</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehicle->chargingSessions ?? [] as $session)
                                    <tr>
                                        <td>#{{ $session->id }}</td>
                                        <td>{{ $session->station->name ?? 'N/A' }}</td>
                                        <td>{{ $session->started_at?->format('Y-m-d H:i') }}</td>
                                        <td>{{ number_format($session->energy_consumed, 2) }} kWh</td>
                                        <td>${{ number_format($session->total_cost, 2) }}</td>
                                        <td>
                                            <span class="badge bg-{{ $session->status === 'completed' ? 'success' : ($session->status === 'active' ? 'primary' : 'warning') }}">
                                                {{ ucfirst($session->status) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No charging sessions logged for this vehicle.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection