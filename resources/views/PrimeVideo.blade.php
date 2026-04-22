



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
   

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark py-2">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-3">
            <span class="prime-logo">prime video</span>
        </div>
        
        <div class="navbar-nav d-flex flex-row gap-4 mx-auto">
            <a class="nav-link active" href="{{ url('/prime-video/home') }}">Home</a>
            <a class="nav-link" href="{{ url('/prime-video/movies') }}">Movies</a>
            <a class="nav-link" href="{{ url('/prime-video/tv shows') }}">TV shows</a>
            <a class="nav-link" href="{{ url('/prime-video/sports') }}">Sports</a>
        </div>

       


        <div class="d-flex align-items-center gap-3">
            <i class="fas fa-search fa-lg"></i>
            <i class="fas fa-th fa-lg"></i>
            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center" 
                 style="width: 32px; height: 32px;">
                <i class="fas fa-user"></i>
            </div>
        </div>
    </div>
</nav>


<div class="container-fluid mt-4">

    <!-- Popular Now -->
    <div class="mb-5">
        @if(session('error'))
    <div>
        {{ session('error') }}
    </div>
@endif

{{-- 🎬 ALL / FILTERED VIDEOS --}}
<h3>Browse</h3>
<br><br>
<div>
<a href="{{ url('/prime-video/subscription') }}"
   class="btn btn-warning ms-3">
    Try Prime
</a>
</div>
<div>
@foreach($videos as $video)
    <div>
        <img src="{{ asset('storage/'.$video->thumbnail) }}" width="200">

        <p>{{ $video->title }}</p>

        {{-- 🔐 AUTH LOGIC --}}
        @auth
            <a href="{{ route('watch.video', $video->id) }}">
                ▶ Watch Now
            </a>
        @else
            <a href="{{ route('login') }}">
                🔒 Login to Watch
            </a>
        @endauth
    </div>
@endforeach
</div>

<hr>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="section-title">Popular now</h4>
            
        </div>
        
        <div class="content-row d-flex gap-3">
            @foreach($popular as $video)
            <!-- Cards will be added by JS or PHP later -->
            <div class="content-card">
                <img src="{{ asset('storage/'.$video->thumbnail) }}" class="content-img" alt="Invincible">
                <p>{{ $video->title }}</p>
                <p>Views: {{ $video->watches_count ?? 0 }}</p>

        @auth
            <a href="{{ route('watch.video', $video->id) }}">
                ▶ Watch
            </a>
             @else
            <a href="{{ route('login') }}">
                🔒 Login to Watch
            </a>
        @endauth



                
            
            
            
            
            
            
            
          </div>  
        </div>
    </div>

    <hr>

    <!-- Sports Movies -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="section-title">Sports movies</h4>
            
        </div>
        
        <div class="content-row d-flex gap-3">
            @foreach($sportsMovies as $video)
            <!-- Add more cards similarly -->
            <div class="content-card">
                <img src="{{ asset('storage/'.$video->thumbnail) }}" class="content-img" alt="Rory McIlroy">
                <p>{{ $video->title }}</p>

                  @auth
            <a href="{{ route('watch.video', $video->id) }}">
                ▶ Watch
            </a>
        @else
            <a href="{{ route('login') }}">
                🔒 Login to Watch
            </a>
        @endauth
        </div>
        @endforeach
</div>

<hr>


                
            
            
            
        

    <!-- Sports Documentaries and Series -->
    <section>
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="section-title">Sports documentaries and series</h4>
            <a href="#" class="see-more">See more <i class="fas fa-chevron-right"></i></a>
        </div>
        
        <div class="content-row d-flex gap-3">
            @foreach($sportsDocs as $video)
            <!-- Add more cards as needed -->
            <div class="content-card">
                <img src="{{ asset('storage/'.$video->thumbnail) }}" class="content-img" alt="Donovan Mitchell">
                
                <p>{{ $video->title }}</p>

                @auth
            <a href="{{ route('watch.video', $video->id) }}">
                ▶ Watch
            </a>
        @else
            <a href="{{ route('login') }}">
                🔒 Login to Watch
            </a>
        @endauth

                @endforeach
            </div>
            
           
</div>

@endsection
