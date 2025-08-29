<?php
$pageTitle = 'My Participations';

// Mock user participation data (in real implementation, fetch from database based on logged-in user)
$userStats = [
    'total_participations' => 15,
    'completed_giveaways' => 8,
    'pending_giveaways' => 7,
    'won_giveaways' => 2,
    'total_prizes_won' => '$1,649'
];

// Mock participation history data
$participationHistory = [
    [
        'id' => 1,
        'giveaway_title' => 'iPhone 15 Pro Max Giveaway',
        'prize_value' => '$1,199',
        'entry_date' => '2024-12-15',
        'end_date' => '2024-12-31',
        'status' => 'won',
        'winner_announced' => '2025-01-02',
        'participants' => 4520,
        'winners_count' => 1,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ],
    [
        'id' => 2,
        'giveaway_title' => '$500 Amazon Gift Card',
        'prize_value' => '$500',
        'entry_date' => '2024-12-10',
        'end_date' => '2024-12-25',
        'status' => 'completed',
        'winner_announced' => '2024-12-26',
        'participants' => 3210,
        'winners_count' => 2,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ],
    [
        'id' => 3,
        'giveaway_title' => 'PlayStation 5 Bundle',
        'prize_value' => '$699',
        'entry_date' => '2024-12-05',
        'end_date' => '2025-01-15',
        'status' => 'pending',
        'winner_announced' => null,
        'participants' => 2847,
        'winners_count' => 1,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ],
    [
        'id' => 4,
        'giveaway_title' => 'MacBook Air M3 Giveaway',
        'prize_value' => '$1,299',
        'entry_date' => '2024-11-28',
        'end_date' => '2025-01-30',
        'status' => 'pending',
        'winner_announced' => null,
        'participants' => 5670,
        'winners_count' => 1,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ],
    [
        'id' => 5,
        'giveaway_title' => 'Nintendo Switch OLED',
        'prize_value' => '$349',
        'entry_date' => '2024-11-20',
        'end_date' => '2024-12-20',
        'status' => 'completed',
        'winner_announced' => '2024-12-21',
        'participants' => 1890,
        'winners_count' => 3,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ],
    [
        'id' => 6,
        'giveaway_title' => 'AirPods Pro 2nd Gen',
        'prize_value' => '$249',
        'entry_date' => '2024-11-15',
        'end_date' => '2025-02-15',
        'status' => 'pending',
        'winner_announced' => null,
        'participants' => 3450,
        'winners_count' => 5,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ],
    [
        'id' => 7,
        'giveaway_title' => 'Gaming Setup Bundle',
        'prize_value' => '$899',
        'entry_date' => '2024-11-10',
        'end_date' => '2024-12-10',
        'status' => 'completed',
        'winner_announced' => '2024-12-11',
        'participants' => 2340,
        'winners_count' => 1,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ],
    [
        'id' => 8,
        'giveaway_title' => 'Smart Watch Collection',
        'prize_value' => '$450',
        'entry_date' => '2024-11-05',
        'end_date' => '2025-01-05',
        'status' => 'won',
        'winner_announced' => '2025-01-06',
        'participants' => 4120,
        'winners_count' => 2,
        'giveaway_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg'
    ]
];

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

.participations-container {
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
}

.page-subtitle {
  color: var(--gray);
  font-size: 1.2rem;
  font-weight: 500;
}

/* Statistics Overview */
.stats-overview {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 2rem;
  margin-bottom: 3rem;
}

.stat-card {
  background: white;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-left: 5px solid var(--gold);
  transition: var(--transition-smooth);
  position: relative;
  overflow: hidden;
}

.stat-card::before {
  content: '';
  position: absolute;
  top: 0;
  right: 0;
  width: 80px;
  height: 80px;
  background: linear-gradient(45deg, rgba(212, 166, 66, 0.1) 0%, transparent 50%);
  border-radius: 0 20px 0 100%;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px var(--shadow-medium);
}

.stat-card.won {
  border-left-color: var(--success);
}

.stat-card.won::before {
  background: linear-gradient(45deg, rgba(40, 167, 69, 0.1) 0%, transparent 50%);
}

.stat-card.pending {
  border-left-color: var(--warning);
}

.stat-card.pending::before {
  background: linear-gradient(45deg, rgba(255, 193, 7, 0.1) 0%, transparent 50%);
}

.stat-icon {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.8rem;
  margin-bottom: 1.5rem;
  color: white;
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.stat-card.won .stat-icon {
  background: linear-gradient(135deg, var(--success) 0%, #34ce57 100%);
  box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
}

.stat-card.pending .stat-icon {
  background: linear-gradient(135deg, var(--warning) 0%, #ffda6a 100%);
  box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);
}

.stat-value {
  font-size: 2.5rem;
  font-weight: 700;
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  display: block;
}

.stat-label {
  color: var(--gray);
  font-size: 1rem;
  font-weight: 500;
}

.stat-sublabel {
  color: var(--gray);
  font-size: 0.9rem;
  margin-top: 0.5rem;
  font-style: italic;
}

/* Participation History */
.history-section {
  background: white;
  border-radius: 20px;
  padding: 3rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-top: 5px solid var(--gold);
}

.history-title {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  color: var(--dark-brown);
  text-align: center;
  margin-bottom: 1rem;
  font-weight: 700;
}

.history-subtitle {
  text-align: center;
  color: var(--gray);
  font-size: 1.1rem;
  margin-bottom: 3rem;
}

/* Filter Tabs */
.filter-tabs {
  display: flex;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 3rem;
  flex-wrap: wrap;
}

.filter-tab {
  background: var(--beige);
  color: var(--gray);
  border: none;
  padding: 1rem 2rem;
  border-radius: 30px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
}

.filter-tab:hover,
.filter-tab.active {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

/* Participation Cards */
.participations-grid {
  display: grid;
  gap: 2rem;
}

.participation-card {
  background: white;
  border-radius: 15px;
  padding: 2rem;
  box-shadow: 0 4px 20px var(--shadow-light);
  border-left: 5px solid var(--gold);
  transition: var(--transition-smooth);
  display: flex;
  gap: 2rem;
  align-items: center;
  position: relative;
  overflow: hidden;
}

.participation-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, transparent 0%, rgba(212, 166, 66, 0.05) 100%);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.participation-card:hover::before {
  opacity: 1;
}

.participation-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 32px var(--shadow-medium);
}

.participation-card.won {
  border-left-color: var(--success);
}

.participation-card.pending {
  border-left-color: var(--warning);
}

.participation-card.completed {
  border-left-color: var(--info);
}

.giveaway-thumbnail {
  flex: 0 0 120px;
  height: 120px;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 4px 15px var(--shadow-light);
}

.giveaway-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: var(--transition-smooth);
}

.giveaway-thumbnail:hover img {
  transform: scale(1.05);
}

.participation-info {
  flex: 1;
  position: relative;
}

.giveaway-title {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-family: 'Playfair Display', serif;
}

.prize-value {
  color: var(--gold);
  font-size: 1.3rem;
  font-weight: 700;
  margin-bottom: 1rem;
}

.participation-details {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin-bottom: 1rem;
}

.detail-item {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  color: var(--gray);
  font-size: 0.9rem;
}

.detail-item i {
  color: var(--gold);
  width: 16px;
}

.participation-status {
  flex: 0 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
}

.status-badge {
  padding: 0.8rem 1.5rem;
  border-radius: 30px;
  font-weight: 700;
  font-size: 0.9rem;
  text-align: center;
  min-width: 120px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.5rem;
}

.status-badge.won {
  background: linear-gradient(135deg, var(--success) 0%, #34ce57 100%);
  color: white;
  animation: successPulse 2s infinite;
}

.status-badge.pending {
  background: linear-gradient(135deg, var(--warning) 0%, #ffda6a 100%);
  color: var(--dark-brown);
}

.status-badge.completed {
  background: linear-gradient(135deg, var(--info) 0%, #20c4e0 100%);
  color: white;
}

.winners-info {
  background: var(--beige);
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.8rem;
  color: var(--gray);
  text-align: center;
}

/* Empty State */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  color: var(--gray);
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

@keyframes successPulse {
  0%, 100% { transform: scale(1); }
  50% { transform: scale(1.05); }
}

/* Responsive Design */
@media (max-width: 992px) {
  .content-wrapper {
    margin-left: 0;
  }
  
  .participation-card {
    flex-direction: column;
    text-align: center;
  }
  
  .giveaway-thumbnail {
    flex: none;
    align-self: center;
  }
  
  .participation-details {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .participations-container {
    padding: 1rem;
  }
  
  .page-header {
    padding: 2rem;
  }
  
  .history-section {
    padding: 2rem;
  }
  
  .stats-overview {
    grid-template-columns: 1fr;
  }
  
  .filter-tabs {
    flex-direction: column;
    align-items: center;
  }
  
  .filter-tab {
    width: 100%;
    max-width: 300px;
  }
}

@media (max-width: 480px) {
  .participation-card {
    padding: 1.5rem;
  }
  
  .giveaway-thumbnail {
    width: 100px;
    height: 100px;
  }
  
  .giveaway-title {
    font-size: 1.2rem;
  }
}
</style>

<div class="content-wrapper">
  <div class="section-divider"></div>
  
  <div class="participations-container">
    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">My Participations</h1>
      <p class="page-subtitle">Track your giveaway entries, wins, and participation history</p>
    </div>

    <!-- Statistics Overview -->
    <div class="stats-overview">
      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-trophy-fill"></i>
        </div>
        <span class="stat-value"><?= number_format($userStats['total_participations']) ?></span>
        <span class="stat-label">Total Participations</span>
        <div class="stat-sublabel">Giveaways entered</div>
      </div>

      <div class="stat-card won">
        <div class="stat-icon">
          <i class="bi bi-gift-fill"></i>
        </div>
        <span class="stat-value"><?= number_format($userStats['won_giveaways']) ?></span>
        <span class="stat-label">Giveaways Won</span>
        <div class="stat-sublabel"><?= htmlspecialchars($userStats['total_prizes_won']) ?> in prizes</div>
      </div>

      <div class="stat-card">
        <div class="stat-icon">
          <i class="bi bi-check-circle-fill"></i>
        </div>
        <span class="stat-value"><?= number_format($userStats['completed_giveaways']) ?></span>
        <span class="stat-label">Completed Giveaways</span>
        <div class="stat-sublabel">Winners announced</div>
      </div>

      <div class="stat-card pending">
        <div class="stat-icon">
          <i class="bi bi-clock-fill"></i>
        </div>
        <span class="stat-value"><?= number_format($userStats['pending_giveaways']) ?></span>
        <span class="stat-label">Pending Results</span>
        <div class="stat-sublabel">Awaiting winners</div>
      </div>
    </div>

    <!-- Participation History -->
    <div class="history-section">
      <h2 class="history-title">Participation History</h2>
      <p class="history-subtitle">View all your giveaway entries and their current status</p>

      <!-- Filter Tabs -->
      <div class="filter-tabs">
        <button class="filter-tab active" data-filter="all">All Entries</button>
        <button class="filter-tab" data-filter="won">Won</button>
        <button class="filter-tab" data-filter="pending">Pending</button>
        <button class="filter-tab" data-filter="completed">Completed</button>
      </div>

      <!-- Participations Grid -->
      <div class="participations-grid" id="participations-grid">
        <?php foreach ($participationHistory as $participation): ?>
        <div class="participation-card <?= htmlspecialchars($participation['status']) ?>" data-status="<?= htmlspecialchars($participation['status']) ?>">
          <div class="giveaway-thumbnail">
            <img src="<?= htmlspecialchars($participation['giveaway_image']) ?>" 
                 alt="<?= htmlspecialchars($participation['giveaway_title']) ?>">
          </div>
          
          <div class="participation-info">
            <h3 class="giveaway-title"><?= htmlspecialchars($participation['giveaway_title']) ?></h3>
            <div class="prize-value"><?= htmlspecialchars($participation['prize_value']) ?></div>
            
            <div class="participation-details">
              <div class="detail-item">
                <i class="bi bi-calendar-event"></i>
                <span>Entered: <?= date('M j, Y', strtotime($participation['entry_date'])) ?></span>
              </div>
              <div class="detail-item">
                <i class="bi bi-calendar-x"></i>
                <span>Ends: <?= date('M j, Y', strtotime($participation['end_date'])) ?></span>
              </div>
              <div class="detail-item">
                <i class="bi bi-people-fill"></i>
                <span><?= number_format($participation['participants']) ?> participants</span>
              </div>
              <?php if ($participation['winner_announced']): ?>
              <div class="detail-item">
                <i class="bi bi-megaphone-fill"></i>
                <span>Winner announced: <?= date('M j, Y', strtotime($participation['winner_announced'])) ?></span>
              </div>
              <?php endif; ?>
            </div>
          </div>
          
          <div class="participation-status">
            <?php if ($participation['status'] === 'won'): ?>
            <div class="status-badge won">
              <i class="bi bi-trophy-fill"></i>
              WON!
            </div>
            <?php elseif ($participation['status'] === 'pending'): ?>
            <div class="status-badge pending">
              <i class="bi bi-hourglass-split"></i>
              Pending
            </div>
            <?php else: ?>
            <div class="status-badge completed">
              <i class="bi bi-check-circle-fill"></i>
              Completed
            </div>
            <?php endif; ?>
            
            <div class="winners-info">
              <?= number_format($participation['winners_count']) ?> winner<?= $participation['winners_count'] > 1 ? 's' : '' ?>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Empty State (hidden by default) -->
      <div class="empty-state" id="empty-state" style="display: none;">
        <i class="bi bi-inbox"></i>
        <h3>No entries found</h3>
        <p>No participations match the selected filter.</p>
      </div>
    </div>
  </div>
</div>

<script>
// Filter functionality
document.addEventListener('DOMContentLoaded', function() {
  const filterTabs = document.querySelectorAll('.filter-tab');
  const participationCards = document.querySelectorAll('.participation-card');
  const emptyState = document.getElementById('empty-state');
  
  filterTabs.forEach(tab => {
    tab.addEventListener('click', function() {
      const filter = this.dataset.filter;
      
      // Update active tab
      filterTabs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');
      
      // Filter cards
      let visibleCount = 0;
      participationCards.forEach(card => {
        const cardStatus = card.dataset.status;
        
        if (filter === 'all' || cardStatus === filter) {
          card.style.display = 'flex';
          visibleCount++;
          
          // Add stagger animation
          setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, visibleCount * 100);
        } else {
          card.style.display = 'none';
        }
      });
      
      // Show/hide empty state
      if (visibleCount === 0) {
        emptyState.style.display = 'block';
      } else {
        emptyState.style.display = 'none';
      }
    });
  });
  
  // Initialize card animations
  participationCards.forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
    
    setTimeout(() => {
      card.style.opacity = '1';
      card.style.transform = 'translateY(0)';
    }, index * 100);
  });
  
  // Stat card hover effects
  const statCards = document.querySelectorAll('.stat-card');
  statCards.forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px) scale(1.02)';
    });
    
    card.addEventListener('mouseleave', function() {
      this.style.transform = 'translateY(0) scale(1)';
    });
  });
});

// Smooth animations on scroll
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};

const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
    }
  });
}, observerOptions);

// Initialize scroll animations
document.querySelectorAll('.stat-card, .participation-card').forEach(element => {
  element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
  observer.observe(element);
});
</script>

<?php include 'footer.php'; ?>
