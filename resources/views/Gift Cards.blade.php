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
    
    

<div class="container-fluid p-0">
    <!-- Top Navigation -->
    <nav class="navbar navbar-light bg-white border-bottom py-3">
        <div class="container">
            <a class="navbar-brand" href="#">Amazon</a>
            <div class="d-flex gap-3">
                <a href="#" class="btn btn-light">Gift Cards</a>
                <a href="#" class="btn btn-light">Today's Deals</a>
            </div>
        </div>
    </nav>

    <!-- Sub Navigation -->
    <div class="bg-white border-bottom py-3">
        <div class="container">
            <div class="d-flex gap-4 flex-wrap">
                <a href="#" class="text-decoration-none text-dark fw-medium">Redeem a gift card</a>
                <a href="#" class="text-decoration-none text-dark fw-medium">View your balance</a>
                <a href="#" class="text-decoration-none text-dark fw-medium">Reload</a>
                <a href="#" class="text-decoration-none text-dark fw-medium">For Businesses</a>
                <a href="#" class="text-decoration-none text-dark fw-medium">Be Informed</a>
            </div>
        </div>
    </div>
     <section>
    <div class="container mt-5">
        <h1 class="section-title">The Gift Card Shop</h1>

        <!-- Action Buttons -->
        <div class="row g-3 mb-5">
            <div class="col-md-4">
                <button class="action-btn w-100 d-flex align-items-center justify-content-center">
                    <i class="fas fa-credit-card"></i> Redeem a gift card
                </button>
            </div>
            <div class="col-md-4">
                <button class="action-btn w-100 d-flex align-items-center justify-content-center">
                    <i class="fas fa-wallet"></i> View your balance
                </button>
            </div>
            <div class="col-md-4">
                <button class="action-btn w-100 d-flex align-items-center justify-content-center">
                    <i class="fas fa-redo"></i> Reload
                </button>
            </div>
        </div>
        </section>


        <section>
        <div class="container mt-5 mb-5">
        <!-- First Section: So many ways to celebrate -->
        <h4 class="section-title d-flex justify-content-between align-items-center">
            So many ways to celebrate 
            <a href="#" class="text-primary fs-6 text-decoration-none">Shop all <i class="fas fa-chevron-right"></i></a>
        </h4>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-4" id="celebrateGrid">
            <!-- PHP will loop here -->
        </div>
        </div>
        

        <hr class="my-5">
        
        </div>
          </section>

          <section>
            <div class="container mt-5 mb-5">
        <!-- Second Section: Customers love these gift cards -->
        <h4 class="section-title d-flex justify-content-between align-items-center">
            Customers love these gift cards 
            <a href="#" class="text-primary fs-6 text-decoration-none">Shop all <i class="fas fa-chevron-right"></i></a>
        </h4>

        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 row-cols-xl-6 g-4" id="popularGrid">
            <!-- PHP will loop here -->
        </div>
        </div>
    </div>
</div>


</section>


<section>

<div class="container-fluid p-0">
    

    <div class="container mt-4">
        <!-- Orange Banner -->
        <div class="orange-banner text-center  justify-content-between">
            <div>
                <h5 class="mb-1 fw-bold ">Send a gift card via Shareable Link</h5>
                <p class="mb-1 small">A flexible delivery option for any occasion</p>
            </div>
            
        </div>

        <!-- Shop by Occasion -->
        <h4 class="section-title">Shop gift cards by occasion</h4>
        
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4" id="occasionGrid">
            <!-- PHP will generate these cards -->
        </div>

        <hr class="my-5">

        <!-- Shop by Brand -->
        <h4 class="section-title">Shop gift cards by brand</h4>
        
        <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-5 g-4" id="brandGrid">
            <!-- PHP will generate these brand cards -->
        </div>
    </div>
</div>
</section>
@endsection






<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Sample Data - Replace with PHP loop in actual file
const celebrateCards = [
    { img: "https://m.media-amazon.com/images/I/61f5f5f5f5f.jpg", title: "Amazon eGift Card | Celebration Balloons", price: "50.00" },
    { img: "https://m.media-amazon.com/images/I/71abc123def.jpg", title: "Visa Virtual eGift Card - $100", price: "105.95" },
    { img: "https://m.media-amazon.com/images/I/81xyz789uvw.jpg", title: "Amazon eGift Card | Celebration Confetti", price: "50.00" },
    { img: "https://m.media-amazon.com/images/I/61starbucks.jpg", title: "Starbucks eGift Card | Just Because", price: "15.00" },
    { img: "https://m.media-amazon.com/images/I/71appreciation.jpg", title: "Amazon eGift Card | Appreciation", price: "50.00" },
    { img: "https://m.media-amazon.com/images/I/61amazonblack.jpg", title: "Amazon eGift Card | Amazon Design", price: "50.00" }
];

const popularCards = [
    { img: "https://m.media-amazon.com/images/I/61amazonlogo.jpg", title: "Amazon eGift Card | Amazon Design", price: "50.00" },
    { img: "https://m.media-amazon.com/images/I/71applegift.jpg", title: "Apple Gift Card - App Store, iTunes", price: "15.00" },
    { img: "https://m.media-amazon.com/images/I/71ubereats.jpg", title: "Uber eGift Card | Digital Delivery", price: "15.00" },
    { img: "https://m.media-amazon.com/images/I/61amazon.jpg", title: "Amazon eGift Card | Amazon Design", price: "50.00" },
    { img: "https://m.media-amazon.com/images/I/71lowes.jpg", title: "Lowe's eGift Card | Digital Delivery", price: "25.00" },
    { img: "https://m.media-amazon.com/images/I/61starbucks2.jpg", title: "Starbucks eGift Card | Just Because", price: "15.00" }
];

function renderCards(containerId, cards) {
    const container = document.getElementById(containerId);
    container.innerHTML = '';
    
    cards.forEach(card => {
        const html = `
            <div class="col">
                <div class="gift-card h-100 text-center">
                    <img src="${card.img}" class="gift-img w-100" alt="${card.title}">
                    <div class="p-3">
                        <p class="card-title">${card.title}</p>
                        <p class="price">$${card.price}</p>
                    </div>
                </div>
            </div>
        `;
        container.innerHTML += html;
    });
}

// Render both sections
renderCards('celebrateGrid', celebrateCards);
renderCards('popularGrid', popularCards);
</script> -->

