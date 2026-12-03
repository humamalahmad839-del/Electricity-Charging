@extends('layouts/contentNavbarLayout')

@section('title', 'Reservations Management')

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Admin /</span> Charging Reservations
</h4>

{{-- Alert Messages --}}
@if(session('success'))
  <div class="alert alert-success alert-dismissible" role="alert">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

@if(session('error'))
  <div class="alert alert-danger alert-dismissible" role="alert">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
@endif

{{-- Stat Cards --}}
<div class="row g-4 mb-4">
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="content-left">
            <span>Total Reservations</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $reservations->total() }}</h4>
            </div>
          </div>
          <span class="badge bg-label-primary rounded p-2">
            <i class="bx bx-calendar bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="content-left">
            <span>Confirmed</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $reservations->where('status', 'Confirmed')->count() }}</h4>
            </div>
          </div>
          <span class="badge bg-label-success rounded p-2">
            <i class="bx bx-check-circle bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="content-left">
            <span>Cancelled</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $reservations->where('status', 'Cancelled')->count() }}</h4>
            </div>
          </div>
          <span class="badge bg-label-danger rounded p-2">
            <i class="bx bx-x-circle bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-xl-3">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <div class="content-left">
            <span>No-Shows</span>
            <div class="d-flex align-items-end mt-2">
              <h4 class="mb-0 me-2">{{ $reservations->where('status', 'NoShow')->count() }}</h4>
            </div>
          </div>
          <span class="badge bg-label-warning rounded p-2">
            <i class="bx bx-time-five bx-sm"></i>
          </span>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Reservations Table Card --}}
<div class="card">
  <h5 class="card-header">All Vehicle Reservations</h5>
  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
          <th>ID</th>
          <th>User</th>
          <th>Vehicle</th>
          <th>Station / Charger</th>
          <th>SOC (Current &rarr; Target)</th>
          <th>Est. Duration</th>
          <th>Start Time</th>
          <th>Status</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse($reservations as $res)
          <tr>
            <td><strong>#{{ $res->id }}</strong></td>
            <td>
              <div class="d-flex flex-column">
                <span class="fw-semibold">{{ $res->user->full_name ?? 'N/A' }}</span>
                <small class="text-muted">{{ $res->user->email ?? '' }}</small>
                @if(($res->user->no_show_count ?? 0) > 0)
                  <span class="badge bg-label-warning mt-1">No-Show Count: {{ $res->user->no_show_count }}</span>
                @endif
              </div>
            </td>
            <td>
              <span>{{ $res->vehicle->make ?? '' }} {{ $res->vehicle->model ?? 'Vehicle #' . $res->vehicle_id }}</span>
              <br><small class="text-muted">Type: {{ $res->vehicle->connector_type ?? 'N/A' }}</small>
            </td>
            <td>
              <span class="fw-bold">{{ $res->station->name ?? 'Station #' . $res->station_id }}</span>
              <br><small class="text-muted">Charger #{{ $res->charger_id }} (Connector #{{ $res->connector_id }})</small>
            </td>
            <td>
              <span class="badge bg-label-info">{{ $res->current_soc_at_booking }}% &rarr; {{ $res->target_soc }}%</span>
              <br><small class="text-muted">{{ $res->energy_required_kwh }} kWh</small>
            </td>
            <td>{{ $res->estimated_duration_min }} mins</td>
            <td>
              <span>{{ \Carbon\Carbon::parse($res->start_time)->format('Y-m-d H:i') }}</span>
              <br><small class="text-danger">Deadline: {{ \Carbon\Carbon::parse($res->arrival_deadline)->format('H:i') }}</small>
            </td>
            <td>
              @if($res->status === 'Confirmed')
                <span class="badge bg-label-success me-1">Confirmed</span>
              @elseif($res->status === 'Cancelled')
                <span class="badge bg-label-danger me-1">Cancelled</span>
                <br><small class="text-muted">By: {{ $res->cancelled_by }}</small>
              @elseif($res->status === 'NoShow')
                <span class="badge bg-label-warning me-1">No Show</span>
              @else
                <span class="badge bg-label-primary me-1">{{ $res->status }}</span>
              @endif
            </td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                <div class="dropdown-menu">
                  @if($res->status === 'Confirmed')
                    <button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#cancelModal{{ $res->id }}">
                      <i class="bx bx-x me-1"></i> Cancel Reservation
                    </button>
                  @endif
                  @can('sessions.view')
                      <a href="{{ route('admin.sessions.index') }}" class="btn btn-sm btn-label-info mb-1" title="View Related Sessions">
                          <i class="bx bx-bolt me-1"></i> Sessions
                      </a>
                  @endcan
                  
                  @if($res->status === 'Confirmed')
                    <form action="{{ route('admin.sessions.start', $res->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-success">
                            <i class="bx bx-play-circle me-1"></i> Start Charging
                        </button>
                    </form>
                @endif
                  
                @if($res->user && $res->user->is_booking_blocked)
                    <form action="{{ route('admin.users.unblock', $res->user->id) }}" method="POST">
                      @csrf
                      <button type="submit" class="dropdown-item text-success">
                        <i class="bx bx-check-shield me-1"></i> Unblock User
                      </button>
                    </form>
                  @endif
                </div>
              </div>

              {{-- Cancel Modal --}}
              @if($res->status === 'Confirmed')
                <div class="modal fade" id="cancelModal{{ $res->id }}" tabindex="-1" aria-hidden="true">
                  <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                      <form action="{{ route('admin.reservations.cancel', $res->id) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                          <h5 class="modal-title">Cancel Reservation #{{ $res->id }}</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <p>Are you sure you want to cancel this reservation for <strong>{{ $res->user->name ?? 'User' }}</strong>?</p>
                          <div class="mb-3">
                            <label for="reason" class="form-label">Cancellation Reason</label>
                            <input type="text" name="reason" class="form-control" placeholder="E.g., User requested via phone or station maintenance" required>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-danger">Confirm Cancellation</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="9" class="text-center py-4 text-muted">No reservations found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer d-flex justify-content-end">
    {{ $reservations->links() }}
  </div>
</div>
@endsection