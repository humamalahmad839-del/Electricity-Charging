@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Charging Station: {{ $station->name }}</h5>
            <a href="{{ route('admin.stations.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.stations.update', $station->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="location_id">Select Location</label>
                        <select id="location_id" name="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
                            <option value="">Choose Location...</option>
                            @foreach($locations as $location)
                                <option value="{{ $location->id }}" {{ old('location_id', $station->location_id) == $location->id ? 'selected' : '' }}>
                                    {{ $location->name }} ({{ $location->city }}, {{ $location->country }})
                                </option>
                            @endforeach
                        </select>
                        @error('location_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="name">Station Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $station->name) }}" required />
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="price_per_kwh">Price per kWh ($)</label>
                        <input type="number" step="0.01" class="form-control @error('price_per_kwh') is-invalid @enderror" id="price_per_kwh" name="price_per_kwh" value="{{ old('price_per_kwh', $station->price_per_kwh) }}" required />
                        @error('price_per_kwh') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $station->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="maintenance" {{ old('status', $station->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                            <option value="closed" {{ old('status', $station->status) == 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Station</button>
            </form>
        </div>
    </div>
</div>
@endsection