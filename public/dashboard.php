<?php
// dashboard.php
include('header.php'); 
$basePath = '../';
$userDisplayName = 'Abdelhamid Smatt';
$userInitials = 'AS';
$userAvatarUrl = null;
$unreadNotificationsCount = 3;
$pageTitle = 'Dashboard';

// Mock data for frontend development
$userParticipationsCount = 42;
$userWinsCount = 5;
$recentParticipations = [
    [
        'giveaway_title' => 'iPhone 15 Pro Giveaway',
        'participated_at' => '2025-08-18',
        'is_winner' => true,
        'completion_source' => 'twitter'
    ],
    [
        'giveaway_title' => 'PlayStation 5 Bundle',
        'participated_at' => '2025-08-15',
        'is_winner' => false,
        'completion_source' => 'instagram'
    ],
    [
        'giveaway_title' => 'Gaming Chair Deluxe',
        'participated_at' => '2025-08-10',
        'is_winner' => false,
        'completion_source' => 'facebook'
    ]
];

// Start output buffering to capture content for header
ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?> - GiveawaysTitan</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold: #D4A642;
      --bronze: #8B5A2B;
      --dark-brown: #4B2E1A;
      --beige: #F5E6D3;
      --red: #D94F45;
      --gray: #6c757d;
    }

    @keyframes slideDown {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }

    @keyframes scaleIn {
      from {
        opacity: 0;
        transform: scale(0.95);
      }
      to {
        opacity: 1;
        transform: scale(1);
      }
    }

    @keyframes slideInLeft {
      from {
        opacity: 0;
        transform: translateX(-20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes slideInRight {
      from {
        opacity: 0;
        transform: translateX(20px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @keyframes pulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.05); }
      100% { transform: scale(1); }
    }

    @keyframes shine {
      0% {
        background-position: -100px;
      }
      40%, 100% {
        background-position: 300px;
      }
    }

    body {
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      background: #fafafa;
      color: #2B1B10;
      display: flex;
      flex-direction: column;
    }

    /* Content */
    .content-wrapper {
      padding: 20px;
      min-height: 100vh;
    }

    /* Dashboard specific styles */
    .dashboard-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 2rem;
      animation: fadeIn 0.5s ease-out;
    }

    .section-divider {
      height: 8px;
      background: linear-gradient(90deg, var(--gold) 0%, var(--red) 50%, var(--gold) 100%);
      opacity: 0.8;
      margin: 0 auto;
      border-radius: 4px;
      width: calc(100% - 40px);
      max-width: 100vw;
      box-shadow: 0 2px 10px rgba(212, 166, 66, 0.2);
    }

    .welcome-header {
      margin-bottom: 2rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid #eee;
      animation: slideInLeft 0.6s ease-out;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
      gap: 1.5rem;
      margin-bottom: 2rem;
    }

    .stat-card {
      background: white;
      border-radius: 10px;
      padding: 1.5rem;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      transition: all 0.3s ease;
      border-left: 4px solid var(--gold);
      animation: fadeIn 0.8s ease-out;
      position: relative;
      overflow: hidden;
    }

    .stat-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: linear-gradient(135deg, rgba(212,166,66,0.1) 0%, transparent 100%);
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .stat-card:hover::after {
      opacity: 1;
    }

    .stat-card:nth-child(1) { animation-delay: 0.1s; }
    .stat-card:nth-child(2) { animation-delay: 0.2s; }
    .stat-card:nth-child(3) { animation-delay: 0.3s; }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .stat-card i {
      font-size: 1.8rem;
      color: var(--gold);
      margin-bottom: 1rem;
      transition: transform 0.3s ease;
    }

    .stat-card:hover i {
      animation: pulse 1s infinite;
    }

    .stat-card h3 {
      font-size: 2rem;
      margin: 0;
      color: var(--dark-brown);
      transition: color 0.3s ease;
    }

    .stat-card:hover h3 {
      color: var(--gold);
    }

    .stat-card p {
      color: var(--gray);
      margin: 0.5rem 0 0;
    }

    .card {
      background: white;
      border-radius: 10px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-bottom: 2rem;
      overflow: hidden;
      width: 100%;
      animation: slideInRight 0.7s ease-out;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .card-header {
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: linear-gradient(90deg, #f8f9fa, white);
    }

    .card-header h5 {
      margin: 0;
      font-weight: 600;
    }

    .card-body {
      padding: 1.5rem;
    }

    .participation-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 0;
      border-bottom: 1px solid #f5f5f5;
      transition: background-color 0.2s ease;
      animation: fadeIn 0.5s ease-out;
    }

    .participation-item:nth-child(1) { animation-delay: 0.1s; }
    .participation-item:nth-child(2) { animation-delay: 0.2s; }
    .participation-item:nth-child(3) { animation-delay: 0.3s; }

    .participation-item:hover {
      background-color: #f9f9f9;
    }

    .participation-item:last-child {
      border-bottom: none;
    }

    .badge {
      transition: transform 0.2s ease;
    }

    .participation-item:hover .badge {
      transform: scale(1.05);
    }

        /* Responsive adjustments */
    @media (max-width: 992px) {
      .stats-grid {
          grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 768px) {      
      .content-wrapper {
        padding: 15px;
      }
      
      .dashboard-container {
        padding: 1rem;
      }
      
      .stats-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 576px) {
      .dashboard-container {
          padding: 0.5rem;
      }
      
      .participation-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
      }
      
      .welcome-header h1 {
        font-size: 1.8rem;
      }
    }
  </style>
</head>
<body>
  <!-- Content area -->
  <div class="content-wrapper">
    <!-- Section Divider after Header -->
    <main class="main-content">
        <div class="section-divider" style="margin-top: 0; margin-bottom: 1rem;"></div>

        <div class="dashboard-container">
            <div class="welcome-header">
                <h1>Welcome back, <?= htmlspecialchars($userDisplayName) ?>! 👋</h1>
                <p class="text-muted">Here's what's happening with your account today</p>
            </div>
            
            <!-- Stats Overview -->
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="bi bi-ticket-perforated"></i>
                    <h3><?= $userParticipationsCount ?></h3>
                    <p>Your Participations</p>
                </div>
                
                <div class="stat-card">
                    <i class="bi bi-trophy"></i>
                    <h3><?= $userWinsCount ?></h3>
                    <p>Giveaways Won</p>
                </div>
                
                <div class="stat-card">
                    <i class="bi bi-graph-up"></i>
                    <h3><?= round(($userWinsCount / max($userParticipationsCount, 1)) * 100, 1) ?>%</h3>
                    <p>Win Rate</p>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="dashboard-container">
            <div class="content-grid" style="grid-template-columns: 1fr; justify-items: center;">
                <!-- Center Column -->
                <div style="max-width: 800px; width: 100%;">
                    <!-- Recent Participations -->
                    <div class="card">
                        <div class="card-header">
                            <h5>Recent Activity</h5>
                            <a href="participations.php" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($recentParticipations)): ?>
                                <?php foreach ($recentParticipations as $participation): ?>
                                    <div class="participation-item">
                                        <div>
                                            <h6><?= htmlspecialchars($participation['giveaway_title']) ?></h6>
                                            <small class="text-muted">
                                                <?= date('M j, Y', strtotime($participation['participated_at'])) ?>
                                            </small>
                                        </div>
                                        <div style="display: flex; gap: 5px; align-items: center;">
                                            <?php if ($participation['is_winner']): ?>
                                                <span class="badge bg-success">Winner</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Participated</span>
                                            <?php endif; ?>
                                            
                                            <?php if (isset($participation['completion_source'])): ?>
                                                <span class="badge bg-info text-dark" style="font-size: 0.7em;">
                                                    <?= strtoupper($participation['completion_source']) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                                    <p class="text-muted">No recent activity yet</p>
                                    <a href="giveaways.php" class="btn btn-primary">Join Giveaways</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Section Divider before Footer -->
        <div class="section-divider" style="margin-top: 2rem; margin-bottom: 0;"></div>
    </main>
  </div>

  <script>

    // Add animation to elements when they come into view
    document.addEventListener('DOMContentLoaded', function() {
      const animatedElements = document.querySelectorAll('.stat-card, .card, .participation-item');
      
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.style.animationPlayState = 'running';
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.1 });
      
      animatedElements.forEach(el => {
        // Pause animations initially
        el.style.animationPlayState = 'paused';
        observer.observe(el);
      });
    });
  </script>
</body>
</html>
<?php
// End output buffering and flush
include('footer.php');
ob_end_flush();
?>