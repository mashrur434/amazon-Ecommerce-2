@extends('layouts.app')

@section('title', 'Prime Subscription')

@section('content')

<style>
    .prime-hero {
        background: linear-gradient(135deg, #000, #1a1a1a);
        color: white;
        padding: 60px 20px;
        text-align: center;
        border-radius: 10px;
    }

    .prime-title {
        font-size: 42px;
        font-weight: bold;
    }

    .prime-subtitle {
        font-size: 18px;
        opacity: 0.8;
        margin-top: 10px;
    }

    .pricing-card {
        background: white;
        border-radius: 12px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .pricing-card:hover {
        transform: translateY(-5px);
    }

    .price {
        font-size: 36px;
        font-weight: bold;
        color: #ff9900;
    }

    .feature-list {
        list-style: none;
        padding: 0;
        margin-top: 15px;
    }

    .feature-list li {
        padding: 6px 0;
        border-bottom: 1px solid #eee;
    }

    .subscribe-btn {
        margin-top: 20px;
        width: 100%;
        padding: 10px;
        border: none;
        background: #ff9900;
        color: black;
        font-weight: bold;
        border-radius: 8px;
        cursor: pointer;
    }

    .subscribe-btn:hover {
        background: #e68a00;
    }
</style>

<div class="container mt-4">

    <!-- HERO SECTION -->
    <div class="prime-hero">
        <div class="prime-title">Prime Video Subscription</div>
        <div class="prime-subtitle">
            Unlimited movies, sports & TV shows. Watch anywhere anytime.
        </div>
    </div>

    <!-- PLANS -->
    <div class="row mt-5 justify-content-center">

        <!-- Monthly Plan -->
        <div class="col-md-4">
            <div class="pricing-card">
                <h4>Monthly Plan</h4>
                <div class="price">৳199</div>

                <ul class="feature-list">
                    <li>HD Streaming</li>
                    <li>Watch on Mobile & TV</li>
                    <li>Cancel Anytime</li>
                    <li>All Movies & Sports</li>
                </ul>

                <form method="GET" action="{{ url('/prime-video/payment') }}">
                    @csrf
                    <input type="hidden" name="plan" value="monthly">
                    <button class="subscribe-btn">
                        Subscribe Now
                    </button>
                </form>
            </div>
        </div>

        <!-- Yearly Plan -->
        <div class="col-md-4">
            <div class="pricing-card">
                <h4>Yearly Plan</h4>
                <div class="price">৳1999</div>

                <ul class="feature-list">
                    <li>HD + 4K Streaming</li>
                    <li>Watch on Multiple Devices</li>
                    <li>Save 2 Months Free</li>
                    <li>All Premium Content</li>
                </ul>

              <form method="GET" action="{{ url('/prime-video/payment') }}">
    <input type="hidden" name="plan" value="yearly">
    <button class="subscribe-btn">Get Yearly Plan</button>
</form>
            </div>
        </div>

    </div>

    <!-- INFO -->
    <div class="text-center mt-5 text-muted">
        <p>After subscription you will get instant access to all Prime content.</p>
    </div>

</div>

@endsection