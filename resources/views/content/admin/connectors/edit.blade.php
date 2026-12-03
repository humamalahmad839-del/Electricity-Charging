@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Connector #{{ $connector->connector_number }}</h5>
            <a href="{{ route('admin.connectors.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.connectors.update', $connector->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="charger_id">Select Charger (EVSE)</label>
                        <select id="charger_id" name="charger_id" class="form-select @error('charger_id') is-invalid @enderror" required>
                            <option value="">Choose Charger...</option>
                            @foreach($chargers as $charger)
                                <option value="{{ $charger->id }}" {{ old('charger_id', $connector->charger_id) == $charger->id ? 'selected' : '' }}>
                                    {{ $charger->manufacturer }} {{ $charger->model }} (SN: {{ $charger->serial_number }})
                                </option>
                            @endforeach
                        </select>
                        @error('charger_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="connector_number">Connector Number</label>
                        <input type="number" class="form-control @error('connector_number') is-invalid @enderror" id="connector_number" name="connector_number" value="{{ old('connector_number', $connector->connector_number) }}" min="1" required />
                        @error('connector_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="connector_type">Connector Type</label>
                        <select id="connector_type" name="connector_type" class="form-select @error('connector_type') is-invalid @enderror" required>
                            <option value="CCS2" {{ old('connector_type', $connector->connector_type) == 'CCS2' ? 'selected' : '' }}>CCS2</option>
                            <option value="Type 2" {{ old('connector_type', $connector->connector_type) == 'Type 2' ? 'selected' : '' }}>Type 2</option>
                            <option value="CHAdeMO" {{ old('connector_type', $connector->connector_type) == 'CHAdeMO' ? 'selected' : '' }}>CHAdeMO</option>
                            <option value="Tesla Supercharger" {{ old('connector_type', $connector->connector_type) == 'Tesla Supercharger' ? 'selected' : '' }}>Type 1</option>
                        </select>
                        @error('connector_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="power_type">Power Type</label>
                        <select id="power_type" name="power_type" class="form-select @error('power_type') is-invalid @enderror" required>
                            <option value="DC" {{ old('power_type', $connector->power_type) == 'DC' ? 'selected' : '' }}>DC (Fast Charging)</option>
                            <option value="AC" {{ old('power_type', $connector->power_type) == 'AC' ? 'selected' : '' }}>AC (Standard Charging)</option>
                        </select>
                        @error('power_type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-4">
                        <label class="form-label" for="max_power_kw">Max Power (kW)</label>
                        <input type="number" step="0.01" class="form-control @error('max_power_kw') is-invalid @enderror" id="max_power_kw" name="max_power_kw" value="{{ old('max_power_kw', $connector->max_power_kw) }}" required />
                        @error('max_power_kw') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="mb-3 col-md-4">
                    <label class="form-label" for="status">Status</label>
                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                        <option value="AVAILABLE" {{ old('status', $connector->status) == 'AVAILABLE' ? 'selected' : '' }}>AVAILABLE</option>
                        <option value="CHARGING" {{ old('status', $connector->status) == 'CHARGING' ? 'selected' : '' }}>CHARGING</option>
                        <option value="MAINTENANCE" {{ old('status', $connector->status) == 'MAINTENANCE' ? 'selected' : '' }}>MAINTENANCE</option>
                        <option value="FAULTED" {{ old('status', $connector->status) == 'FAULTED' ? 'selected' : '' }}>FAULTED</option>
                    </select>
                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <button type="submit" class="btn btn-primary">Update Connector</button>
            </form>
        </div>
    </div>
</div>
@endsection