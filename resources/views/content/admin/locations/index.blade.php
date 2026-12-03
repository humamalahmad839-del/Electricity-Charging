@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Locations Management</h5>
            <a href="{{ route('admin.locations.create') }}" class="btn btn-primary">Add New Location</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success m-3" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive text-nowrap">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>City / Country</th>
                        <th>Coordinates</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($locations as $location)
                        <tr>
                            <td><strong>{{ $location->id }}</strong></td>
                            <td>{{ $location->name }}</td>
                            <td>{{ $location->city }}, {{ $location->country }}</td>
                            <td><small>Lat: {{ $location->latitude }}<br>Lng: {{ $location->longitude }}</small></td>
                            <td>
                                <span class="badge bg-label-{{ $location->status == 'active' ? 'success' : 'warning' }} me-1">
                                    {{ ucfirst($location->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <a href="{{ route('admin.locations.edit', $location->id) }}" class="btn btn-sm btn-info">Edit</a>
                                    <form action="{{ route('admin.locations.destroy', $location->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No locations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection