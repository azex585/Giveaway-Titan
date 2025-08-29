<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Platform Statistics - GiveAways Titan Admin</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/date-fns@2.30.0/index.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-date-fns@3.0.0/dist/chartjs-adapter-date-fns.bundle.min.js"></script>
    
    <style>
        :root {
            --primary-gold: #D4A642;
            --secondary-bronze: #8B5A2B;
            --dark-brown: #4B2E1A;
            --light-gold: #F5E6B8;
            --success: #28a745;
            --info: #17a2b8;
            --warning: #ffc107;
            --danger: #dc3545;
            --light: #f8f9fa;
            --dark: #343a40;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--dark);
            line-height: 1.6;
        }

        .admin-layout {
            display: grid;
            grid-template-columns: 280px 1fr;
            min-height: 100vh;
        }

        .sidebar {
            background: linear-gradient(180deg, var(--dark-brown) 0%, var(--secondary-bronze) 100%);
            color: white;
            padding: 2rem 0;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-brand {
            text-align: center;
            padding: 0 1.5rem 2rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 2rem;
        }

        .sidebar-brand img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            margin-bottom: 1rem;
        }

        .sidebar-brand h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary-gold);
        }

        .nav-menu {
            list-style: none;
            padding: 0 1rem;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1rem;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .nav-link:hover,
        .nav-link.active {
            background: rgba(212, 166, 66, 0.2);
            color: var(--primary-gold);
            transform: translateX(5px);
        }

        .nav-link i {
            margin-right: 0.75rem;
            font-size: 1.1rem;
        }

        .main-content {
            padding: 2rem;
            overflow-y: auto;
        }

        .page-header {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
            border-left: 4px solid var(--primary-gold);
        }

        .page-title {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            font-weight: 600;
            color: var(--dark-brown);
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            border-left: 4px solid var(--primary-gold);
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            font-size: 1.5rem;
            color: white;
        }

        .stat-icon.users {
            background: linear-gradient(135deg, var(--success), #20c997);
        }

        .stat-icon.giveaways {
            background: linear-gradient(135deg, var(--primary-gold), #f39c12);
        }

        .stat-icon.participants {
            background: linear-gradient(135deg, var(--info), #3498db);
        }

        .stat-icon.revenue {
            background: linear-gradient(135deg, var(--secondary-bronze), #8B5A2B);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--dark-brown);
            margin-bottom: 0.25rem;
        }

        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
        }

        .stat-change {
            font-size: 0.8rem;
            font-weight: 600;
        }

        .stat-change.positive {
            color: var(--success);
        }

        .stat-change.negative {
            color: var(--danger);
        }

        .chart-container {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .chart-header {
            display: flex;
            justify-content: between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .chart-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark-brown);
        }

        .time-filters {
            display: flex;
            gap: 0.5rem;
        }

        .time-filter {
            padding: 0.5rem 1rem;
            border: 2px solid var(--primary-gold);
            background: transparent;
            color: var(--primary-gold);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .time-filter.active,
        .time-filter:hover {
            background: var(--primary-gold);
            color: white;
        }

        .chart-wrapper {
            position: relative;
            height: 400px;
            margin-bottom: 1rem;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
        }

        .metric-card {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }

        .metric-title {
            font-weight: 600;
            color: var(--dark-brown);
            margin-bottom: 1rem;
        }

        .metric-chart {
            height: 200px;
        }

        @media (max-width: 768px) {
            .admin-layout {
                grid-template-columns: 1fr;
            }
            
            .sidebar {
                display: none;
            }
            
            .main-content {
                padding: 1rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-header {
                flex-direction: column;
                align-items: stretch;
            }
            
            .time-filters {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="admin-layout">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <img src="../assets/brand images/icon.png" alt="GiveAways Titan">
                <h2>Admin Panel</h2>
            </div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                        <i class="bi bi-speedometer2"></i>
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="draws.php" class="nav-link">
                        <i class="bi bi-shuffle"></i>
                        Draws
                    </a>
                </li>
                <li class="nav-item">
                    <a href="statistics.php" class="nav-link active">
                        <i class="bi bi-bar-chart"></i>
                        Statistics
                    </a>
                </li>
                <li class="nav-item">
                    <a href="giveaways.php" class="nav-link">
                        <i class="bi bi-gift"></i>
                        Giveaways
                    </a>
                </li>
                <li class="nav-item">
                    <a href="users.php" class="nav-link">
                        <i class="bi bi-people"></i>
                        Users
                    </a>
                </li>
                <li class="nav-item">
                    <a href="logout.php" class="nav-link">
                        <i class="bi bi-box-arrow-right"></i>
                        Logout
                    </a>
                </li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Platform Analytics</h1>
                <p class="page-subtitle">Track your platform's growth and performance metrics</p>
            </div>

            <!-- Key Metrics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon users">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-value">3,825</div>
                    <div class="stat-label">Total Users</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +47 today
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon giveaways">
                        <i class="bi bi-gift-fill"></i>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">Total Giveaways</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> 8 active
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon participants">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div class="stat-value">15,247</div>
                    <div class="stat-label">Total Participants</div>
                    <div class="stat-change positive">
                        <i class="bi bi-arrow-up"></i> +234 this week
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon revenue">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div class="stat-value">3</div>
                    <div class="stat-label">Pending Draws</div>
                    <div class="stat-change">
                        <i class="bi bi-clock"></i> Scheduled
                    </div>
                </div>
            </div>

            <!-- Main Growth Chart -->
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Platform Growth Overview</h3>
                    <div class="time-filters">
                        <button class="time-filter" data-period="7d">7 Days</button>
                        <button class="time-filter active" data-period="30d">30 Days</button>
                        <button class="time-filter" data-period="90d">90 Days</button>
                        <button class="time-filter" data-period="1y">1 Year</button>
                    </div>
                </div>
                <div class="chart-wrapper">
                    <canvas id="growthChart"></canvas>
                </div>
            </div>

            <!-- Additional Metrics -->
            <div class="metrics-grid">
                <div class="metric-card">
                    <h4 class="metric-title">User Registration Trend</h4>
                    <div class="metric-chart">
                        <canvas id="userChart"></canvas>
                    </div>
                </div>

                <div class="metric-card">
                    <h4 class="metric-title">Giveaway Participation Rate</h4>
                    <div class="metric-chart">
                        <canvas id="participationChart"></canvas>
                    </div>
                </div>

                <div class="metric-card">
                    <h4 class="metric-title">Platform Engagement</h4>
                    <div class="metric-chart">
                        <canvas id="engagementChart"></canvas>
                    </div>
                </div>

                <div class="metric-card">
                    <h4 class="metric-title">Revenue Growth</h4>
                    <div class="metric-chart">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Chart.js configuration
        Chart.defaults.font.family = 'Inter, sans-serif';
        Chart.defaults.color = '#6c757d';

        // Color scheme
        const colors = {
            primary: '#D4A642',
            secondary: '#8B5A2B',
            success: '#28a745',
            info: '#17a2b8',
            warning: '#ffc107',
            danger: '#dc3545'
        };

        // Generate sample data for the last 30 days
        function generateTimeData(days = 30) {
            const data = [];
            const now = new Date();
            
            for (let i = days - 1; i >= 0; i--) {
                const date = new Date(now);
                date.setDate(date.getDate() - i);
                data.push({
                    x: date,
                    date: date.toISOString().split('T')[0]
                });
            }
            return data;
        }

        // Generate growth data
        function generateGrowthData(baseValue, growth = 0.05, volatility = 0.1) {
            const timeData = generateTimeData();
            let currentValue = baseValue;
            
            return timeData.map((point, index) => {
                // Add growth trend
                currentValue = currentValue * (1 + growth + (Math.random() - 0.5) * volatility);
                return {
                    x: point.x,
                    y: Math.round(currentValue)
                };
            });
        }

        // Main Growth Chart
        const growthCtx = document.getElementById('growthChart').getContext('2d');
        const growthChart = new Chart(growthCtx, {
            type: 'line',
            data: {
                datasets: [
                    {
                        label: 'User Registrations',
                        data: generateGrowthData(3000, 0.02, 0.15),
                        borderColor: colors.success,
                        backgroundColor: colors.success + '20',
                        tension: 0.4,
                        fill: false
                    },
                    {
                        label: 'Total Participants',
                        data: generateGrowthData(12000, 0.03, 0.2),
                        borderColor: colors.info,
                        backgroundColor: colors.info + '20',
                        tension: 0.4,
                        fill: false
                    },
                    {
                        label: 'Active Giveaways',
                        data: generateGrowthData(15, 0.015, 0.3),
                        borderColor: colors.primary,
                        backgroundColor: colors.primary + '20',
                        tension: 0.4,
                        fill: false
                    },
                    {
                        label: 'Platform Revenue ($)',
                        data: generateGrowthData(5000, 0.025, 0.25),
                        borderColor: colors.secondary,
                        backgroundColor: colors.secondary + '20',
                        tension: 0.4,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(255, 255, 255, 0.95)',
                        titleColor: '#343a40',
                        bodyColor: '#6c757d',
                        borderColor: '#dee2e6',
                        borderWidth: 1,
                        cornerRadius: 10,
                        displayColors: true
                    }
                },
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            unit: 'day',
                            displayFormats: {
                                day: 'MMM dd'
                            }
                        },
                        grid: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    }
                }
            }
        });

        // User Registration Chart
        const userCtx = document.getElementById('userChart').getContext('2d');
        new Chart(userCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'Daily Registrations',
                    data: generateGrowthData(50, 0.02, 0.4),
                    borderColor: colors.success,
                    backgroundColor: colors.success + '20',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            unit: 'day'
                        },
                        display: false
                    },
                    y: {
                        beginAtZero: true,
                        display: false
                    }
                }
            }
        });

        // Participation Chart
        const participationCtx = document.getElementById('participationChart').getContext('2d');
        new Chart(participationCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'Daily Participations',
                    data: generateGrowthData(200, 0.03, 0.3),
                    borderColor: colors.info,
                    backgroundColor: colors.info + '20',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            unit: 'day'
                        },
                        display: false
                    },
                    y: {
                        beginAtZero: true,
                        display: false
                    }
                }
            }
        });

        // Engagement Chart
        const engagementCtx = document.getElementById('engagementChart').getContext('2d');
        new Chart(engagementCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'Engagement Rate (%)',
                    data: generateGrowthData(75, 0.01, 0.2),
                    borderColor: colors.warning,
                    backgroundColor: colors.warning + '20',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            unit: 'day'
                        },
                        display: false
                    },
                    y: {
                        beginAtZero: true,
                        display: false
                    }
                }
            }
        });

        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                datasets: [{
                    label: 'Daily Revenue ($)',
                    data: generateGrowthData(150, 0.025, 0.35),
                    borderColor: colors.secondary,
                    backgroundColor: colors.secondary + '20',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        type: 'time',
                        time: {
                            unit: 'day'
                        },
                        display: false
                    },
                    y: {
                        beginAtZero: true,
                        display: false
                    }
                }
            }
        });

        // Time filter functionality
        document.querySelectorAll('.time-filter').forEach(button => {
            button.addEventListener('click', function() {
                // Update active state
                document.querySelectorAll('.time-filter').forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                // Update chart data based on selected period
                const period = this.dataset.period;
                let days;
                
                switch(period) {
                    case '7d': days = 7; break;
                    case '30d': days = 30; break;
                    case '90d': days = 90; break;
                    case '1y': days = 365; break;
                    default: days = 30;
                }
                
                // Regenerate data for the selected period
                growthChart.data.datasets[0].data = generateGrowthData(3000, 0.02, 0.15, days);
                growthChart.data.datasets[1].data = generateGrowthData(12000, 0.03, 0.2, days);
                growthChart.data.datasets[2].data = generateGrowthData(15, 0.015, 0.3, days);
                growthChart.data.datasets[3].data = generateGrowthData(5000, 0.025, 0.25, days);
                growthChart.update();
            });
        });
    </script>
</body>
</html>
