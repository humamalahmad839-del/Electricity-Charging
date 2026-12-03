@extends('layouts/contentNavbarLayout')

@section('title', 'Charging Sessions Management')

@section('content')
<h4 class="fw-bold py-3 mb-4">
  <span class="text-muted fw-light">Admin /</span> Charging Sessions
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

{{-- Table Card --}}
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h5 class="mb-0">All Live & Completed Charging Sessions</h5>
    @can('sessions.view')
      <a href="{{ route('admin.sessions.needs_stop') }}" class="btn btn-warning btn-sm">
        <i class="bx bx-bell me-1"></i> Target Reached Sessions
      </a>
    @endcan
  </div>

  <div class="table-responsive text-nowrap">
    <table class="table table-hover">
      <thead>
        <tr>
            <th>Session ID</th>
            <th>User & Vehicle</th>
            <th>Station / Charger</th>
            <th>SOC Progress</th>
            <th>Energy Delivered</th>
            <th>Final Cost</th> {{-- <-- أضفنا عمود التكلفة هنا --}}
            <th>Session Status</th>
            <th>Actions</th>
        </tr>
      </thead>
      <tbody class="table-border-bottom-0">
        @forelse($sessions as $session)
          <tr>
            <td><strong>#{{ $session->id }}</strong></td>
            <td>
              <span class="fw-semibold">{{ $session->reservation->user->name ?? 'User' }}</span>
              <br><small class="text-muted">{{ $session->reservation->vehicle->make ?? '' }} {{ $session->reservation->vehicle->model ?? '' }}</small>
            </td>
            <td>
              <span>{{ $session->reservation->station->name ?? 'Station' }}</span>
              <br><small class="text-muted">Charger #{{ $session->reservation->charger_id }}</small>
            </td>
            <td>
              {{-- استخدام live_soc بدلاً من current_soc الثابتة --}}
              <div class="d-flex align-items-center">
                <span class="me-2">{{ number_format($session->live_soc, 1) }}% / {{ $session->target_soc }}%</span>
              </div>
              <div class="progress" style="height: 6px; width: 100px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ ($session->live_soc / $session->target_soc) * 100 }}%;" aria-valuenow="{{ $session->live_soc }}" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </td>
            {{-- استخدام live_energy بدلاً من energy_delivered_kwh الثابتة --}}
            <td><strong>{{ number_format($session->live_energy, 2) }} kWh</strong></td>
                <td>
                    @if($session->final_cost !== null)
                        <strong class="text-success">${{ number_format($session->final_cost, 2) }}</strong>
                                
                        {{-- عرض تفاصيل إضافية إذا كان هناك رسوم تأخير Overstay Fees --}}
                        @if($session->overstay_fee_accrued > 0)
                            <br><small class="text-danger" title="Includes Overstay Fees">
                                (Energy: ${{ number_format($session->final_cost - $session->overstay_fee_accrued, 2) }} + Fee: ${{ number_format($session->overstay_fee_accrued, 2) }})
                            </small>
                        @endif
                    @else
                        <span class="text-muted">Calculated on departure</span>
                    @endif
                </td>
            <td>
              {{-- استخدام live_status المحدثة ديناميكياً --}}
              @if($session->live_status === 'InProgress')
                @if($session->live_soc >= $session->target_soc)
                  <span class="badge bg-label-warning blink">Target Reached</span>
                @else
                  <span class="badge bg-label-primary">In Progress</span>
                @endif
              @else
                <span class="badge bg-label-success">Completed</span>
                @if($session->vacated_at)
                  <br><small class="text-muted">Vacated</small>
                @endif
              @endif
            </td>
            <td>
              <div class="dropdown">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                <div class="dropdown-menu">
                  
                  {{-- زر إيقاف الشحن يدويًا (يتطلب صلاحية sessions.update) --}}
                  @can('sessions.update')
                    @if($session->live_status === 'InProgress')
                      <form action="{{ route('admin.sessions.stop', $session->id) }}" method="POST">
                        @csrf
                        <input type="hidden" name="reason" value="ManagerStop">
                        <button type="submit" class="dropdown-item text-warning">
                          <i class="bx bx-stop-circle me-1"></i> Stop Charging
                        </button>
                      </form>
                    @endif

                    {{-- زر تأكيد المغادرة وتوليد الفاتورة --}}
                    @if($session->live_status === 'Completed' && !$session->vacated_at)
                      <form action="{{ route('admin.sessions.confirm_departure', $session->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="dropdown-item text-success">
                          <i class="bx bx-log-out me-1"></i> Confirm Departure
                        </button>
                      </form>
                    @endif
                  @endcan

                  <td>
                      {{-- إذا كانت الجلسة مكتملة (Completed) --}}
                      @if($session->charging_status === 'Completed')
                                    
                          {{-- افترض أن لديك علاقة أو حقل يتحقق من حالة الدفع مثل payments --}}
                          @if($session->payment && strtolower($session->payment->status) === 'paid')
                              <span class="badge bg-success">Paid ($ {{ $session->final_cost }})</span>
                          @else
                              {{-- زر الدفع عبر Stripe يظهر للموظف ليقوم بتحصيل المبلغ من السائق --}}
                              <form action="{{ route('stripe.checkout', $session->id) }}" method="POST" style="display:inline;">
                                  @csrf
                                  
                                  <button type="submit" class="btn btn-sm btn-primary" title="Process Stripe Payment">
                                      <i class="fab fa-stripe"></i> Pay ($ {{ $session->final_cost }})
                                  </button>
                              </form>
                          @endif
                            
                      @else
                          <span class="text-muted">In Progress...</span>
                      @endif
                  </td>

                </div>
              </div>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-4 text-muted">No charging sessions found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  <div class="card-footer d-flex justify-content-end">
    {{ $sessions->links() }}
  </div>
</div>
@endsection