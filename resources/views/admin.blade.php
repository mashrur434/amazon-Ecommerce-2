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
                    <small>Hello, md.mashrur</small><br>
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
            <a href="Items.blade.php" class="text-white text-decoration-none">Today's Deals</a>
            <a href="PrimeVideo.php" class="text-white text-decoration-none">Prime Video</a>
            <a href="BuyAgain.php" class="text-white text-decoration-none">Buy Again</a>
            <a href="CustomerService.php" class="text-white text-decoration-none">Customer Service</a>
            <a href="Registry.php" class="text-white text-decoration-none">Registry</a>
            <a href="Gift Cards.php" class="text-white text-decoration-none">Gift Cards</a>
            <a href="Sell.php" class="text-white text-decoration-none">Sell</a>
        </div>
    </div>
</div>
    
<section>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar">
                <div class="text-center">
                    <div class="bg-success rounded-circle d-inline-block p-2 mb-3">
                        <span class="text-white">A</span> <!-- Placeholder for logo/icon -->
                    </div>
                    <h5>CURRENT WORKOUT</h5>
                    <h1>0/2</h1>
                    <p class="text-success">KGs -6.9kg (Lost)</p>
                    <p>Start: 129.5kg | Current: 122.6kg</p>
                    <p class="text-success">BODYFAT % -2.50% (Lost)</p>
                    <p>Start: 29.4% | Current: 26.9%</p>
                </div>
                <div class="mt-4">
                    <span class="sidebar-icon">🍴</span> <!-- Fork/knife icon -->
                    <span class="sidebar-icon">🏋️</span> <!-- Dumbbell -->
                    <span class="sidebar-icon">🔍</span> <!-- Scan -->
                    <span class="sidebar-icon">📷</span> <!-- Photo -->
                    <span class="sidebar-icon">💬</span> <!-- Message -->
                    <span class="sidebar-icon">🎯</span> <!-- Target -->
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 main-content">
                <!-- Header -->
                <div class="header d-flex justify-content-between align-items-center mb-4">
                    <h2>Hello, James ! <br><small>Welcome to Norman Misfit</small></h2>
                    <div class="d-flex">
                        <input type="text" class="form-control search-bar me-2" placeholder="Q Search..">
                        <span class="me-2">⚙️</span> <!-- Gear icon -->
                        <span>🔔</span> <!-- Bell icon -->
                    </div>
                </div>

                <div class="row">
                    <!-- Profile Section -->
                    <div class="col-md-4">
                        <div class="card stat-card">
                            <img src="https://via.placeholder.com/300x400?text=Profile+Image" alt="Profile" class="profile-img">
                            <h5>Jarrad Jackson</h5>
                            <p>jarrad.jackson@gmail.com</p>
                            <p>28, M</p>
                            <span class="green-badge">Trainer</span>
                            <p>Primary Trainer <br>Steve Hills</p>
                            <h6>CONTACT INFORMATION</h6>
                            <p>Mobile <br>0401 845 683</p>
                            <p>Skype (username) <br>Jarrad.J45</p>
                            <p>1RM PB's <br>Laying leg curl <br>West End 45th Street, San Francisco <br>90123 California, US</p>
                            <p>Weight <br>10.00 kg</p>
                            <!-- Small profile at bottom -->
                            <div class="d-flex align-items-center mt-3">
                                <img src="https://via.placeholder.com/50?text=Steve" alt="Steve" class="rounded-circle me-2" width="50">
                                <!-- Add name if needed -->
                            </div>
                        </div>
                    </div>

                    <!-- Stats and Gauges -->
                    <div class="col-md-8">
                        <div class="row mb-4">
                            <div class="col-md-3 text-center">
                                <div class="circular-gauge">
                                    <span class="gauge-value">6</span>
                                    <span class="gauge-label">Hours</span>
                                </div>
                                <p>SLEEP</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="circular-gauge">
                                    <span class="gauge-value">6.5</span>
                                    <span class="gauge-label">pH</span>
                                </div>
                                <p>DIGESTION</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="circular-gauge">
                                    <span class="gauge-value">926</span>
                                    <span class="gauge-label">PSM</span>
                                </div>
                                <p>STRESS</p>
                            </div>
                            <div class="col-md-3 text-center">
                                <div class="circular-gauge">
                                    <span class="gauge-value">3,567</span>
                                    <span class="gauge-label">Kilojoul</span>
                                </div>
                                <p>ENERGY</p>
                            </div>
                        </div>

                        <!-- Graph Section -->
                        <div class="graph-card">
                            <div class="d-flex justify-content-between">
                                <h5>WEIGHT GRAPH</h5>
                                <div>
                                    <span class="me-2">1 Mon</span>
                                    <span class="me-2">3 Mon</span>
                                    <span class="me-2">6 Mon</span>
                                    <span class="me-2">1 Year</span>
                                    <select class="form-select d-inline-block w-auto">
                                        <option>Weight</option>
                                    </select>
                                </div>
                            </div>
                            <canvas id="weightChart" height="200"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS CDN -->
    
    <script>
        // Sample Chart.js configuration for the weight graph
        const ctx = document.getElementById('weightChart').getContext('2d');
        const weightChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Nov 2017', 'Nov 2017', 'Dec 2017', 'Dec 2017', 'Jan 2018', 'Mar 2018', 'Apr 2018'],
                datasets: [
                    {
                        label: 'Body Weight [Kg]',
                        data: [160, 155, 150, 145, 140, 135, 130],
                        borderColor: '#f06292',
                        tension: 0.1
                    },
                    {
                        label: 'Body Fat [Kg]',
                        data: [140, 135, 130, 125, 120, 115, 110],
                        borderColor: '#ab47bc',
                        tension: 0.1
                    },
                    {
                        label: 'Muscle Mass [Kg]',
                        data: [120, 115, 110, 105, 100, 95, 90],
                        borderColor: '#ffeb3b',
                        tension: 0.1
                    },
                    {
                        label: 'Body Fat %',
                        data: [40, 38, 36, 34, 32, 30, 28],
                        borderColor: '#4caf50',
                        tension: 0.1
                    }
                ]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: false,
                        min: 20,
                        max: 200
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
</section>