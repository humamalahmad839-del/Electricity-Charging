@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Charging Stations (Sites) Management</h5>
            <a href="{{ route('admin.stations.create') }}" class="btn btn-primary">Add New Station</a>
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
                        <th>Station Name</th>
                        <th>Location (City)</th>
                        <th>Price / kWh</th>
                        <th>Chargers Count</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stations as $station)
                        <tr>
                            <td><strong>{{ $station->id }}</strong></td>
                            <td>{{ $station->name }}</td>
                            <td>{{ $station->location->name ?? 'N/A' }} ({{ $station->location->city ?? '' }})</td>
                            <td><span class="badge bg-label-success">${{ number_format($station->price_per_kwh, 2) }} / kWh</span></td>
                            <td><span class="badge bg-label-info">{{ $station->chargers->count() }} Chargers</span></td>
                            <td>
                                <span class="badge bg-label-{{ $station->status == 'active' ? 'success' : 'danger' }}">
                                    {{ ucfirst($station->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.stations.edit', $station->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.stations.destroy', $station->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No charging stations found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection