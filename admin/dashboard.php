<?php ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GiveAways Titan</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        /* ...existing CSS from statistics.php... */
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
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            color: var(--dark);
            line-height: 1.6;
        }
        .admin-layout { display: grid; grid-template-columns: 280px 1fr; min-height: 100vh; }
        .sidebar { background: linear-gradient(180deg, var(--dark-brown) 0%, var(--secondary-bronze) 100%); color: white; padding: 2rem 0; box-shadow: 2px 0 10px rgba(0,0,0,0.1);}
        .sidebar-brand { text-align: center; padding: 0 1.5rem 2rem; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 2rem;}
        .sidebar-brand img { width: 50px; height: 50px; border-radius: 50%; margin-bottom: 1rem;}
        .sidebar-brand h2 { font-family: 'Playfair Display', serif; font-size: 1.5rem; font-weight: 600; color: var(--primary-gold);}
        .nav-menu { list-style: none; padding: 0 1rem;}
        .nav-item { margin-bottom: 0.5rem;}
        .nav-link { display: flex; align-items: center; padding: 0.75rem 1rem; color: rgba(255,255,255,0.8); text-decoration: none; border-radius: 8px; transition: all 0.3s ease;}
        .nav-link:hover, .nav-link.active { background: rgba(212, 166, 66, 0.2); color: var(--primary-gold); transform: translateX(5px);}
        .nav-link i { margin-right: 0.75rem; font-size: 1.1rem;}
        .main-content { padding: 2rem; overflow-y: auto;}
        .page-header { background: white; padding: 2rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); margin-bottom: 2rem; border-left: 4px solid var(--primary-gold);}
        .page-title { font-family: 'Playfair Display', serif; font-size: 2.5rem; font-weight: 600; color: var(--dark-brown); margin-bottom: 0.5rem;}
        .page-subtitle { color: #6c757d; font-size: 1.1rem;}
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;}
        .stat-card { background: white; padding: 1.5rem; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: transform 0.3s ease; border-left: 4px solid var(--primary-gold);}
        .stat-card:hover { transform: translateY(-5px);}
        .stat-icon { width: 60px; height: 60px; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin-bottom: 1rem; font-size: 1.5rem; color: white;}
        .stat-icon.users { background: linear-gradient(135deg, var(--success), #20c997);}
        .stat-icon.active-users { background: linear-gradient(135deg, var(--info), #3498db);}
        .stat-icon.giveaways { background: linear-gradient(135deg, var(--primary-gold), #f39c12);}
        .stat-icon.active-giveaways { background: linear-gradient(135deg, var(--warning), #ffc107);}
        .stat-value { font-size: 2rem; font-weight: 700; color: var(--dark-brown); margin-bottom: 0.25rem;}
        .stat-label { color: #6c757d; font-size: 0.9rem; margin-bottom: 0.5rem;}
        @media (max-width: 768px) {
            .admin-layout { grid-template-columns: 1fr;}
            .sidebar { display: none;}
            .main-content { padding: 1rem;}
            .page-title { font-size: 2rem;}
            .stats-grid { grid-template-columns: 1fr;}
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
                    <a href="dashboard.php" class="nav-link active">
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
                    <a href="statistics.php" class="nav-link">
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
                <h1 class="page-title">Dashboard</h1>
                <p class="page-subtitle">Quick overview of platform activity and key metrics</p>
            </div>
            <!-- Key Metrics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon users">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-value">3,825</div>
                    <div class="stat-label">Total Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon active-users">
                        <i class="bi bi-person-check-fill"></i>
                    </div>
                    <div class="stat-value">2,950</div>
                    <div class="stat-label">Active Users</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon giveaways">
                        <i class="bi bi-gift-fill"></i>
                    </div>
                    <div class="stat-value">24</div>
                    <div class="stat-label">All Giveaways</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon active-giveaways">
                        <i class="bi bi-gift"></i>
                    </div>
                    <div class="stat-value">8</div>
                    <div class="stat-label">Active Giveaways</div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon users" style="background: linear-gradient(135deg, var(--info), #17a2b8);">
                        <i class="bi bi-person-plus-fill"></i>
                    </div>
                    <div class="stat-value">47</div>
                    <div class="stat-label">Users Joined Today</div>
                </div>
            </div>
            <!-- You can add more dashboard widgets or charts here as needed -->
        </div>
    </div>
</body>
</html>