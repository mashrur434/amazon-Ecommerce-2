<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Norman Misfit Dashboard</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Chart.js CDN for the graph -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            background: linear-gradient(to bottom right, #e0f7fa, #ffffff);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            background-color: #3f51b5;
            color: white;
            padding: 20px;
            border-radius: 0 20px 20px 0;
            height: 100vh;
            position: fixed;
        }
        .sidebar-icon {
            display: block;
            margin-bottom: 20px;
            font-size: 1.5rem;
        }
        .profile-img {
            border-radius: 10px;
            width: 100%;
        }
        .green-badge {
            background-color: #4caf50;
            color: white;
            border-radius: 5px;
            padding: 5px 10px;
        }
        .circular-gauge {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            border: 5px solid #3f51b5;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            background-color: white;
            margin: 0 auto;
        }
        .gauge-label {
            font-size: 0.8rem;
            color: #666;
        }
        .gauge-value {
            font-size: 1.5rem;
            font-weight: bold;
        }
        .main-content {
            margin-left: 250px; /* Adjust based on sidebar width */
            padding: 20px;
        }
        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .graph-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .header {
            background-color: transparent;
            padding: 10px;
        }
        .search-bar {
            background-color: white;
            border-radius: 20px;
            padding: 5px 10px;
        }
    </style>
</head>
<body>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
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
</body>
</html>