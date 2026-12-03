<div class="container text-center mt-5">
    <h1 class="text-danger">Payment Cancelled ❌</h1>
    <p>Your payment process was interrupted. You must complete the payment to close the session.</p>
    <a href="{{ route('stripe.checkout', $session->id) }}" class="btn btn-warning">Try Again</a>
</div>