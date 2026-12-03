<div class="container text-center mt-5">
    <h1 class="text-success">Payment Successful! 🎉</h1>
    <p>Thank you. Your charging session #{{ $session->id }} has been paid successfully and the charger is now available.</p>
    
    {{-- توجيه الموظف إلى صفحة إدارة جلسات الشحن --}}
    <a href="{{ route('admin.sessions.index') }}" class="btn btn-primary">Back to Sessions Management</a>
</div>