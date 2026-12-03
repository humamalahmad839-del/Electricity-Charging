@extends('layouts/contentNavbarLayout')

@section('title', 'Sessions Needing Stop')

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Admin / Charging Sessions /</span> Target Reached Alert
</h4>

@if(session('success'))
  <div class="alert alert-success alert-dismissible" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

<div class="card border-warning">
  <div class="card-header d-flex justify-content-between align-items-center bg-label-warning">
    <h5 class="mb-0 text-warning"><i class="bx bx-bell me-1"></i> Sessions Needing Immediate Stop</h5>
    <a href="{{ route('admin.sessions.index') }}" class="btn btn-secondary btn-sm">All Sessions</a>
  </div>
  <div class="table-responsive text-nowrap">
    <table class="table">
      <thead>
        <tr>
          <th>Session ID</th>
          <th>User & Vehicle</th>
          <th>Target SOC</th>
          <th>Current SOC</th>
          <th>Energy Delivered</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sessions as $session)
          <tr>
            <td><strong>#{{ $session->id }}</strong></td>
            <td>{{ $session->reservation->user->name ?? 'User' }} ({{ $session->reservation->vehicle->model ?? '' }})</td>
            <td><span class="badge bg-label-primary">{{ $session->target_soc }}%</span></td>
            <td><span class="badge bg-label-success fw-bold">{{ $session->current_soc }}%</span></td>
            <td>{{ number_format($session->energy_delivered_kwh, 2) }} kWh</td>
            <td>
              @can('sessions.update')
                <form action="{{ route('admin.sessions.stop', $session->id) }}" method="POST">
                  @csrf
                  <input type="hidden" name="reason" value="TargetReached">
                  <button type="submit" class="btn btn-warning btn-sm">
                    <i class="bx bx-stop-circle me-1"></i> Stop Charging Now
                  </button>
                </form>
              @endcan
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center py-4 text-muted">No sessions currently waiting for manual stop.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection