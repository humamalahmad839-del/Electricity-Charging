@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Charging Stations (EVSEs) Management</h5>
            <a href="{{ route('admin.chargers.create') }}" class="btn btn-primary">Add New Charger</a>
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
                        <th>Station</th>
                        <th>Manufacturer / Model</th>
                        <th>Serial Number</th>
                        <th>Max Power</th>
                        <th>Connector</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    @forelse($chargers as $charger)
                        <tr>
                            <td><strong>{{ $charger->id }}</strong></td>
                            <td>{{ $charger->station->name ?? 'N/A' }}</td>
                            <td>{{ $charger->manufacturer }} - {{ $charger->model }}</td>
                            <td><code>{{ $charger->serial_number }}</code></td>
                            <td><span class="badge bg-label-info">{{ $charger->max_power_kw }} kW</span></td>
                            <td>
                                    @forelse($charger->connectors as $connector)
                                        <span class="badge bg-label-secondary mb-1">
                                            #{{ $connector->connector_number }} : {{ $connector->connector_type }} 
                                            ({{ $connector->power_type }} - {{ $connector->max_power_kw }}kW)
                                            <span class="text-{{ $connector->status == 'active' ? 'success' : 'warning' }}">
                                                [{{ $connector->status }}]
                                            </span>
                                        </span><br>
                                    @empty
                                        <span class="text-muted small">No Connectors Added</span>
                                    @endforelse
                            </td>
                            <td>
                                <span class="badge bg-label-{{ $charger->status == 'active' ? 'success' : 'warning' }}">
                                    {{ ucfirst($charger->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.chargers.edit', $charger->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.chargers.destroy', $charger->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No chargers found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection