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
       


<div class="container-fluid p-0">
    <!-- Top Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-warning fs-3" href="#">Amazon</a>
            
            <div class="navbar-nav ms-auto gap-4">
                <a class="nav-link active" href="#">Registry & Gifting</a>
                <a class="nav-link" href="#">Find a registry or gift list</a>
                <a class="nav-link" href="#">Create a registry or gift list</a>
                <a class="nav-link" href="#">Help</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <!-- Left Side: Inspiration -->
            <div class="col-lg-5">
                <div class="hero-card h-100">
                    <h2 class="fw-bold mb-3" style="font-size: 2.1rem;">
                        Inspiration for life's biggest moments
                    </h2>
                    <p class="text-muted mb-4">
                        For weddings, babies, birthdays, or any life event, 
                        registries and gift lists ensure the perfect item.
                    </p>
                    
                    <div class="mb-4">
                        <button class="btn btn-outline-secondary w-100 py-3 rounded-pill mb-3">
                            Find a registry
                        </button>
                        <button class="create-btn w-100 py-3 rounded-pill">
                            Create
                        </button>
                    </div>
                </div>
            </div>

            <!-- Right Side: Registry Types -->
            <div class="col-lg-7">
                <div class="row g-4">
                    <!-- Baby Registry -->
                    <div class="col-md-4">
                        <div class="registry-card h-100">
                            <img src="https://m.media-amazon.com/images/G/01/gifting/registry/baby-registry.jpg" 
                                 class="registry-img" alt="Baby Registry">
                            <div class="p-3">
                                <h5 class="fw-bold">Baby Registry</h5>
                                <p class="small text-muted mb-0">Get help preparing for your new arrival.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Wedding Registry -->
                    <div class="col-md-4">
                        <div class="registry-card h-100">
                            <img src="https://m.media-amazon.com/images/G/01/gifting/registry/wedding-registry.jpg" 
                                 class="registry-img" alt="Wedding Registry">
                            <div class="p-3">
                                <h5 class="fw-bold">Wedding Registry</h5>
                                <p class="small text-muted mb-0">Register for gifts to start your new chapter.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Gift List -->
                    <div class="col-md-4">
                        <div class="registry-card h-100">
                            <img src="https://m.media-amazon.com/images/G/01/gifting/registry/gift-list.jpg" 
                                 class="registry-img" alt="Gift List">
                            <div class="p-3">
                                <h5 class="fw-bold">Gift List</h5>
                                <p class="small text-muted mb-0">
                                    Share gift ideas or needs for birthdays, holidays, graduations, new homes and more.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <section>
        <!-- Reasons to Register Section -->
        <div class="mt-5">
            <h3 class="fw-bold mb-4">Reasons to register with Amazon</h3>
            
            <div class="row g-4">
                <!-- Reason 1 -->
                <div class="col-md-4">
                    <div class="reason-card">
                        <div class="icon-circle">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h5 class="fw-bold">Earth's biggest selection</h5>
                        <p class="text-muted small">
                            Add items from Amazon to create a gift registry for any occasion.
                        </p>
                    </div>
                </div>

                <!-- Reason 2 -->
                <div class="col-md-4">
                    <div class="reason-card">
                        <div class="icon-circle">
                            <i class="fas fa-gift"></i>
                        </div>
                        <h5 class="fw-bold">Easy to share</h5>
                        <p class="text-muted small">
                            Share your gift registry with friends and family so they'll know exactly what gifts to get.
                        </p>
                    </div>
                </div>

                <!-- Reason 3 -->
                <div class="col-md-4">
                    <div class="reason-card">
                        <div class="icon-circle">
                            <i class="fas fa-undo"></i>
                        </div>
                        <h5 class="fw-bold">Extended returns</h5>
                        <p class="text-muted small">
                            Not quite right? Registry gifts have an extended return period.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection