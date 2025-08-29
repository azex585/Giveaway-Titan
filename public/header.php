<?php  
if (!isset($basePath)) { $basePath = '../'; }
if (!isset($userDisplayName)) { $userDisplayName = 'Abdelhamid Smatt'; }
if (!isset($userInitials)) { $userInitials = 'AS'; }
if (!isset($userAvatarUrl)) { $userAvatarUrl = null; }
if (!isset($unreadNotificationsCount)) { $unreadNotificationsCount = 3; }

ob_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>GiveawaysTitan Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --gold: #D4A642;
      --bronze: #8B5A2B;
      --dark-brown: #4B2E1A;
      --beige: #F5E6D3;
      --sidebar-width: 260px;
      --sidebar-collapsed: 80px;
      --header-height: 70px;
    }

    body {
      margin: 0;
      font-family: 'Montserrat', sans-serif;
      background: #fafafa;
      color: #2B1B10;
      display: flex;
      flex-direction: column;
    }

    /* Header */
    .dashboard-header {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: var(--header-height);
      background: linear-gradient(135deg, var(--dark-brown) 0%, var(--bronze) 100%);
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 0 30px;
      z-index: 1000;
    }

    .header-left {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .header-left img {
      height: 32px;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: var(--header-height);
      left: 0;
      width: var(--sidebar-width);
      height: calc(100vh - var(--header-height));
      background: linear-gradient(180deg, var(--dark-brown), var(--bronze));
      color: var(--beige);
      transition: width 0.3s ease;
      overflow: hidden;
      z-index: 900;
      display: flex;
      flex-direction: column;
    }

    .sidebar.collapsed {
      width: var(--sidebar-collapsed);
    }

    .sidebar-toggle {
      display: flex;
      justify-content: center;
      padding: 10px 0;
      border-bottom: 1px solid rgba(255,255,255,0.2);
    }

    .sidebar-toggle button {
      background: none;
      border: none;
      color: var(--beige);
      font-size: 1.4rem;
      cursor: pointer;
      transition: transform 0.3s;
    }

    .sidebar-toggle button:hover {
      color: var(--gold);
      transform: rotate(90deg);
    }

    .sidebar-nav {
      padding: 16px 0;
      flex-grow: 1;
    }

    .sidebar-nav a {
      display: flex;
      align-items: center;
      gap: 14px;
      color: var(--beige);
      padding: 12px 20px;
      text-decoration: none;
      transition: all 0.3s ease;
      white-space: nowrap;
    }

    .sidebar-nav a:hover {
      background: rgba(255,255,255,0.1);
      color: white;
    }

    .sidebar-nav a.active {
      background: rgba(212,166,66,0.15);
      border-left: 4px solid var(--gold);
      color: var(--gold);
    }

    .sidebar.collapsed .sidebar-nav a span {
      display: none;
    }

    .sidebar.collapsed .sidebar-nav a {
      justify-content: center;
      padding: 12px;
    }

    /* Content */
    .content-wrapper {
      margin-top: var(--header-height);
      margin-left: var(--sidebar-width);
      padding: 20px;
      transition: margin-left 0.3s ease;
    }

    .sidebar.collapsed ~ .content-wrapper {
      margin-left: var(--sidebar-collapsed);
    }

    /* User Profile */
    .user-profile {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      position: relative;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: var(--gold);
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      color: var(--dark-brown);
    }

    .profile-dropdown {
      position: absolute;
      top: 100%;
      right: 0;
      background: white;
      border-radius: 8px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
      display: none;
      flex-direction: column;
      min-width: 200px;
      margin-top: 10px;
      overflow: hidden;
    }

    .profile-dropdown a {
      padding: 12px 16px;
      color: #333;
      text-decoration: none;
      transition: background 0.2s;
    }

    .profile-dropdown a:hover {
      background: #f5f5f5;
    }

    .user-profile.open .profile-dropdown {
      display: flex;
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="dashboard-header">
    <div class="header-left">
      <img src="assets/brand images/icon.png" alt="Logo">
      <img src="assets/brand images/text.png" alt="GiveawaysTitan" height="22">
    </div>
    <div class="user-profile" id="userProfile">
      <div class="user-avatar"><?= $userInitials ?></div>
      <span><?= htmlspecialchars($userDisplayName) ?></span>
      <div class="profile-dropdown">
        <a href="settings.php"><i class="bi bi-gear"></i> Settings</a>
        <a href="support.php"><i class="bi bi-question-circle"></i> Help & Support</a>
        <a href="logout.php" style="color:#D94F45"><i class="bi bi-box-arrow-right"></i> Logout</a>
      </div>
    </div>
  </header>

  <!-- Sidebar -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-toggle">
      <button id="toggleSidebar"><i class="bi bi-list"></i></button>
    </div>
    <nav class="sidebar-nav">
      <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF'])=='dashboard.php'?'active':'' ?>">
        <i class="bi bi-house-door"></i><span>Home</span>
      </a>
      <a href="giveaways.php" class="<?= basename($_SERVER['PHP_SELF'])=='giveaways.php'?'active':'' ?>">
        <i class="bi bi-gift"></i><span>Giveaways</span>
      </a>
      <a href="participations.php" class="<?= basename($_SERVER['PHP_SELF'])=='participations.php'?'active':'' ?>">
        <i class="bi bi-trophy"></i><span>My Participations</span>
      </a>
      <a href="winners.php" class="<?= basename($_SERVER['PHP_SELF'])=='winners.php'?'active':'' ?>">
        <i class="bi bi-star"></i><span>Winners</span>
      </a>
      <a href="notifications.php" class="<?= basename($_SERVER['PHP_SELF'])=='notifications.php'?'active':'' ?>">
        <i class="bi bi-bell"></i><span>Notifications</span>
        <?php if ($unreadNotificationsCount > 0): ?>
        <span class="badge bg-danger ms-auto"><?= $unreadNotificationsCount ?></span>
        <?php endif; ?>
      </a>
    </nav>
  </aside>

  

  <script>
    // Sidebar toggle
    document.getElementById("toggleSidebar").addEventListener("click", function(){
      document.getElementById("sidebar").classList.toggle("collapsed");
    });

    // Profile dropdown
    const profile = document.getElementById("userProfile");
    profile.addEventListener("click", () => {
      profile.classList.toggle("open");
    });
  </script>
