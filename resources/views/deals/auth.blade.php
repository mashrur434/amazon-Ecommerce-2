@php
    $categoryInput = $categoryInput ?? 'camera-photo';
    $displayName = $displayName ?? "Today's Deals";
    $brands = $brands ?? [];
    $types = $types ?? [];
@endphp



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
                    <small>Hello,{{ Auth::user()->name }}</small><br>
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
                        <small><a href="{{ route('cart.index') }}">Cart</a></small>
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

            <div class="d-flex flex-grow-1 mx-3">
                <form method="GET" action="{{ route('deals.category', $categoryInput) }}" class="input-group">
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control" placeholder="Search Amazon">
                    <button class="btn btn-warning">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>

            <div class="text-white">
                <strong>{{ Auth::user()->name ?? 'Guest' }}</strong>
            </div>
        </div>
    </div>
</nav>

<!-- CATEGORY TABS -->
<div class="bg-white border-bottom">
    <div class="container">
        <ul class="nav nav-tabs flex-nowrap overflow-auto py-3 border-0">
            @foreach([
                'lawn-garden' => 'Lawn & Garden',
                'automotive' => 'Automotive',
                'camera-photo' => 'Camera & Photo',
                'books' => 'Books',
                'jewelry' => 'Jewelry',
                'baby' => 'Baby',
                'office' => 'Office Supplies'
            ] as $slug => $name)

                <li class="nav-item">
                    <a class="nav-link {{ $categoryInput == $slug ? 'active' : '' }}"
                       href="{{ route('deals.category', $slug) }}">
                        {{ $name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
</div>

<section>
<div class="container mt-4">
<div class="row">

<!-- SIDEBAR -->
<div class="col-lg-3">
    <div class="filter-sidebar">

        <h6 class="fw-bold text-primary">{{ $displayName }}</h6>

        <!-- CLEAR FILTER -->
        <a href="{{ route('deals.category', $categoryInput) }}"
           class="btn btn-outline-secondary btn-sm w-100 mt-2">
            Clear Filters
        </a>

        <hr>

        <!-- TYPES FILTER -->
       <form method="GET" action="{{ route('deals.category', $categoryInput) }}">

    <h6 class="fw-bold">Sort / Type</h6>

    <!-- ALL -->
    <div class="form-check mb-2">
        <input class="form-check-input" type="radio" name="types"
               value="" id="all"
               {{ request('types')=='' ? 'checked' : '' }}
               onchange="this.form.submit()">

        <label class="form-check-label" for="all">
            All
        </label>
    </div>

    <!-- POPULAR -->
    <div class="form-check mb-2">
        <input class="form-check-input" type="radio" name="types"
               value="popular" id="popular"
               {{ request('types')=='popular' ? 'checked' : '' }}
               onchange="this.form.submit()">

        <label class="form-check-label" for="popular">
            Popular
        </label>
    </div>

    <!-- TOP RATED -->
    <div class="form-check mb-2">
        <input class="form-check-input" type="radio" name="types"
               value="rated" id="rated"
               {{ request('types')=='rated' ? 'checked' : '' }}
               onchange="this.form.submit()">

        <label class="form-check-label" for="rated">
            Top Rated
        </label>
    </div>

    <!-- DYNAMIC TYPES -->
    @foreach($types as $type)
        <div class="form-check mb-2">
            <input class="form-check-input" type="radio" name="types"
                   value="{{ $type }}" id="type-{{ $loop->index }}"
                   {{ request('types')==$type ? 'checked' : '' }}
                   onchange="this.form.submit()">

            <label class="form-check-label" for="type-{{ $loop->index }}">
                {{ $type }}
            </label>
        </div>
    @endforeach

</form>
        <hr>

        <!-- BRANDS -->
        <h6 class="fw-bold">Brands</h6>

        @foreach($brands as $brand)
            <div class="form-check">
                <a href="{{ route('deals.category', $categoryInput) }}?brand={{ $brand->id }}">
                    {{ $brand->name }}
                </a>
            </div>
        @endforeach

    </div>
</div>

<!-- PRODUCTS -->
<div class="col-lg-9">

    <h4 class="mb-4">Today's Deals - {{ $displayName }}</h4>

    <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">

        @forelse($products as $product)

        <div class="col">
            <a href="{{ route('products.show', $product->id) }}"
               class="text-decoration-none text-dark">

                <div class="card product-card">

                    <img src="{{ asset('storage/' . $product->image) }}"
                         class="card-img-top">

                    <div class="card-body">

                        <span class="badge bg-warning text-dark">
                            {{ optional($product->type)->name }}
                        </span>

                        <p class="small text-muted">
                            {{ Str::limit($product->description, 80) }}
                        </p>

                        <h5>${{ number_format($product->Price, 2) }}</h5>

                        <p>{{ $product->name }}</p>
                         @if($product->brand)
                            <small>by {{ $product->brand->name }}</small>
                        @endif
                        </a>

                        <!-- ⭐ Rating Section -->
<form method="POST" action="{{ route('ratings.store') }}" class="mt-2">
    @csrf

    <input type="hidden" name="product_id" value="{{ $product->id }}">

    <div class="d-flex gap-1">
        @for($i = 1; $i <= 5; $i++)
            <button type="submit"
                    name="rating"
                    value="{{ $i }}"
                    class="btn btn-sm p-0 border-0 bg-transparent text-warning">
                ★
            </button>
        @endfor
    </div>
</form>

                       

                    </div>
                </div>

            
        </div>

        @empty
            <div class="text-center">
                <h5>No products found</h5>
            </div>
        @endforelse

    </div>

    <!-- PAGINATION -->
    <div class="mt-4">
        {{ $products->withQueryString()->links() }}
    </div>

</div>

</div>
</div>
</section>

@endsection