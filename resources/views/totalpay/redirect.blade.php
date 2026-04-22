@extends('layouts.app')

@section('content')

<div class="container mt-5">

    <div class="row justify-content-center">

        <div class="col-md-6">

            <div class="card shadow p-4 text-center">

                @if(request('status') == 'success')

                    <h3 class="text-success mb-3">Payment Successful 🎉</h3>

                    <p class="text-muted">Your TotalPay payment has been completed successfully.</p>

                    @if(session('totalpay_payment'))
                        <h5 class="mt-3">
                            Amount Paid: $
                            {{ number_format(session('totalpay_payment')['amount'], 2) }}
                        </h5>
                    @endif

                    <a href="{{ url('/') }}" class="btn btn-primary mt-4">
                        Go to Home
                    </a>

                @elseif(request('status') == 'cancel')

                    <h3 class="text-danger mb-3">Payment Cancelled ❌</h3>

                    <p class="text-muted">
                        Your TotalPay transaction was cancelled.
                    </p>

                    <a href="{{ url('/checkout') }}" class="btn btn-warning mt-4">
                        Try Again
                    </a>

                @else

                    <h3 class="text-info mb-3">Processing Payment...</h3>

                    <p class="text-muted">
                        Please wait while we confirm your TotalPay transaction.
                    </p>

                    <div class="spinner-border text-primary mt-3" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>

                    <script>
                        setTimeout(() => {
                            window.location.href = "{{ url('/totalpay/redirect?status=success') }}";
                        }, 3000);
                    </script>

                @endif

            </div>

        </div>

    </div>

</div>

@endsection