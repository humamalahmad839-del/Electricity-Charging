@extends('layouts/contentNavbarLayout')

@section('title', 'Vehicles Management')

@section('content')
<div class="container-fluid px-4 py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Vehicles Management</h1>
            <p class="text-muted small mb-0">Overview and management of all registered user vehicles.</p>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Filters & Search Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.vehicles.index') }}" class="row g-3">
                <div class="col-md-5">
                    <label for="search" class="form-label small text-muted">Search Vehicle or Owner</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by model, make, VIN, plate, user name or email..." 
                           value="{{ request('search') }}">
                </div>
                <div class="col-md-4">
                    <label for="connector_type" class="form-label small text-muted">Filter by Connector</label>
                    <select name="connector_type" id="connector_type" class="form-select">
                        <option value="">All Connector Types</option>
                        <option value="Type 2" {{ request('connector_type') == 'Type 2' ? 'selected' : '' }}>Type 2</option>
                        <option value="CCS2" {{ request('connector_type') == 'CCS2' ? 'selected' : '' }}>CCS2</option>
                        <option value="CHAdeMO" {{ request('connector_type') == 'CHAdeMO' ? 'selected' : '' }}>CHAdeMO</option>
                        <option value="Tesla Supercharger" {{ request('connector_type') == 'Tesla Supercharger' ? 'selected' : '' }}>Tesla Supercharger</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                    <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Vehicles Table Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#ID</th>
                            <th>Vehicle</th>
                            <th>License Plate / VIN</th>
                            <th>Owner</th>
                            <th>Battery</th>
                            <th>Max Power (AC/DC)</th>
                            <th>Connector</th>
                            <th>Default</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $vehicle)
                            <tr>
                                <td>#{{ $vehicle->id }}</td>
                                <td>
                                    <div class="fw-bold">{{ $vehicle->make ?? $vehicle->manufacturer }} {{ $vehicle->model }}</div>
                                    <small class="text-muted">Year: {{ $vehicle->model_year ?? $vehicle->year }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold text-uppercase">{{ $vehicle->license_plate ?? 'N/A' }}</div>
                                    <small class="text-muted text-monospace">{{ $vehicle->vin ? Str::limit($vehicle->vin, 10) : 'No VIN' }}</small>
                                </td>
                                <td>
                                    @if($vehicle->user)
                                        <div class="fw-semibold">{{ $vehicle->user->full_name ?? '' }}</div>
                                        <small class="text-muted">{{ $vehicle->user->email }}</small>
                                    @else
                                        <span class="text-muted">Unknown User</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">
                                        {{ number_format($vehicle->battery_capacity_kwh ?? $vehicle->battery_capacity, 1) }} kWh
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-column gap-1">
                                        <span class="badge bg-label-info" style="font-size: 0.75rem;">
                                            AC: {{ $vehicle->max_ac_charging_power_kw ? $vehicle->max_ac_charging_power_kw . ' kW' : 'N/A' }}
                                        </span>
                                        <span class="badge bg-label-warning" style="font-size: 0.75rem;">
                                            DC: {{ $vehicle->max_dc_charging_power_kw ? $vehicle->max_dc_charging_power_kw . ' kW' : 'N/A' }}
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ $vehicle->connector_type ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    @if($vehicle->is_default)
                                        <span class="badge bg-success">Yes</span>
                                    @else
                                        <span class="badge bg-secondary">No</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('admin.vehicles.show', $vehicle) }}" class="btn btn-outline-primary" title="View Details">
                                            View
                                        </a>
                                        <a href="{{ route('admin.vehicles.edit', $vehicle) }}" class="btn btn-outline-secondary" title="Edit Vehicle">
                                            Edit
                                        </a>
                                        <button type="button" class="btn btn-outline-danger" 
                                                onclick="if(confirm('Are you sure you want to delete this vehicle?')) document.getElementById('delete-vehicle-{{ $vehicle->id }}').submit();">
                                            Delete
                                        </button>
                                    </div>
                                    <form id="delete-vehicle-{{ $vehicle->id }}" action="{{ route('admin.vehicles.destroy', $vehicle) }}" method="POST" class="d-none">
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-muted">No vehicles found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($vehicles->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $vehicles->links() }}
            </div>
        @endif
    </div>
</div>
@endsection