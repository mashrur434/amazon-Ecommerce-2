@extends('layouts.app')

@section('title', 'Payment')

@section('content')

<style>
    .payment-box {
        max-width: 700px;
        margin: auto;
        background: #fff;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }

    .plan-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .price {
        font-size: 28px;
        font-weight: bold;
        color: #ff9900;
    }

    .section-title {
        font-weight: bold;
        margin-top: 20px;
        margin-bottom: 10px;
    }

    .pay-btn {
        width: 100%;
        padding: 10px;
        border: none;
        border-radius: 8px;
        font-weight: bold;
    }

    .stripe-btn {
        background: #635bff;
        color: white;
    }

    .paypal-btn {
        background: #ffc439;
        color: black;
    }
</style>

<div class="container mt-5">

    <div class="payment-box">

        <h3 class="text-center mb-4">Complete Your Subscription</h3>

        <!-- PLAN INFO -->
        <div class="plan-box text-center">
            <h5>Selected Plan</h5>

            @if($plan == 'monthly')
                <div class="price">৳199 / Month</div>
            @else
                <div class="price">৳1999 / Year</div>
            @endif

            <p class="text-muted">Prime Video Unlimited Access</p>
        </div>

        <!-- STRIPE SECTION -->
        <div class="section-title">Pay with Card (Stripe)</div>

        <form action="{{ url('/prime-video/stripe/pay') }}" method="POST" id="stripe-form">
            @csrf
            <input type="hidden" name="plan" value="{{ $plan }}">

            <input type="text" class="form-control mb-2" placeholder="Card Holder Name" required>

            <!-- Stripe Card Element Placeholder -->
            <div id="card-element" class="form-control p-3 mb-3">
                Stripe Card Element will load here
            </div>

            <button type="submit" class="pay-btn stripe-btn">
                Pay with Stripe
            </button>
        </form>

        <hr>

        <!-- PAYPAL SECTION -->
        <div class="section-title">Pay with PayPal</div>

        <form action="{{ url('/prime-video/paypal/pay') }}" method="POST">
            @csrf
            <input type="hidden" name="plan" value="{{ $plan }}">

            <button type="submit" class="pay-btn paypal-btn">
                Pay with PayPal
            </button>
        </form>

        <p class="text-center text-muted mt-3">
            Secure payment processed by PayPal & Stripe
        </p>

    </div>

</div>

@endsection