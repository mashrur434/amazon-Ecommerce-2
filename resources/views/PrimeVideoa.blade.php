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
   

<!-- Top Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark py-2">
    <div class="container-fluid">
        <div class="d-flex align-items-center gap-3">
            <span class="prime-logo">prime video</span>
        </div>
        
        <div class="navbar-nav d-flex flex-row gap-4 mx-auto">
            <a class="nav-link active" href="#">Home</a>
            <a class="nav-link" href="#">Movies</a>
            <a class="nav-link" href="#">TV shows</a>
            <a class="nav-link" href="#">Sports</a>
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="section-title">Popular now</h4>
            <a href="#" class="see-more">See more <i class="fas fa-chevron-right"></i></a>
        </div>
        
        <div class="content-row d-flex gap-3">
            <!-- Cards will be added by JS or PHP later -->
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/81f5f5f5f5f.jpg" class="content-img" alt="Invincible">
                <div class="badge">NEW EPISODE</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">INVINCIBLE</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71sherlock.jpg" class="content-img" alt="Young Sherlock">
                <div class="badge">NEW SERIES</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">YOUNG SHERLOCK</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71scarpett.jpg" class="content-img" alt="Scarpetta">
                <div class="badge">NEW SERIES</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">SCARPETTA</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71zetta.jpg" class="content-img" alt="Agent Zeta">
                <div class="badge">NEW MOVIE</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">AGENT ZETA</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71companyretreat.jpg" class="content-img" alt="Company Retreat">
                <div class="badge">TOP 10</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">COMPANY RETREAT</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/7156days.jpg" class="content-img" alt="56 Days">
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">56 DAYS</div>
            </div>
        </div>
    </div>

    <!-- Sports Movies -->
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="section-title">Sports movies</h4>
            <a href="#" class="see-more">See more <i class="fas fa-chevron-right"></i></a>
        </div>
        
        <div class="content-row d-flex gap-3">
            <!-- Add more cards similarly -->
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71rory.jpg" class="content-img" alt="Rory McIlroy">
                <div class="badge">NEW</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">RORY McILROY</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71undercovers.jpg" class="content-img" alt="The Undercovers">
                <div class="badge">NEW</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">THE UNDERCOVERS</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71mealticket.jpg" class="content-img" alt="Meal Ticket">
                <div class="badge">NEW</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">MEAL TICKET</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71crouch.jpg" class="content-img" alt="Peter Crouch">
                <div class="badge">NEW</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">PETER CROUCH</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71unstoppable.jpg" class="content-img" alt="Unstoppable">
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">UNSTOPPABLE</div>
            </div>
        </div>
    </div>

    <!-- Sports Documentaries and Series -->
    <section>
    <div class="mb-5">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="section-title">Sports documentaries and series</h4>
            <a href="#" class="see-more">See more <i class="fas fa-chevron-right"></i></a>
        </div>
        
        <div class="content-row d-flex gap-3">
            <!-- Add more cards as needed -->
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71donovan.jpg" class="content-img" alt="Donovan Mitchell">
                <div class="badge">NEW</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">DONOVAN MITCHELL</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71rory2.jpg" class="content-img" alt="Rory McIlroy">
                <div class="badge">NEW</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">RORY McILROY</div>
            </div>
            
            <div class="content-card">
                <img src="https://m.media-amazon.com/images/I/71mealticket2.jpg" class="content-img" alt="Meal Ticket">
                <div class="badge">NEW</div>
                <div class="prime-tag">prime</div>
                <div class="p-2 bg-dark text-center small">MEAL TICKET</div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection