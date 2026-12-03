@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Vehicle')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800">Edit Vehicle #{{ $vehicle->id }}</h1>
            <p class="text-muted small mb-0">Owner: {{ $vehicle->user->first_name ?? '' }} {{ $vehicle->user->last_name ?? '' }} ({{ $vehicle->user->email ?? '' }})</p>
        </div>
        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-outline-secondary">Cancel</a>
    </div>

    <div class="card border-0 shadow-sm col-lg-10 mx-auto">
        <div class="card-body p-4">
            <form action="{{ route('admin.vehicles.update', $vehicle) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="row g-3">
                    <!-- Manufacturer / Make -->
                    <div class="col-md-6">
                        <label for="make" class="form-label fw-semibold">Manufacturer / Make <span class="text-danger">*</span></label>
                        <input type="text" name="make" id="make" 
                               class="form-control @error('make') is-invalid @enderror" 
                               value="{{ old('make', $vehicle->make ?? $vehicle->manufacturer) }}" required>
                        @error('make')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Model -->
                    <div class="col-md-6">
                        <label for="model" class="form-label fw-semibold">Model <span class="text-danger">*</span></label>
                        <input type="text" name="model" id="model" 
                               class="form-control @error('model') is-invalid @enderror" 
                               value="{{ old('model', $vehicle->model) }}" required>
                        @error('model')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- License Plate -->
                    <div class="col-md-6">
                        <label for="license_plate" class="form-label fw-semibold">License Plate</label>
                        <input type="text" name="license_plate" id="license_plate" 
                               class="form-control @error('license_plate') is-invalid @enderror" 
                               placeholder="e.g. ABC-1234"
                               value="{{ old('license_plate', $vehicle->license_plate) }}">
                        @error('license_plate')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- VIN Number -->
                    <div class="col-md-6">
                        <label for="vin" class="form-label fw-semibold">VIN Number</label>
                        <input type="text" name="vin" id="vin" 
                               class="form-control @error('vin') is-invalid @enderror" 
                               placeholder="17-character VIN"
                               value="{{ old('vin', $vehicle->vin) }}">
                        @error('vin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Year -->
                    <div class="col-md-4">
                        <label for="model_year" class="form-label fw-semibold">Manufacture Year <span class="text-danger">*</span></label>
                        <input type="number" name="model_year" id="model_year" 
                               class="form-control @error('model_year') is-invalid @enderror" 
                               value="{{ old('model_year', $vehicle->model_year ?? $vehicle->year) }}" required>
                        @error('model_year')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Battery Capacity -->
                    <div class="col-md-4">
                        <label for="battery_capacity_kwh" class="form-label fw-semibold">Battery Capacity (kWh) <span class="text-danger">*</span></label>
                        <input type="number" step="0.1" name="battery_capacity_kwh" id="battery_capacity_kwh" 
                               class="form-control @error('battery_capacity_kwh') is-invalid @enderror" 
                               value="{{ old('battery_capacity_kwh', $vehicle->battery_capacity_kwh ?? $vehicle->battery_capacity) }}" required>
                        @error('battery_capacity_kwh')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Connector Type -->
                    <div class="col-md-4">
                        <label for="connector_type" class="form-label fw-semibold">Connector Type <span class="text-danger">*</span></label>
                        <select name="connector_type" id="connector_type" class="form-select @error('connector_type') is-invalid @enderror" required>
                            @foreach(['Type 2', 'CCS2', 'CHAdeMO', 'Tesla Supercharger'] as $type)
                                <option value="{{ $type }}" {{ old('connector_type', $vehicle->connector_type) == $type ? 'selected' : '' }}>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                        @error('connector_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Max AC Charging Power -->
                    <div class="col-md-6">
                        <label for="max_ac_charging_power_kw" class="form-label fw-semibold">Max AC Power (kW)</label>
                        <input type="number" step="0.1" name="max_ac_charging_power_kw" id="max_ac_charging_power_kw" 
                               class="form-control @error('max_ac_charging_power_kw') is-invalid @enderror" 
                               placeholder="e.g. 11.0"
                               value="{{ old('max_ac_charging_power_kw', $vehicle->max_ac_charging_power_kw) }}">
                        @error('max_ac_charging_power_kw')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Max DC Charging Power -->
                    <div class="col-md-6">
                        <label for="max_dc_charging_power_kw" class="form-label fw-semibold">Max DC Power (kW)</label>
                        <input type="number" step="0.1" name="max_dc_charging_power_kw" id="max_dc_charging_power_kw" 
                               class="form-control @error('max_dc_charging_power_kw') is-invalid @enderror" 
                               placeholder="e.g. 150.0"
                               value="{{ old('max_dc_charging_power_kw', $vehicle->max_dc_charging_power_kw) }}">
                        @error('max_dc_charging_power_kw')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Is Default Switch -->
                    <div class="col-12 mt-4">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_default" id="is_default" value="1" 
                                   {{ old('is_default', $vehicle->is_default) ? 'checked' : '' }}>
                            <label class="form-check-label fw-semibold" for="is_default">Set as default vehicle for this user</label>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="col-12 d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('admin.vehicles.index') }}" class="btn btn-light">Cancel</a>
                        <button type="submit" class="btn btn-primary px-4">Update Vehicle</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection