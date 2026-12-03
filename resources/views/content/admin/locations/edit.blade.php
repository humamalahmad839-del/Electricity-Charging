@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Location: {{ $location->name }}</h5>
            <a href="{{ route('admin.locations.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.locations.update', $location->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="name">Location Name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $location->name) }}" required />
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>

                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="status">Status</label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror">
                            <option value="active" {{ old('status', $location->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $location->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            <option value="maintenance" {{ old('status', $location->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-6">
                        <label class="form-label" for="address">Address</label>
                        <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address', $location->address) }}" required />
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="city">City</label>
                        <input type="text" class="form-control @error('city') is-invalid @enderror" id="city" name="city" value="{{ old('city', $location->city) }}" required />
                        @error('city') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="country">Country</label>
                        <input type="text" class="form-control @error('country') is-invalid @enderror" id="country" name="country" value="{{ old('country', $location->country) }}" required />
                        @error('country') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>
                </div>

                <div class="row">
                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="latitude">Latitude</label>
                        <input type="text" class="form-control @error('latitude') is-invalid @enderror" id="latitude" name="latitude" value="{{ old('latitude', $location->latitude) }}" required />
                        @error('latitude') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="longitude">Longitude</label>
                        <input type="text" class="form-control @error('longitude') is-invalid @enderror" id="longitude" name="longitude" value="{{ old('longitude', $location->longitude) }}" required />
                        @error('longitude') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="postal_code">Postal Code</label>
                        <input type="text" class="form-control @error('postal_code') is-invalid @enderror" id="postal_code" name="postal_code" value="{{ old('postal_code', $location->postal_code) }}" />
                        @error('postal_code') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>

                    <div class="mb-3 col-md-3">
                        <label class="form-label" for="timezone">Timezone</label>
                        <input type="text" class="form-control @error('timezone') is-invalid @enderror" id="timezone" name="timezone" value="{{ old('timezone', $location->timezone) }}" />
                        @error('timezone') <div class="invalid-feedback">{{ $message }}</div> @error
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Update Location</button>
            </form>
        </div>
    </div>
</div>
@endsection