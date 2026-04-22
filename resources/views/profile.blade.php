@extends('layouts.app')

@section('title', 'Amazon')
@section('content')

<!-- Top Navigation Bar -->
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
                        <small><a href="{{ route('cart.index') }}">Cart</a></small>
                    </div>
                </div>

            </div>
        </div>
    </div>
</nav>

<!-- Secondary Dark Menu (optional - keep as before) -->
<div class="bg-dark py-2 text-white small">
    <div class="container-fluid px-3">
        <div class="d-flex align-items-center gap-4">
            <button class="btn btn-dark d-flex align-items-center gap-2">
                <i class="fas fa-bars"></i> <span>All</span>
            </button>
            <a href="{{ route('deals.category') }}" class="text-white text-decoration-none">Today's Deals</a>
            <a href="{{ route('prime.video') }}" class="text-white text-decoration-none">Prime Video</a>
            <a href="{{ route('prime.video') }}"class="text-white text-decoration-none">Buy Again</a>
            <a href="{{ route('customer.servicea') }}" class="text-white text-decoration-none">Customer Service</a>
            <a href="{{ route('registrya') }}" class="text-white text-decoration-none">Registry</a>
            <a href="{{ route('gift.cardsa') }}" class="text-white text-decoration-none">Gift Cards</a>
            <a href="{{ route('prime.video') }}" class="text-white text-decoration-none">Sell</a>
        </div>
    </div>
</div>

<!-- sell with amazon -->
<section class="hero-section py-4 bg-light">
    <div class="container- fluid mx-5">
        <div class="d-flex  flex-row align-items-center gap-2">
             <div class="col-lg-3">
              <h3 class="display-7 fw-bold  mb-1">Sell with  Amazon</h3>  
             </div>
             <div class="col-lg-7">
              <h6 class="display-8 fw-bold  mb-1">
Get 10% back on your first $50,000 in branded sales. Learn more   </h6>  
             </div>
             <div class="d-flex flex-column ">
             <div class="col-lg-2 mb-3 ">
                <a href="{{ route('Register') }}" class="btn btn-danger" style="background-color: #ff9900; color: white; font-weight: bold;">{{ Auth::user()->name }}*</a>
             </div>
             <div>
                <form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit" class="btn btn-danger">Logout</button>
</form>
            </div>
            </div>
        </div>
        </div>

<!-- Rest of your page (Hero Section) remains the same -->
<section class="hero-section py-5 bg-light">
    <div class="container- fluid mx-5">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-2 fw-bold mb-4">Create an Amazon<br>selling account</h1>
                <div class="d-flex  flex-row  gap-3 ">
                <a href="#" class="btn btn-lg px-5 " style="background-color: #ff9900; color: white; border-radius: 50px; font-weight: bold;">Sign up*</a>
                <h6 class=" display-9 mt-1">Get 10% back on your first <br>$50,000 in branded sales</h6>
            </div>
            
        </div>
            <div class="col-lg-4 text-end">
                <img src="{{ asset('images/dollar.jpg') }}" class="img-fluid rounded shadow" alt="Amazon Sellers">
            </div>
        </div>
    </div>
</section>




<!-- Light Banner -->
 <section class="hero-section py-3 bg-white ">
    <div class="container- fluid mx-8 ">
<div class="light-banner text-center">
    <h3 class="display-7 fw-bold mb-2">In 2024,more than 55,000 independent sellers generated over $1 million in sales</h3>
    
</div>
</div>
</section>

<section class="hero-section py-5 bg-light">
<div class="container- fluid mx-5 ">
    <div class="d-flex  flex-row" >

        <!-- Left Side: Questions -->
        <div class="col-lg-6 pt-3 pb-2">
            <div class="mb-4">
                <h1 class="display-5 fw-bold">Not sure where to <br> begin?</h1>
                <p class="lead text-muted">Answer three questions to learn how you can start selling with Amazon.</p>
            </div>
        </div>

            <!-- Question Card -->
            <div class="col-lg-6 question-card shadow-sm">
                <div class=" d-flex flex-column justify-content-between ">
                    
                    <div class="col-lg-12 mt-3" >
                        
                            <div class=" progress-bar-custom" style="width: 33%;">
                                <span class="fw-bold">Question 1 of 3</span>
                            </div>
                        
                    </div>
                
                <div class="col-lg-12 mt-2 ">
                <h3 class="fw-bold mb-4">Where is your business based?</h3>
                </div>
                <div class="d-grid col-lg-10 gap-3">
                    <button class="btn btn-outline-secondary py-2 text-start">In the US</button>
                    <button class="btn btn-outline-secondary py-2 text-start">Outside the US</button>
                </div>
            </div>
            </div>
        
        </section>

        
        <!-- Right Side: Incentives -->
         <section class="hero-section py-4 bg-light">
    <div class="container- fluid mx-5 d-flex flex-row">
        
        <div class="col-lg-5 ">
            <div class="image-container">
                <img src="{{ asset('images/shipment.jpg') }}" 
                     class="img-fluid rounded shadow" alt="Sellers Team">
                
                <!-- Badge on Image -->
                <div class="badge-tag">
                    <i class="fas fa-check-circle text-success"></i> $100 off shipments
                </div>
            </div>
        </div>
           <div class="col-lg-7 mx-5 "> 

            <div class="mt-4 mx-3">
                <span class="badge bg-success px-3 py-2" style="border-radius: 50px;">New Seller Incentives</span>
                <h1 class="display -2 fw-bold mt-3">Get started with <span class="text-success">$50,000</span> in incentives</h1>
                <h5 class="display -5 text-muted">Ready to sell with Amazon? As a Professional seller, you can explore a series of incentives and maximize your sales potential at the same time.</h5>

                <div class="incentive-box mt-4">
                    <div class="a">
                    <ul class="list-unstyled">
                        <li class="mb-2 fw-bold"><i class="fas fa-check text-success"></i> 10% back on your first $50,000 in branded sales, then 5% back through your first year until you reach $1,000,000</li>
                        <li class="mb-2 fw-bold"><i class="fas fa-check text-success"></i> $100 off shipments into our fulfillment network using the Amazon Partner Carrier program</li>
                        <li class="mb-2 fw-bold"><i class="fas fa-check text-success"></i> Free storage and customer returns with automatic enrollment in the FBA New Selection program</li>
                        <li class="fw-bold"><i class="fas fa-check text-success"></i> Up to a $1,000 credit to create Sponsored Products ads</li>
                    </ul>
                    </div>
                    <div class="mt-4">
                    <a href="#" class="text-decoration-underline text-dark pt-4  fw-medium">See all incentives →</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

</section>






<!-- Main Why Section -->
<section class="why-section">
    <div class="container">
        <div class="row b">
            
            <!-- Left Content -->
            <div class="col-lg-7 ">
                <h2 class="display-5 fw-bold mt-4 mb-2">Why create an Amazon selling account?</h2>
                <p class="lead text-muted mb-3">
                    By selling with Amazon, you can put your brand in front of millions of customers across the globe in a store they know and trust. 
                    Here are a few other reasons to consider selling with Amazon.
                </p>

                <!-- Benefit 1 -->
                <div class="benefit-card mb-3">
                    <div class="d-flex gap-2">
                        <div class="flex-shrink-0">
                            <i class="fas fa-users fa-2x text-warning"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Sell with a brand customers trust</h5>
                            <p class="text-muted">
                                In 2023, Amazon was ranked the most trusted brand by US customers. Selling with Amazon means reaching millions of customers and tapping into a trusted shopping experience.
                            </p>
                            <a href="#" class="text-decoration-underline text-dark fw-medium">Explore Amazon selling stats →</a>
                        </div>
                    </div>
                </div>

                <!-- Benefit 2 -->
                <div class="benefit-card mb-3">
                    <div class="d-flex gap-2 mx-1">
                        <div class="flex-shrink-0">
                            <i class="fas fa-chart-line fa-2x text-warning"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Grow with tools built for your success</h5>
                            <p class="text-muted">
                                It takes a lot to run a business. That's why we provide every seller with a full toolkit for listing, pricing, and managing your business, so you can focus on growing.
                            </p>
                            <a href="#" class="text-decoration-underline text-dark fw-medium mx-1">Explore Amazon tools →</a>
                        </div>
                    </div>
                </div>

                <!-- Benefit 3 -->
                <div class="benefit-card mb-3">
                    <div class="d-flex gap-2 ">
                        <div class="flex-shrink-0">
                            <i class="fas fa-handshake fa-2x text-warning"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold">Scale with services that level the playing field</h5>
                            <p class="text-muted">
                                We offer enterprise-level services at a great value to sellers of all sizes. This means small businesses can grow more efficiently with access to services like Fulfillment by Amazon (FBA), Amazon Ads, and other specialty programs.
                            </p>
                            <a href="#" class="text-decoration-underline text-dark fw-medium">Explore Amazon selling programs →</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Testimonials -->
            <div class="col-lg-5 d-flex gap-3 flex-column">
                <!-- Testimonial 1 -->
                <div class="testimonial-card p-4 mb-4 mt-4">
                    <h6 class="text-uppercase text-muted mb-3">DIASPORA Co.</h6>
                    <p class="fst-italic">"I trusted that there was a community out there that cared, and to whom we mattered. All we needed to do was find them."</p>
                    <div class="d-flex align-items-center gap-3 mt-4">
                        <img src="{{ asset('images/mashrur rahman.jpg') }}" 
                             class="rounded-circle" alt="Sana Javeri Kadri">
                        <div>
                            <strong>Sana Javeri Kadri</strong><br>
                            <small class="text-muted">Founder & Chief Executive Officer</small>
                        </div>
                    </div>
                    <a href="#" class="text-decoration-underline mt-3 d-inline-block">See Sana's story →</a>
                </div>

                <!-- Testimonial 2 -->
                <div class="testimonial-card p-4 mb-5">
                    <h6 class="text-uppercase text-muted mb-3">nested bean</h6>
                    <p class="fst-italic">"Challenges are a sign that something fundamental needs to change. In our case, it was the way we sold our products—we needed to get online."</p>
                    <div class="d-flex align-items-center gap-3 mt-4">
                        <img src="{{ asset('images/pallab.jpg') }}" 
                             class="rounded-circle" alt="Manasi Gangan">
                        <div>
                            <strong>Manasi Gangan</strong><br>
                            <small class="text-muted">Founder</small>
                        </div>
                    </div>
                    <a href="#" class="text-decoration-underline mt-3 d-inline-block">See Manasi's story →</a>
                </div>
            </div>
        </div>
    </div>
</section>





<!-- Stats Bar -->
 <section>
<div class="stats-section ">
    <div class="b container-fluid  ">
        <div class="  row text-center g-4">
            
            <!-- Stat 1 -->
            <div class="col-md-4 mx-6">
                <div class="stat-number">$290,000+</div>
                <p class="mt-2 text-muted mx-4">
                    Average annual sales in the Amazon store for independent sellers in the US in 2024
                </p>
            </div>

            <!-- Stat 2 -->
            <div class="col-md-3">
                <div class="stat-number">+60%</div>
                <p class="mt-2 text-muted">
                    Percentage of sales in the Amazon store from independent sellers—most of which are small and medium-sized businesses
                </p>
            </div>

            <!-- Stat 3 -->
            <div class="col-md-4">
                <div class="stat-number">100+</div>
                <p class="mt-2 text-muted">
                    Countries and regions where Amazon ships <br> to customers
                </p>
            </div>
        </div>
    </div>
</div>

<section>

<section>
<!-- Revenue Calculator Section -->
<div class="container my-5" >
    <div class=" row align-items-center d-flex flex-row " >
        
        <!-- Calculator Preview -->
        <div class="col-lg-5 b pt-3 pb-3" style="border-radius: 10px;"">
          <div class="container"> 
            <div class="calculator-card d-flex flex-column p-4 mx-3 mt-5 mb-5">
                <!-- Header -->
                <div class="revenue-header d-flex flex-row justify-content-between  ">
                    <h6 class="mb-0 fw-bold">Revenue Calculator</h6>
                    <div class="d-flex flex-column gap-1 small">
                        <span><strong>Net profit:</strong> <span class="text-warning">——</span></span>
                        <span><strong>Net margin:</strong> <span class="text-dark">——</span></span>
                    </div>
                </div>

                <!-- Honey Jar Image -->
                <div class="text-center my-4">
                    <div class="honey-jar mx-auto">🍯</div>
                </div>

                <!-- Fulfillment Comparison -->
                <div class="row text-center">
                    <div class="col-6 border-end">
                        <h6 class="text-muted mb-3">Amazon fulfillment</h6>
                        <div class="mb-3">
                            <div class="bg-light rounded p-3 mb-2">$</div>
                            <div class="bg-light rounded p-3 mb-2">$</div>
                            <div class="bg-light rounded p-3 mb-2">$</div>
                        </div>
                        <div class="bg-warning rounded p-2 text-white fw-bold">$</div>
                    </div>
                    <div class="col-6">
                        <h6 class="text-muted mb-3">Your fulfillment</h6>
                        <div class="mb-3">
                            <div class="bg-light rounded p-3 mb-2">$</div>
                            <div class="bg-light rounded p-3 mb-2">$</div>
                            <div class="bg-light rounded p-3 mb-2">$</div>
                        </div>
                        <div class="bg-warning rounded p-2 text-white fw-bold">$</div>
                    </div>
                    </div>
                </div>
            </div>
            </div>
            
        
        

        <!-- Right Side Text -->
        <div class="col-lg-6 mx-3">
            <h2 class="display-5 fw-bold mb-3">Estimate your revenue<br>based on fulfillment method</h2>
            
            <p class="lead text-muted mb-4">
                You can use our Revenue Calculator to compare estimates for FBA and you own fulfillment method.
            </p>
            
            <a href="#" class="btn btn-link text-dark text-decoration-underline fw-medium fs-5">
                Learn more about the Revenue Calculator →
            </a>
        </div>
    </div>
</div>
</section>



    
<!-- Get Started Section -->
<section class="get-started-section">
    <div class="container">
        <div class="row align-items-center">
            
            <!-- Left Side - Steps -->
            <div class="col-lg-6 ">
                <h1 class="display-5 fw-bold mb-5">Ready to get started?</h1>
                
                <!-- Step 1 -->
                <div class="row mb-2">
                    <div class="col-auto">
                        <span class="step-number">Step 1</span>
                    </div>
                    <div class="col mb-2">
                        <h6 class="step-title">Choose a selling plan</h6>
                        <h6 class="text-muted">
                            A Professional selling plan costs $39.99 a month plus selling fees. It gives you access to advanced programs and tools to help you optimize your business, boost sales, and discover new growth opportunities.
                        </h6>
                        <a href="#" class="link-arrow">Select a selling plan <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="row mb-2">
                    <div class="col-auto">
                        <span class="step-number">Step 2</span>
                    </div>
                    <div class="col mb-2">
                        <h6 class="step-title">Create an Amazon selling account</h6>
                        <h6 class="text-muted">
                            Choose your email and password, set up your selling account, and add other team members to meet your needs and goals.
                        </h6>
                        <a href="#" class="link-arrow">Learn how to register as an Amazon seller <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="row">
                    <div class="col-auto">
                        <span class="step-number">Step 3</span>
                    </div>
                    <div class="col mb-2">
                        <h6 class="step-title">Start selling</h6>
                        <h6 class="text-muted">
                            After you create an account, you can start listing and selling products. You can also build a brand, run promotions, and grow sales.
                        </h6>
                        <a href="#" class="link-arrow">Learn how to sell with Amazon <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <!-- Right Side - Image -->
            <div class="col-lg-6">
                <div class="image-container">
                    <img src="{{ asset('images/laptop.jpg') }}" 
                         class="img-fluid" 
                         alt="Ready to sell on Amazon">
                </div>
            </div>
        </div>
    </div>
</section>





<!-- Main Tools Section -->
<section class="tools-section">
    <div class="container">
        
        <!-- Title -->
        <div class="text-center mb-5">
            <h2 class="display-5 fw-bold">Amazon selling tools and programs</h2>
            <h6 class="lead text-muted mt-3">
                Once you have a selling account, explore services that can help you reach more customers, ship orders, and scale.
            </h6>
        </div>

        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-lg-2 ">
                <div class="sticky-top" style="top: 20px;">
                    <small class="text-muted text-uppercase">BACK TO TOP</small>
                    <h5 class="fw-bold mt-2 mx-6">Connect with more customers</h5>
                    <ul class="list-unstyled mt-3 small">
                        <li class="mb-2">Simplify shipping and fulfillment</li>
                        
                    </ul>
                </div>
            </div>

            <!-- Right Cards -->
            <div class="col-lg-9">
                <h3 class="fw-bold mx-4 mb-4">Connect with more customers</h3>
                <div class="row g-4">

                    <!-- Card 1: Amazon Brand Registry -->
                    <div class="col-md-4">
                        <div class="tool-card">
                            <div class="icon-circle">
                                📦
                            </div>
                            <h4 class="fw-bold">Amazon Brand Registry</h4>
                            <h6 class="text-muted mt-3">
                                Start your brand’s Amazon journey by enrolling in Amazon Brand Registry for free. After enrolling, you become eligible to activate a suite of brand-building tools and protection benefits.
                            </h6>
                            <a href="#" class="learn-more mt-auto d-block">Learn more →</a>
                        </div>
                    </div>

                    <!-- Card 2: Amazon Ads -->
                    <div class="col-md-4">
                        <div class="tool-card">
                            <div class="icon-circle">
                                ⚙️
                            </div>
                            <h4 class="fw-bold">Amazon Ads</h4>
                            <h6 class="text-muted mt-3">
                                Boost visibility for your products and brand with cost-per-click (CPC) ads and other advertising tools. Brands enrolled in Brand Registry can also create and customize a Brand Store—a dedicated space on Amazon where you can showcase your brand.
                            </h6>
                            <a href="#" class="learn-more mt-auto d-block">Learn more →</a>
                        </div>
                    </div>

                    <!-- Card 3: Buy with Prime -->
                    <div class="col-md-4">
                        <div class="tool-card">
                            <div class="icon-circle">
                                🛍️
                            </div>
                            <h4 class="fw-bold">Buy with Prime</h4>
                            <h6 class="text-muted mt-3">
                                Display the Prime logo and delivery promise on your own website. Increase conversion by offering fast, free delivery and a checkout experience that customers love.
                            </h6>
                            <a href="#" class="learn-more mt-auto d-block">Learn more →</a>
                        </div>
                    </div>

                </div>
                <div class="col-md-4 pt-4 pe-3 ">
                        <div class="tool-card">
                            <div class="icon-circle">
                                🙂 
 </div>
                            <h4 class="fw-bold">Amazon Business</h4>
                            <h6 class="text-muted mt-3">
                                Connect with business-to-business (B2B) customers through Amazon Business and offer bulk selection, customized pricing, and other B2B features.
                            </h6>
                            <a href="#" class="learn-more mt-auto d-block">Learn more →</a>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</section>

<section>



<!-- Main Content -->
<div class="section-bg">
    <div class="container">
        <div class="row">
            
            <!-- Left Sidebar -->
           <div class="row">
            <!-- Left Sidebar -->
            <div class="col-lg-2">
                <div class="sticky-top" style="top: 20px;">
                    <small class="text-muted text-uppercase">BACK TO TOP</small>
                    
                    <ul class="list-unstyled mt-3 small">
                        <li class="mb-2">Connect with more customers</li>
                        
                    </ul>
                    <h5 class="fw-bold mt-2 mx-6">Simplify shipping and fulfillment</h5>
                </div>
            </div>

            <!-- Right Content -->
            <div class="col-lg-9">
                <h3 class="fw-bold mx-4 mb-4">Simplify shipping and fulfillment</h3>

                <!-- Main FBA Card -->
                <div class="row mb-5">
                    <div class="col-lg-7">
                        <div class="main-card-2 ">
                            <div class="icon-box">
                                📦
                            </div>
                            <h4 class="fw-bold">Fulfillment by Amazon (FBA)</h4>
                            <p class="mt-3">
                                Enroll products in Fulfillment by Amazon (FBA) to offer free, two-day shipping through Prime. With FBA, we'll pick, pack, and ship orders, as well as handle customer service and returns.
                            </p>
                            <a href="#" class="fw-medium text-dark text-decoration-underline">Learn more →</a>
                        </div>
                    </div>
                    <div class="col-lg-5 d-flex align-items-center">
                        <p class="lead fw-medium">
                            Shipping with FBA costs <strong>70% less per unit</strong> than comparable premium options offered by other major US carriers.
                        </p>
                    </div>
                </div>

                <!-- Three Service Cards -->
                <div class="row g-4">
                    
                    <!-- Fulfilled by Merchant -->
                    <div class="col-md-4">
                        <div class="service-card">
                            <div class="icon-box">
                                📦✋
                            </div>
                            <h5 class="fw-bold">Fulfilled by Merchant</h5>
                            <p class="text-muted mt-3">
                                Use our suite of solutions to save time and money when you fulfill customer orders yourself. Get great shipping rates while offering fast, reliable delivery.
                            </p>
                        </div>
                    </div>

                    <!-- Multi-Channel Fulfillment -->
                    <div class="col-md-4">
                        <div class="service-card">
                            <div class="icon-box">
                                🏪
                            </div>
                            <h5 class="fw-bold">Multi-Channel Fulfillment (MCF)</h5>
                            <p class="text-muted mt-3">
                                Use your FBA inventory to fulfill customer orders across various sales channels like your own website.
                            </p>
                        </div>
                    </div>

                    <!-- Supply Chain by Amazon -->
                    <div class="col-md-4">
                        <div class="service-card">
                            <div class="icon-box">
                                🚚
                            </div>
                            <h5 class="fw-bold">Supply Chain by Amazon</h5>
                            <p class="text-muted mt-3">
                                Supply Chain by Amazon is an automated set of supply chain services to get products from manufacturers to customers around the world. Keep products in stock, provide faster and more reliable shipping, and significantly lower your operating expenses.
                            </p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</section>


    
<!-- FAQ Section -->
<section class="faq-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                
                <!-- Title -->
                <h1 class="display-5 fw-bold text-center mb-5">Frequently Asked Questions</h1>
                
                <!-- FAQ Items -->
                <div class="faq-list">

                    <!-- Question 1 -->
                    <div class="faq-question d-flex justify-content-between align-items-center" onclick="toggleFAQ(this)">
                        <span class="question">How do I start selling with Amazon?</span>
                        <span class="plus-icon">+</span>
                    </div>

                    <!-- Question 2 -->
                    <div class="faq-question d-flex justify-content-between align-items-center" onclick="toggleFAQ(this)">
                        <span class="question">How much does it cost to sell with Amazon?</span>
                        <span class="plus-icon">+</span>
                    </div>

                    <!-- Question 3 -->
                    <div class="faq-question d-flex justify-content-between align-items-center" onclick="toggleFAQ(this)">
                        <span class="question">How do I fulfill customer orders?</span>
                        <span class="plus-icon">+</span>
                    </div>

                    <!-- Question 4 -->
                    <div class="faq-question d-flex justify-content-between align-items-center" onclick="toggleFAQ(this)">
                        <span class="question">How can I promote and advertise the products I sell?</span>
                        <span class="plus-icon">+</span>
                    </div>

                    <!-- Question 5 -->
                    <div class="faq-question d-flex justify-content-between align-items-center" onclick="toggleFAQ(this)">
                        <span class="question">How do I get paid for my sales in the Amazon store?</span>
                        <span class="plus-icon">+</span>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>




       @endsection