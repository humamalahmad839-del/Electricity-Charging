@extends('layouts/contentNavbarLayout')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Connectors Management</h5>
            <a href="{{ route('admin.connectors.create') }}" class="btn btn-primary">Add New Connector</a>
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
                        <th>Charger (Serial)</th>
                        <th>Connector #</th>
                        <th>Type & Power</th>
                        <th>Max Power</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($connectors as $connector)
                        <tr>
                            <td><strong>{{ $connector->id }}</strong></td>
                            <td>{{ $connector->charger->serial_number ?? 'N/A' }}</td>
                            <td>Connector #{{ $connector->connector_number }}</td>
                            <td>
                                <span class="badge bg-label-secondary">{{ $connector->connector_type }}</span>
                                <span class="badge bg-label-dark">{{ $connector->power_type }}</span>
                            </td>
                            <td><span class="badge bg-label-info">{{ $connector->max_power_kw }} kW</span></td>
                            <td>
                                <span class="badge bg-label-{{ $connector->status == 'AVAILABLE' ? 'success' : 'warning' }}">
                                    {{ $connector->status }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.connectors.edit', $connector->id) }}" class="btn btn-sm btn-info">Edit</a>
                                <form action="{{ route('admin.connectors.destroy', $connector->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No connectors found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection