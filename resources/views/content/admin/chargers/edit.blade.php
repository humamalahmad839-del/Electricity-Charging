@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Charger: {{ $charger->serial_number }}</h5>
            <a href="{{ route('admin.chargers.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.chargers.update', $charger->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="mb-3 col-md-6">
    <label class="form-label" for="station_id">Select Charging Station</label>
    <select id="station_id" name="station_id" class="form-select @error('station_id') is-invalid @enderror" required>
        <option value="">Choose Station...</option>
        @foreach($stations as $station)
            <option value="{{ $station->id }}" {{ old('station_id', $charger->station_id ?? '') == $station->id ? 'selected' : '' }}>
                {{ $station->name }}
            </option>
        @endforeach
    </select>
    @error('station_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ old('status', $charger->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="maintenance" {{ old('status', $charger->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="offline" {{ old('status', $charger->status) == 'offline' ? 'selected' : '' }}>Offline</option>
                            <option value="Reserved" {{ old('status', $charger->status) == 'Reserved' ? 'selected' : '' }}>Reserved</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="manufacturer">Manufacturer</label>
                        <input type="text" class="form-control @error('manufacturer') is-invalid @enderror" id="manufacturer" name="manufacturer" value="{{ old('manufacturer', $charger->manufacturer) }}" required />
                        @error('manufacturer') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="model">Model</label>
                        <input type="text" class="form-control @error('model') is-invalid @enderror" id="model" name="model" value="{{ old('model', $charger->model) }}" required />
                        @error('model') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="serial_number">Serial Number</label>
                        <input type="text" class="form-control @error('serial_number') is-invalid @enderror" id="serial_number" name="serial_number" value="{{ old('serial_number', $charger->serial_number) }}" required />
                        @error('serial_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="firmware_version">Firmware Version</label>
                        <input type="text" class="form-control @error('firmware_version') is-invalid @enderror" id="firmware_version" name="firmware_version" value="{{ old('firmware_version', $charger->firmware_version) }}" />
                        @error('firmware_version') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="max_power_kw">Max Power (kW)</label>
                        <input type="number" step="0.01" class="form-control @error('max_power_kw') is-invalid @enderror" id="max_power_kw" name="max_power_kw" value="{{ old('max_power_kw', $charger->max_power_kw) }}" required />
                        @error('max_power_kw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Charger</button>
            </form>
        </div>
    </div>
</div>
@endsection