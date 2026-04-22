@extends('layouts.app')

@section('title', 'Prime Video')

@section('content')

<!-- NAVBAR -->
<nav class="amazon-header">
    <div class="container-fluid px-3">
        <div class="d-flex justify-content-between align-items-center">
            <a href="{{ url('/prime-video/home') }}" class="text-decoration-none">
                <span class="amazon-logo">prime<span>.</span></span>
            </a>
        </div>
    </div>
</nav>

<!-- MENU -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container-fluid">
        <div class="navbar-nav d-flex flex-row gap-4 mx-auto">

            <a href="{{ url('/prime-video/home') }}" class="nav-link text-white">Home</a>
            <a href="{{ url('/prime-video/movies') }}" class="nav-link text-white">Movies</a>
            <a href="{{ url('/prime-video/sports') }}" class="nav-link text-white">Sports</a>
            <a href="{{ url('/prime-video/tv-shows') }}" class="nav-link text-white">TV Shows</a>

        </div>
    </div>
</nav>

<div class="container mt-4">

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<!-- SEARCH -->
<form method="GET" action="{{ url('/prime-video/home') }}" class="d-flex mb-3">
    <input type="text"
           name="search"
           class="form-control"
           placeholder="Search movies, sports..."
           value="{{ request('search') }}">

    <button class="btn btn-warning ms-2">Search</button>
</form>

<a href="{{ url('/prime-video/home') }}" class="btn btn-light mb-3">Browse</a>

<!-- TRY PRIME -->
<div class="mb-4">
    <a href="{{ url('/prime-video/subscription') }}" class="btn btn-warning">
        Try Prime
    </a>
</div>

<!-- VIDEOS GRID -->
<div class="d-flex flex-wrap gap-3">

@foreach($videos as $video)

    <div class="content-card text-center p-2">

        <!-- Thumbnail -->
        <img src="{{ asset('storage/'.$video->thumbnail) }}" width="180" height="150">
        <p class="mt-2">{{ $video->title }}</p>

        <!-- AUTH + SUBSCRIPTION LOGIC -->
        @if(!auth()->check())

            <a href="{{ route('login') }}" class="btn btn-warning btn-sm w-100 ">
                Login to Watch
            </a>

        @elseif(!$hasSubscription)

            <a href="{{ url('/prime-video/subscription') }}" class="btn btn-warning btn-sm w-100">
                Subscribe
            </a>

        @else

            <span class="badge bg-success mb-1">Subscribed</span>

            <a href="{{ route('watch.video', $video->id) }}" class="btn btn-success btn-sm w-100">
                Watch Now
            </a>

        @endif

    </div>

@endforeach

</div>

<hr>

<!-- POPULAR -->
<h4>Popular Now</h4>
<div class="row">

@foreach($popular as $video)
<div class="col-md-2 mb-3">

    <a href="{{ auth()->check() ? route('watch.video', $video->id) : route('login') }}"
       class="text-decoration-none text-dark">

        <div class="content-card text-center">
            <img src="{{ asset('storage/'.$video->thumbnail) }}" width="150" height="150">
            <p>{{ $video->title }}</p>
        </div>

    </a>

</div>
@endforeach

</div>

<hr>

<!-- SPORTS MOVIES -->
<h4>Sports Movies</h4>
<div class="row">

@foreach($sportsMovies as $video)
<div class="col-md-2 mb-3">

    <a href="{{ auth()->check() ? route('watch.video', $video->id) : route('login') }}"
       class="text-decoration-none text-dark">

        <div class="content-card text-center">
            <img src="{{ asset('storage/'.$video->thumbnail) }}" width="150" height="150">
            <p>{{ $video->title }}</p>
        </div>

    </a>

</div>
@endforeach

</div>

<hr>

<!-- SPORTS DOCS -->
<h4>Sports Documentaries & Series</h4>
<div class="row">

@foreach($sportsDocs as $video)
<div class="col-md-2 mb-3">

    <a href="{{ auth()->check() ? route('watch.video', $video->id) : route('login') }}"
       class="text-decoration-none text-dark">

        <div class="content-card text-center">
            <img src="{{ asset('storage/'.$video->thumbnail) }}" width="150" height="150">
            <p>{{ $video->title }}</p>
        </div>

    </a>

</div>
@endforeach

</div>

</div>

@endsection