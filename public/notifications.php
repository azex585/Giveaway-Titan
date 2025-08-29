<?php
$pageTitle = 'Notifications';

// Mock notifications data (in real implementation, fetch from database based on logged-in user)
$notifications = [
    [
        'id' => 1,
        'type' => 'giveaway_won',
        'title' => 'Congratulations! You Won!',
        'message' => 'You have won the iPhone 15 Pro Max Giveaway! Check your email for prize claim instructions.',
        'timestamp' => '2025-01-15 14:30:00',
        'read' => false,
        'priority' => 'high',
        'icon' => 'bi-trophy-fill',
        'color' => 'success',
        'related_data' => [
            'giveaway_id' => 1,
            'prize_value' => '$1,199'
        ]
    ],
    [
        'id' => 2,
        'type' => 'giveaway_entered',
        'title' => 'Entry Confirmed',
        'message' => 'Your entry for the Gaming Setup Bundle Giveaway has been confirmed. Good luck!',
        'timestamp' => '2025-01-14 09:15:00',
        'read' => true,
        'priority' => 'medium',
        'icon' => 'bi-check-circle-fill',
        'color' => 'info',
        'related_data' => [
            'giveaway_id' => 2
        ]
    ],
    [
        'id' => 3,
        'type' => 'giveaway_ended',
        'title' => 'Giveaway Results',
        'message' => 'The MacBook Air M3 Giveaway has ended. Winner will be announced within 48 hours.',
        'timestamp' => '2025-01-13 23:59:00',
        'read' => true,
        'priority' => 'medium',
        'icon' => 'bi-calendar-x',
        'color' => 'warning',
        'related_data' => [
            'giveaway_id' => 3
        ]
    ],
    [
        'id' => 4,
        'type' => 'account_update',
        'title' => 'Profile Updated',
        'message' => 'Your profile information has been successfully updated.',
        'timestamp' => '2025-01-12 16:45:00',
        'read' => true,
        'priority' => 'low',
        'icon' => 'bi-person-check',
        'color' => 'info',
        'related_data' => []
    ],
    [
        'id' => 5,
        'type' => 'welcome',
        'title' => 'Welcome to GiveawaysTitan!',
        'message' => 'Thank you for joining GiveawaysTitan! Start participating in amazing giveaways and win incredible prizes.',
        'timestamp' => '2025-01-10 12:00:00',
        'read' => true,
        'priority' => 'high',
        'icon' => 'bi-gift-fill',
        'color' => 'primary',
        'related_data' => []
    ],
    [
        'id' => 6,
        'type' => 'giveaway_reminder',
        'title' => 'Giveaway Ending Soon',
        'message' => 'The $1,000 Amazon Gift Card Giveaway ends in 24 hours! Don\'t miss your chance to win.',
        'timestamp' => '2025-01-11 10:30:00',
        'read' => false,
        'priority' => 'medium',
        'icon' => 'bi-alarm',
        'color' => 'warning',
        'related_data' => [
            'giveaway_id' => 4
        ]
    ],
    [
        'id' => 7,
        'type' => 'security',
        'title' => 'Security Alert',
        'message' => 'Your password was changed successfully. If this wasn\'t you, please contact support immediately.',
        'timestamp' => '2025-01-09 14:20:00',
        'read' => true,
        'priority' => 'high',
        'icon' => 'bi-shield-check',
        'color' => 'danger',
        'related_data' => []
    ],
    [
        'id' => 8,
        'type' => 'giveaway_new',
        'title' => 'New Giveaway Available',
        'message' => 'A new PlayStation 5 Bundle Giveaway is now live! Enter now for your chance to win.',
        'timestamp' => '2025-01-08 08:00:00',
        'read' => true,
        'priority' => 'medium',
        'icon' => 'bi-plus-circle-fill',
        'color' => 'primary',
        'related_data' => [
            'giveaway_id' => 5
        ]
    ]
];

// Sort by timestamp (newest first) by default
usort($notifications, function($a, $b) {
    return strtotime($b['timestamp']) - strtotime($a['timestamp']);
});

// Calculate unread count
$unreadCount = count(array_filter($notifications, function($notification) {
    return !$notification['read'];
}));

include 'header.php';
?>

<style>
:root {
  --gold: #D4A642;
  --bronze: #8B5A2B;
  --dark-brown: #4B2E1A;
  --red: #D94F45;
  --gray: #5A5A5A;
  --beige: #F5E6D3;
  --off-white: #FAF9F6;
  --text: #2B1B10;
  --shadow-light: rgba(75, 46, 26, 0.08);
  --shadow-medium: rgba(75, 46, 26, 0.15);
  --transition-smooth: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
  --success: #28a745;
  --warning: #ffc107;
  --info: #17a2b8;
  --danger: #dc3545;
  --primary: #007bff;
}

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Montserrat', sans-serif;
  background: var(--off-white);
  color: var(--text);
  line-height: 1.6;
}

.content-wrapper {
  margin-left: var(--sidebar-width);
  margin-top: var(--header-height);
  min-height: calc(100vh - var(--header-height));
  transition: margin-left 0.3s ease;
}

.section-divider {
  height: 8px;
  background: linear-gradient(90deg, var(--gold) 0%, var(--red) 50%, var(--gold) 100%);
  margin: 0 auto 2rem;
  border-radius: 4px;
  width: calc(100% - 40px);
  max-width: 1200px;
  box-shadow: 0 2px 10px rgba(212, 166, 66, 0.2);
  opacity: 0;
  animation: slideInFromTop 0.8s ease-out 0.2s forwards;
}

.notifications-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
  opacity: 0;
  animation: fadeInUp 0.8s ease-out 0.4s forwards;
}

/* Page Header */
.page-header {
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(139, 90, 43, 0.05) 100%);
  border-radius: 20px;
  padding: 3rem;
  margin-bottom: 3rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border: 1px solid rgba(212, 166, 66, 0.2);
  position: relative;
  overflow: hidden;
  text-align: center;
}

.page-header::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -20%;
  width: 200px;
  height: 200px;
  background: radial-gradient(circle, rgba(212, 166, 66, 0.1) 0%, transparent 70%);
  border-radius: 50%;
}

.page-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2rem, 4vw, 3.5rem);
  color: var(--dark-brown);
  margin-bottom: 1rem;
  font-weight: 700;
  text-shadow: 0 2px 4px rgba(0,0,0,0.1);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 1rem;
}

.unread-badge {
  background: var(--red);
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 1rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  animation: pulse 2s infinite;
}

.page-subtitle {
  color: var(--gray);
  font-size: 1.2rem;
  font-weight: 500;
}

/* Filter and Sort Section */
.filter-sort-section {
  background: white;
  border-radius: 20px;
  padding: 2.5rem;
  margin-bottom: 3rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-top: 5px solid var(--gold);
}

.filter-controls {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 2rem;
  margin-bottom: 2rem;
}

.filter-tabs {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

.filter-tab {
  background: var(--beige);
  color: var(--gray);
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.filter-tab:hover,
.filter-tab.active {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.sort-controls {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.sort-btn {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  display: flex;
  align-items: center;
  gap: 0.5rem;
  font-family: 'Montserrat', sans-serif;
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.sort-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(212, 166, 66, 0.4);
}

.sort-btn.asc {
  background: linear-gradient(135deg, var(--gray) 0%, #6A6A6A 100%);
  color: white;
}

.time-filters {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
  gap: 1rem;
}

.time-filter-btn {
  background: var(--beige);
  color: var(--gray);
  border: 2px solid #e9ecef;
  padding: 0.8rem 1rem;
  border-radius: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
  text-align: center;
}

.time-filter-btn:hover,
.time-filter-btn.active {
  background: linear-gradient(135deg, var(--info) 0%, #20c4e0 100%);
  color: white;
  border-color: var(--info);
  transform: translateY(-2px);
}

.mark-all-btn {
  background: var(--success);
  color: white;
  border: none;
  padding: 0.8rem 1.5rem;
  border-radius: 25px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.mark-all-btn:hover {
  background: #34ce57;
  transform: translateY(-2px);
}

/* Notifications List */
.notifications-list {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
}

.notification-item {
  background: white;
  border-radius: 15px;
  padding: 2rem;
  box-shadow: 0 4px 20px var(--shadow-light);
  border-left: 5px solid var(--gold);
  transition: var(--transition-smooth);
  display: flex;
  gap: 1.5rem;
  align-items: flex-start;
  position: relative;
  cursor: pointer;
}

.notification-item.unread {
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.05) 0%, rgba(245, 230, 211, 0.1) 100%);
  border-left-color: var(--gold);
  box-shadow: 0 6px 25px var(--shadow-medium);
}

.notification-item.unread::before {
  content: '';
  position: absolute;
  top: 1rem;
  right: 1rem;
  width: 12px;
  height: 12px;
  background: var(--red);
  border-radius: 50%;
  animation: pulse 2s infinite;
}

.notification-item:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 30px var(--shadow-medium);
}

.notification-item.success {
  border-left-color: var(--success);
}

.notification-item.warning {
  border-left-color: var(--warning);
}

.notification-item.info {
  border-left-color: var(--info);
}

.notification-item.danger {
  border-left-color: var(--danger);
}

.notification-item.primary {
  border-left-color: var(--primary);
}

.notification-icon {
  flex: 0 0 auto;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  color: white;
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.notification-icon.success {
  background: linear-gradient(135deg, var(--success) 0%, #34ce57 100%);
  box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.notification-icon.warning {
  background: linear-gradient(135deg, var(--warning) 0%, #ffda6a 100%);
  box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
}

.notification-icon.info {
  background: linear-gradient(135deg, var(--info) 0%, #20c4e0 100%);
  box-shadow: 0 4px 15px rgba(23, 162, 184, 0.3);
}

.notification-icon.danger {
  background: linear-gradient(135deg, var(--danger) 0%, #e85b75 100%);
  box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
}

.notification-icon.primary {
  background: linear-gradient(135deg, var(--primary) 0%, #4da3e0 100%);
  box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
}

.notification-content {
  flex: 1;
}

.notification-title {
  font-size: 1.3rem;
  font-weight: 700;
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-family: 'Playfair Display', serif;
}

.notification-message {
  color: var(--gray);
  margin-bottom: 1rem;
  line-height: 1.6;
}

.notification-meta {
  display: flex;
  justify-content: space-between;
  align-items: center;
  flex-wrap: wrap;
  gap: 1rem;
}

.notification-time {
  color: var(--gray);
  font-size: 0.9rem;
  display: flex;
  align-items: center;
  gap: 0.3rem;
}

.notification-priority {
  padding: 0.3rem 0.8rem;
  border-radius: 15px;
  font-size: 0.8rem;
  font-weight: 600;
  text-transform: uppercase;
}

.priority-high {
  background: rgba(220, 53, 69, 0.1);
  color: var(--danger);
  border: 1px solid rgba(220, 53, 69, 0.2);
}

.priority-medium {
  background: rgba(255, 193, 7, 0.1);
  color: #b8860b;
  border: 1px solid rgba(255, 193, 7, 0.2);
}

.priority-low {
  background: rgba(23, 162, 184, 0.1);
  color: var(--info);
  border: 1px solid rgba(23, 162, 184, 0.2);
}

.notification-actions {
  display: flex;
  gap: 0.5rem;
}

.action-btn {
  background: transparent;
  border: 1px solid var(--gold);
  color: var(--gold);
  padding: 0.4rem 0.8rem;
  border-radius: 20px;
  font-size: 0.8rem;
  cursor: pointer;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
}

.action-btn:hover {
  background: var(--gold);
  color: var(--dark-brown);
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  background: white;
  border-radius: 20px;
  box-shadow: 0 8px 32px var(--shadow-light);
}

.empty-state i {
  font-size: 4rem;
  color: var(--gold);
  margin-bottom: 2rem;
  opacity: 0.5;
}

.empty-state h3 {
  color: var(--dark-brown);
  margin-bottom: 1rem;
  font-size: 1.5rem;
  font-family: 'Playfair Display', serif;
}

.empty-state p {
  color: var(--gray);
}

/* Animations */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes slideInFromTop {
  from {
    opacity: 0;
    transform: translateY(-30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes pulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.1); }
}

/* Responsive Design */
@media (max-width: 992px) {
  .content-wrapper {
    margin-left: 0;
  }
  
  .filter-controls {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .filter-tabs {
    justify-content: center;
  }
  
  .sort-controls {
    justify-content: center;
  }
  
  .notification-item {
    flex-direction: column;
    text-align: center;
  }
  
  .notification-icon {
    align-self: center;
  }
  
  .notification-meta {
    justify-content: center;
  }
}

@media (max-width: 768px) {
  .notifications-container {
    padding: 1rem;
  }
  
  .page-header {
    padding: 2rem;
  }
  
  .filter-sort-section {
    padding: 2rem;
  }
  
  .page-title {
    flex-direction: column;
    gap: 0.5rem;
  }
  
  .filter-tabs {
    flex-direction: column;
    align-items: center;
  }
  
  .filter-tab {
    width: 100%;
    max-width: 300px;
    justify-content: center;
  }
  
  .time-filters {
    grid-template-columns: 1fr;
  }
  
  .notification-item {
    padding: 1.5rem;
  }
}

@media (max-width: 480px) {
  .notification-item {
    padding: 1rem;
  }
  
  .notification-icon {
    width: 50px;
    height: 50px;
    font-size: 1.2rem;
  }
  
  .notification-title {
    font-size: 1.1rem;
  }
  
  .filter-tab,
  .sort-btn,
  .time-filter-btn,
  .mark-all-btn {
    padding: 0.6rem 1rem;
    font-size: 0.9rem;
  }
}
</style>

<div class="content-wrapper">
  <div class="section-divider"></div>
  
  <div class="notifications-container">
    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">
        <i class="bi bi-bell-fill"></i>
        Notifications
        <?php if ($unreadCount > 0): ?>
        <span class="unread-badge">
          <i class="bi bi-exclamation-circle"></i>
          <?= $unreadCount ?> Unread
        </span>
        <?php endif; ?>
      </h1>
      <p class="page-subtitle">Stay updated with your giveaway activities and account changes</p>
    </div>

    <!-- Filter and Sort Section -->
    <div class="filter-sort-section">
      <div class="filter-controls">
        <div class="filter-tabs">
          <button class="filter-tab active" data-filter="all">
            <i class="bi bi-list"></i>
            All Notifications
          </button>
          <button class="filter-tab" data-filter="unread">
            <i class="bi bi-circle-fill"></i>
            Unread
          </button>
          <button class="filter-tab" data-filter="giveaway_won">
            <i class="bi bi-trophy-fill"></i>
            Wins
          </button>
          <button class="filter-tab" data-filter="giveaway_entered">
            <i class="bi bi-check-circle"></i>
            Entries
          </button>
          <button class="filter-tab" data-filter="account_update">
            <i class="bi bi-person-gear"></i>
            Account
          </button>
          <button class="filter-tab" data-filter="security">
            <i class="bi bi-shield-check"></i>
            Security
          </button>
        </div>
        
        <div class="sort-controls">
          <button class="sort-btn" id="sortBtn" data-order="desc">
            <i class="bi bi-sort-down" id="sortIcon"></i>
            <span id="sortText">Newest First</span>
          </button>
          <button class="mark-all-btn" id="markAllBtn">
            <i class="bi bi-check-all"></i>
            Mark All Read
          </button>
        </div>
      </div>
      
      <div class="time-filters">
        <button class="time-filter-btn active" data-days="all">All Time</button>
        <button class="time-filter-btn" data-days="1">Today</button>
        <button class="time-filter-btn" data-days="7">Last 7 Days</button>
        <button class="time-filter-btn" data-days="30">Last 30 Days</button>
        <button class="time-filter-btn" data-days="90">Last 3 Months</button>
      </div>
    </div>

    <!-- Notifications List -->
    <div class="notifications-list" id="notificationsList">
      <?php foreach ($notifications as $notification): ?>
      <div class="notification-item <?= $notification['read'] ? '' : 'unread' ?> <?= htmlspecialchars($notification['color']) ?>" 
           data-type="<?= htmlspecialchars($notification['type']) ?>"
           data-read="<?= $notification['read'] ? 'true' : 'false' ?>"
           data-timestamp="<?= htmlspecialchars($notification['timestamp']) ?>"
           data-priority="<?= htmlspecialchars($notification['priority']) ?>"
           data-id="<?= $notification['id'] ?>">
        
        <div class="notification-icon <?= htmlspecialchars($notification['color']) ?>">
          <i class="<?= htmlspecialchars($notification['icon']) ?>"></i>
        </div>
        
        <div class="notification-content">
          <h3 class="notification-title"><?= htmlspecialchars($notification['title']) ?></h3>
          <p class="notification-message"><?= htmlspecialchars($notification['message']) ?></p>
          
          <div class="notification-meta">
            <div class="notification-time">
              <i class="bi bi-clock"></i>
              <span class="time-ago" data-timestamp="<?= htmlspecialchars($notification['timestamp']) ?>">
                <?= date('M j, Y g:i A', strtotime($notification['timestamp'])) ?>
              </span>
            </div>
            
            <div class="notification-priority priority-<?= htmlspecialchars($notification['priority']) ?>">
              <?= ucfirst($notification['priority']) ?> Priority
            </div>
            
            <div class="notification-actions">
              <?php if (!$notification['read']): ?>
              <button class="action-btn mark-read-btn" data-id="<?= $notification['id'] ?>">
                Mark as Read
              </button>
              <?php endif; ?>
              <?php if (in_array($notification['type'], ['giveaway_won', 'giveaway_entered', 'giveaway_ended'])): ?>
              <button class="action-btn view-btn" data-id="<?= $notification['related_data']['giveaway_id'] ?? '' ?>">
                View Giveaway
              </button>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Empty State -->
    <div class="empty-state" id="emptyState" style="display: none;">
      <i class="bi bi-bell-slash"></i>
      <h3>No Notifications Found</h3>
      <p>No notifications match your current filters. Try adjusting your filter settings.</p>
    </div>
  </div>
</div>

<script>
// Notifications filtering and management
document.addEventListener('DOMContentLoaded', function() {
  const filterTabs = document.querySelectorAll('.filter-tab');
  const timeFilterBtns = document.querySelectorAll('.time-filter-btn');
  const sortBtn = document.getElementById('sortBtn');
  const sortIcon = document.getElementById('sortIcon');
  const sortText = document.getElementById('sortText');
  const markAllBtn = document.getElementById('markAllBtn');
  const notificationsList = document.getElementById('notificationsList');
  const emptyState = document.getElementById('emptyState');
  const notificationItems = document.querySelectorAll('.notification-item');
  
  let currentFilter = 'all';
  let currentTimeFilter = 'all';
  let currentSort = 'desc';
  
  // Filter by type
  filterTabs.forEach(tab => {
    tab.addEventListener('click', function() {
      filterTabs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      currentFilter = this.dataset.filter;
      applyFilters();
    });
  });
  
  // Filter by time
  timeFilterBtns.forEach(btn => {
    btn.addEventListener('click', function() {
      timeFilterBtns.forEach(b => b.classList.remove('active'));
      this.classList.add('active');
      currentTimeFilter = this.dataset.days;
      applyFilters();
    });
  });
  
  // Sort functionality
  sortBtn.addEventListener('click', function() {
    currentSort = currentSort === 'desc' ? 'asc' : 'desc';
    updateSortButton();
    sortNotifications();
  });
  
  // Mark all as read
  markAllBtn.addEventListener('click', function() {
    const unreadItems = document.querySelectorAll('.notification-item.unread');
    unreadItems.forEach(item => {
      markAsRead(item);
    });
    
    // Update unread badge
    const unreadBadge = document.querySelector('.unread-badge');
    if (unreadBadge) {
      unreadBadge.style.opacity = '0';
      setTimeout(() => {
        unreadBadge.remove();
      }, 300);
    }
    
    showNotification('All notifications marked as read!', 'success');
  });
  
  // Individual mark as read
  document.addEventListener('click', function(e) {
    if (e.target.classList.contains('mark-read-btn')) {
      const notificationItem = e.target.closest('.notification-item');
      markAsRead(notificationItem);
      e.target.remove();
    }
    
    // Handle notification item click
    if (e.target.closest('.notification-item') && !e.target.classList.contains('action-btn')) {
      const notificationItem = e.target.closest('.notification-item');
      if (notificationItem.classList.contains('unread')) {
        markAsRead(notificationItem);
        const markReadBtn = notificationItem.querySelector('.mark-read-btn');
        if (markReadBtn) markReadBtn.remove();
      }
    }
  });
  
  function updateSortButton() {
    if (currentSort === 'desc') {
      sortIcon.className = 'bi bi-sort-down';
      sortText.textContent = 'Newest First';
      sortBtn.classList.remove('asc');
    } else {
      sortIcon.className = 'bi bi-sort-up';
      sortText.textContent = 'Oldest First';
      sortBtn.classList.add('asc');
    }
  }
  
  function applyFilters() {
    const now = new Date();
    let visibleCount = 0;
    
    notificationItems.forEach(item => {
      const itemType = item.dataset.type;
      const itemRead = item.dataset.read === 'true';
      const itemTimestamp = new Date(item.dataset.timestamp);
      
      let showItem = true;
      
      // Type filter
      if (currentFilter === 'unread' && itemRead) {
        showItem = false;
      } else if (currentFilter !== 'all' && currentFilter !== 'unread' && itemType !== currentFilter) {
        showItem = false;
      }
      
      // Time filter
      if (currentTimeFilter !== 'all') {
        const daysDiff = Math.floor((now - itemTimestamp) / (1000 * 60 * 60 * 24));
        const filterDays = parseInt(currentTimeFilter);
        
        if (daysDiff > filterDays) {
          showItem = false;
        }
      }
      
      if (showItem) {
        item.style.display = 'flex';
        visibleCount++;
        
        // Add stagger animation
        setTimeout(() => {
          item.style.opacity = '1';
          item.style.transform = 'translateY(0)';
        }, visibleCount * 50);
      } else {
        item.style.display = 'none';
      }
    });
    
    // Show/hide empty state
    if (visibleCount === 0) {
      emptyState.style.display = 'block';
      notificationsList.style.display = 'none';
    } else {
      emptyState.style.display = 'none';
      notificationsList.style.display = 'flex';
    }
  }
  
  function sortNotifications() {
    const items = Array.from(notificationItems);
    
    items.sort((a, b) => {
      const dateA = new Date(a.dataset.timestamp);
      const dateB = new Date(b.dataset.timestamp);
      
      if (currentSort === 'desc') {
        return dateB - dateA;
      } else {
        return dateA - dateB;
      }
    });
    
    // Reorder in DOM
    items.forEach((item, index) => {
      item.style.opacity = '0';
      item.style.transform = 'translateY(20px)';
      
      setTimeout(() => {
        notificationsList.appendChild(item);
        item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        item.style.opacity = '1';
        item.style.transform = 'translateY(0)';
      }, index * 30);
    });
  }
  
  function markAsRead(notificationItem) {
    notificationItem.classList.remove('unread');
    notificationItem.dataset.read = 'true';
    
    // Add success animation
    notificationItem.style.transform = 'scale(1.02)';
    setTimeout(() => {
      notificationItem.style.transform = 'scale(1)';
    }, 200);
    
    // Update unread count
    updateUnreadCount();
  }
  
  function updateUnreadCount() {
    const unreadItems = document.querySelectorAll('.notification-item.unread');
    const unreadBadge = document.querySelector('.unread-badge');
    
    if (unreadItems.length === 0 && unreadBadge) {
      unreadBadge.style.opacity = '0';
      setTimeout(() => {
        unreadBadge.remove();
      }, 300);
    } else if (unreadBadge) {
      const countElement = unreadBadge.querySelector('span:last-child') || unreadBadge;
      countElement.textContent = `${unreadItems.length} Unread`;
    }
  }
  
  // Initialize time ago display
  function updateTimeAgo() {
    document.querySelectorAll('.time-ago').forEach(element => {
      const timestamp = new Date(element.dataset.timestamp);
      const now = new Date();
      const diffMs = now - timestamp;
      const diffMins = Math.floor(diffMs / (1000 * 60));
      const diffHours = Math.floor(diffMs / (1000 * 60 * 60));
      const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
      
      let timeAgo;
      if (diffMins < 1) {
        timeAgo = 'Just now';
      } else if (diffMins < 60) {
        timeAgo = `${diffMins} min${diffMins > 1 ? 's' : ''} ago`;
      } else if (diffHours < 24) {
        timeAgo = `${diffHours} hour${diffHours > 1 ? 's' : ''} ago`;
      } else if (diffDays < 30) {
        timeAgo = `${diffDays} day${diffDays > 1 ? 's' : ''} ago`;
      } else {
        timeAgo = timestamp.toLocaleDateString();
      }
      
      element.textContent = timeAgo;
    });
  }
  
  // Update time ago every minute
  updateTimeAgo();
  setInterval(updateTimeAgo, 60000);
  
  // Initialize animations
  notificationItems.forEach((item, index) => {
    item.style.opacity = '0';
    item.style.transform = 'translateY(20px)';
    item.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    
    setTimeout(() => {
      item.style.opacity = '1';
      item.style.transform = 'translateY(0)';
    }, index * 100);
  });
});

// Utility function for notifications
function showNotification(message, type = 'info') {
  const notification = document.createElement('div');
  notification.style.cssText = `
    position: fixed;
    top: 20px;
    right: 20px;
    padding: 1rem 1.5rem;
    border-radius: 8px;
    color: white;
    font-weight: 600;
    z-index: 10000;
    max-width: 400px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    animation: slideInRight 0.3s ease;
  `;
  
  const colors = {
    success: '#28a745',
    warning: '#ffc107',
    info: '#17a2b8',
    error: '#dc3545'
  };
  
  notification.style.background = colors[type] || colors.info;
  notification.textContent = message;
  
  document.body.appendChild(notification);
  
  setTimeout(() => {
    notification.remove();
  }, 4000);
}

// Animation styles
const animationCSS = `
  @keyframes slideInRight {
    from { transform: translateX(100%); opacity: 0; }
    to { transform: translateX(0); opacity: 1; }
  }
`;

const style = document.createElement('style');
style.textContent = animationCSS;
document.head.appendChild(style);
</script>

<?php include 'footer.php'; ?>
