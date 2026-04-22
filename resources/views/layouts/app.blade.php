<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sell with Amazon</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <!-- Custom CSS Link -->
     <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<!-- Top Navigation Bar -->


    <main>
        @yield('content')
    </main>



<!-- Bootstrap Link -->
<footer class="amazon-footer pt-5 pb-4">
    <div class="container">
        
        <!-- Back to Top -->
        <div class="text-center py-3 border-bottom border-secondary">
            <a href="#" class="text-white text-decoration-none fw-medium">Back to top</a>
        </div>

        <div class="row py-5 g-5">
            
            <!-- Column 1: Get to Know Us -->
            <div class="col-md-3 col-sm-6 footer-column">
                <h5>Get to Know Us</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Careers</a></li>
                    <li><a href="#" class="footer-link">Blog</a></li>
                    <li><a href="#" class="footer-link">About Amazon</a></li>
                    <li><a href="#" class="footer-link">Investor Relations</a></li>
                    <li><a href="#" class="footer-link">Amazon Devices</a></li>
                    <li><a href="#" class="footer-link">Amazon Science</a></li>
                </ul>
            </div>

            <!-- Column 2: Make Money with Us -->
            <div class="col-md-3 col-sm-6 footer-column">
                <h5>Make Money with Us</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Sell products on Amazon</a></li>
                    <li><a href="#" class="footer-link">Sell on Amazon Business</a></li>
                    <li><a href="#" class="footer-link">Sell apps on Amazon</a></li>
                    <li><a href="#" class="footer-link">Become an Affiliate</a></li>
                    <li><a href="#" class="footer-link">Advertise Your Products</a></li>
                    <li><a href="#" class="footer-link">Self-Publish with Us</a></li>
                    <li><a href="#" class="footer-link">Host an Amazon Hub</a></li>
                    <li><a href="#" class="footer-link">› See More Make Money with Us</a></li>
                </ul>
            </div>

            <!-- Column 3: Amazon Payment Products -->
            <div class="col-md-3 col-sm-6 footer-column">
                <h5>Amazon Payment Products</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Amazon Business Card</a></li>
                    <li><a href="#" class="footer-link">Shop with Points</a></li>
                    <li><a href="#" class="footer-link">Reload Your Balance</a></li>
                    <li><a href="#" class="footer-link">Amazon Currency Converter</a></li>
                </ul>
            </div>

            <!-- Column 4: Let Us Help You -->
            <div class="col-md-3 col-sm-6 footer-column">
                <h5>Let Us Help You</h5>
                <ul class="list-unstyled">
                    <li><a href="#" class="footer-link">Amazon and COVID-19</a></li>
                    <li><a href="#" class="footer-link">Your Account</a></li>
                    <li><a href="#" class="footer-link">Your Orders</a></li>
                    <li><a href="#" class="footer-link">Shipping Rates & Policies</a></li>
                    <li><a href="#" class="footer-link">Returns & Replacements</a></li>
                    <li><a href="#" class="footer-link">Manage Your Content and Devices</a></li>
                    <li><a href="#" class="footer-link">Help</a></li>
                </ul>
            </div>
        </div>

        <!-- Bottom Section -->
        <div class="footer-bottom py-4">
            <div class="container">
                <div class="d-flex flex-wrap align-items-center justify-content-center gap-4 mb-4">
                    <!-- Amazon Logo -->
                    <a href="#" class="amazon-logo-footer text-decoration-none">amazon</a>

                    <!-- Language -->
                    <div class="d-flex align-items-center gap-2">
                        <button class="language-selector">
                            <i class="fas fa-globe"></i> English
                        </button>
                    </div>

                    <!-- Currency -->
                    <div class="d-flex align-items-center gap-2">
                        <button class="currency-selector">
                            $ USD - U.S. Dollar
                        </button>
                    </div>

                    <!-- Country -->
                    <div class="d-flex align-items-center gap-2">
                        <button class="country-selector">
                            🇺🇸 United States
                        </button>
                    </div>
                </div>

                <!-- Footer Links Bar -->
                <div class="row text-center text-md-start small">
                    <div class="col-md-12">
                        <div class="d-flex flex-wrap justify-content-center gap-4 gap-md-5">
                            <a href="#" class="footer-link">Amazon Music</a>
                            <a href="#" class="footer-link">Amazon Ads</a>
                            <a href="#" class="footer-link">6pm</a>
                            <a href="#" class="footer-link">AbeBooks</a>
                            <a href="#" class="footer-link">ACX</a>
                            <a href="#" class="footer-link">Sell on Amazon</a>
                            <a href="#" class="footer-link">Veepo</a>
                        </div>
                    </div>
                </div>

                <div class="row mt-3 text-center text-md-start small text-muted">
                    <div class="col-md-12">
                        <div class="d-flex flex-wrap justify-content-center gap-4 gap-md-5">
                            <span>Stream millions of songs</span>
                            <span>Reach customers wherever they spend their time</span>
                            <span>Score deals on fashion brands</span>
                            <span>Books, art &amp; collectibles</span>
                            <span>Audiobook Publishing Made Easy</span>
                            <span>Start a Selling Account</span>
                            <span>Shipping Software Inventory Management</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleFAQ(element) {
        element.classList.toggle('active');
        
        // Optional: You can add answer content here later
        // For now, this just rotates the + icon
    }
</script>
</body>
</html>
