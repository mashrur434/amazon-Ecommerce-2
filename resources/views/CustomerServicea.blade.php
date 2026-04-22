@extends('layouts.app')

@section('title', 'Amazon')
@section('content')

<nav class="amazon-header">
    <div class="container-fluid px-3">
        <div class="d-flex align-items-center justify-content-between gap-3">

            <!-- Amazon Logo -->
            <a href="#" class="d-flex align-items-center text-decoration-none">
                <span class="amazon-logo">amazon<span>.</span></span>
            </a>

            <!-- Deliver to Bangladesh -->
            <div class="d-flex align-items-center gap-1 text-white deliver-to">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <small>Deliver to</small><br>
                    <strong>Bangladesh</strong>
                </div>
            </div>

            <!-- All + Search Bar -->
            <div class="d-flex flex-grow-1 mx-3 search-input">
                <div class="input-group">
                    <button class="btn btn-light dropdown-toggle px-3" type="button" data-bs-toggle="dropdown">
                        All
                    </button>
                    <input type="text" class="form-control" placeholder="Search Amazon" style="height: 42px;">
                    <button class="btn btn-warning px-4">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>

            <!-- Right Side Items - Equally Spaced -->
            <div class="d-flex align-items-center gap-4 text-white nav-item">

                <!-- Language -->
                <div class="header-link text-center">
                    <strong>EN</strong>
                </div>

                <!-- Account -->
                <div class="header-link text-center">
                    <small> {{ Auth::user()->name }}</small><br>
                    <strong>Account & Lists</strong>
                </div>

                <!-- Returns & Orders -->
                <div class="header-link text-center">
                    <small>Returns</small><br>
                    <strong>& Orders</strong>
                </div>

                <!-- Cart -->
                <div class="header-link d-flex align-items-center gap-1 position-relative">
                    <i class="fas fa-shopping-cart fa-2x"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark fw-bold">0</span>
                    <div class="ms-1">
                        <small>Cart</small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>
<div class="bg-dark py-2 text-white small">
    <div class="container-fluid px-3">
        <div class="d-flex align-items-center gap-4">
            <button class="btn btn-dark d-flex align-items-center gap-2">
                <i class="fas fa-bars"></i> <span>All</span>
            </button>
            <a href="{{ route('deals.category') }}" class="text-white text-decoration-none">Today's Deals</a>
            <a href="{{ route('prime.video') }}" class="text-white text-decoration-none">Prime Video</a>
            <a href="{{ route('prime.video') }}" class="text-white text-decoration-none">Buy Again</a>
            <a href="{{ route('customer.service') }}" class="text-white text-decoration-none">Customer Service</a>
            <a href="{{ route('registry') }}" class="text-white text-decoration-none">Registry</a>
            <a href="{{ route('gift.cards') }}" class="text-white text-decoration-none">Gift Cards</a>
            <a href="{{ route('prime.video') }}" class="text-white text-decoration-none">Sell</a>
        </div>
    </div>
</div>
    


<div class="header">
    <div class="container">
        <h1>Welcome to Amazon Customer Service</h1>
        <p>We can help you take care of most things here, sign in to get started.</p>
    </div>
</div>

<section>
<div class="container mt-4 pb-5">
    <div class="row g-4">

        <!-- Row 1 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#f0f0f0;">
                    <img src="https://m.media-amazon.com/images/G/01/gno/sprites/help-icon-delivery.png" 
                         alt="Delivery" style="width:40px;">
                </div>
                <div>
                    <div class="card-title">A delivery, order or return</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#e6f0ff; color:#0066c0;">
                    <i class="fas fa-arrow-right"></i>
                </div>
                <div>
                    <div class="card-title">Help with signing in</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#fff0e6;">
                    <span style="font-size:28px; font-weight:bold; color:#ff9900;">prime</span>
                </div>
                <div>
                    <div class="card-title">Prime</div>
                </div>
            </div>
        </div>

        <!-- Row 2 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#f0f0f0;">
                    <i class="fas fa-tablet-alt fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">Kindle, Fire, Alexa, or other Amazon devices</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#fff0e6; color:#ff9900;">
                    <i class="fas fa-play-circle fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">eBooks, Prime Videos, Music, or Games</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#f0f0f0;">
                    <i class="fas fa-credit-card fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">Payment, charges or gift cards</div>
                </div>
            </div>
        </div>

        <!-- Row 3 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#f0f0f0;">
                    <i class="fas fa-lock fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">Address, security & privacy</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#e6f0ff; color:#0066c0;">
                    <i class="fas fa-user fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">Memberships, subscriptions or communications</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#e6f0ff; color:#0066c0;">
                    <i class="fas fa-universal-access fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">Accessibility</div>
                </div>
            </div>
        </div>

        <!-- Row 4 -->
        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#e6f0ff; color:#0066c0;">
                    <i class="fas fa-question-circle fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">Something else</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="service-card">
                <div class="icon-box" style="background:#f0f0f0;">
                    <i class="fas fa-exclamation-triangle fa-2x"></i>
                </div>
                <div>
                    <div class="card-title">Report Something Suspicious</div>
                </div>
            </div>
        </div>

    </div>
</div>

</section>
@endsection