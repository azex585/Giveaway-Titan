<?php
// Initialize secure environment
require_once '../init.php';

// Set page title
$pageTitle = 'Winners Gallery';

// Mock winners data (in real implementation, fetch from database)
$winners = [
    [
        'id' => 1,
        'winner_name' => 'Sarah Johnson',
        'prize_title' => 'iPhone 15 Pro Max Giveaway',
        'prize_description' => 'iPhone 15 Pro Max 256GB in stunning Titanium Blue with A17 Pro chip and advanced camera system',
        'prize_value' => '$1,199',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2025-01-15',
        'announcement_date' => '2025-01-16',
        'participants_count' => 4520,
        'location' => 'New York, USA',
        'testimonial' => 'I can\'t believe I actually won! This is absolutely amazing, thank you GiveawaysTitan!'
    ],
    [
        'id' => 2,
        'winner_name' => 'Michael Chen',
        'prize_title' => 'Gaming Setup Bundle',
        'prize_description' => 'Complete gaming setup with RTX 4080 Gaming PC, 144Hz monitor, mechanical keyboard and gaming mouse',
        'prize_value' => '$2,499',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2025-01-12',
        'announcement_date' => '2025-01-13',
        'participants_count' => 6780,
        'location' => 'California, USA',
        'testimonial' => 'This gaming setup is incredible! Perfect for my streaming career. Thank you so much!'
    ],
    [
        'id' => 3,
        'winner_name' => 'Emma Martinez',
        'prize_title' => 'MacBook Air M3 Giveaway',
        'prize_description' => 'Latest MacBook Air with M3 chip, 16GB RAM, 512GB SSD in Midnight color',
        'prize_value' => '$1,599',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2025-01-08',
        'announcement_date' => '2025-01-09',
        'participants_count' => 5230,
        'location' => 'London, UK',
        'testimonial' => 'Perfect timing! I needed a new laptop for university. This MacBook is amazing!'
    ],
    [
        'id' => 4,
        'winner_name' => 'David Thompson',
        'prize_title' => '$1,000 Amazon Gift Card',
        'prize_description' => 'Amazon gift card worth $1,000 for unlimited shopping on Amazon.com',
        'prize_value' => '$1,000',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2025-01-05',
        'announcement_date' => '2025-01-06',
        'participants_count' => 3890,
        'location' => 'Toronto, Canada',
        'testimonial' => 'So convenient! I used it for holiday shopping. Best giveaway platform ever!'
    ],
    [
        'id' => 5,
        'winner_name' => 'Lisa Wang',
        'prize_title' => 'PlayStation 5 Bundle',
        'prize_description' => 'PlayStation 5 console with extra controller, FIFA 24, and Spider-Man 2 games',
        'prize_value' => '$699',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2025-01-02',
        'announcement_date' => '2025-01-03',
        'participants_count' => 7120,
        'location' => 'Sydney, Australia',
        'testimonial' => 'My kids are so happy! Best Christmas surprise ever. Thank you GiveawaysTitan!'
    ],
    [
        'id' => 6,
        'winner_name' => 'James Rodriguez',
        'prize_title' => 'Smart Watch Collection',
        'prize_description' => 'Apple Watch Series 9 with premium bands and wireless charging station',
        'prize_value' => '$499',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2024-12-28',
        'announcement_date' => '2024-12-29',
        'participants_count' => 4560,
        'location' => 'Madrid, Spain',
        'testimonial' => 'Love the health tracking features! Exactly what I needed for my fitness journey.'
    ],
    [
        'id' => 7,
        'winner_name' => 'Sophie Laurent',
        'prize_title' => 'AirPods Pro 2nd Gen Bundle',
        'prize_description' => 'AirPods Pro 2nd Generation with wireless charging case and premium accessories',
        'prize_value' => '$299',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2024-12-25',
        'announcement_date' => '2024-12-26',
        'participants_count' => 5670,
        'location' => 'Paris, France',
        'testimonial' => 'Amazing sound quality! Perfect for my daily commute and workouts.'
    ],
    [
        'id' => 8,
        'winner_name' => 'Alex Kumar',
        'prize_title' => 'Nintendo Switch OLED Bundle',
        'prize_description' => 'Nintendo Switch OLED with Zelda: Tears of the Kingdom and Mario Kart 8 Deluxe',
        'prize_value' => '$399',
        'prize_image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
        'win_date' => '2024-12-22',
        'announcement_date' => '2024-12-23',
        'participants_count' => 3420,
        'location' => 'Mumbai, India',
        'testimonial' => 'Gaming on the go has never been better! Thank you for this amazing prize!'
    ]
];

// Sort by date (newest first) by default
usort($winners, function($a, $b) {
    return strtotime($b['win_date']) - strtotime($a['win_date']);
});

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

.winners-container {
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

/* Search and Filter Section */
.search-filter-section {
  background: white;
  border-radius: 20px;
  padding: 2.5rem;
  margin-bottom: 3rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-top: 5px solid var(--gold);
}

.search-filter-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.8rem;
  color: var(--dark-brown);
  text-align: center;
  margin-bottom: 2rem;
  font-weight: 700;
}

.search-controls {
  display: grid;
  grid-template-columns: 1fr auto;
  gap: 2rem;
  margin-bottom: 2rem;
}

.search-input-group {
  position: relative;
}

.search-input {
  width: 100%;
  padding: 1rem 1rem 1rem 3rem;
  border: 2px solid #e9ecef;
  border-radius: 30px;
  font-size: 1rem;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
  background: var(--off-white);
}

.search-input:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.1);
  background: white;
}

.search-icon {
  position: absolute;
  left: 1rem;
  top: 50%;
  transform: translateY(-50%);
  color: var(--gray);
  font-size: 1.2rem;
  pointer-events: none;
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
  padding: 1rem 1.5rem;
  border-radius: 30px;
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

.sort-btn.desc {
  background: linear-gradient(135deg, var(--gray) 0%, #6A6A6A 100%);
  color: white;
}

.date-filters {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
}

.date-input-group {
  position: relative;
}

.date-input-group label {
  display: block;
  color: var(--gray);
  font-size: 0.9rem;
  font-weight: 600;
  margin-bottom: 0.5rem;
}

.date-input {
  width: 100%;
  padding: 0.8rem 1rem;
  border: 2px solid #e9ecef;
  border-radius: 12px;
  font-size: 0.9rem;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
}

.date-input:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.1);
}

.clear-filters-btn {
  background: var(--beige);
  color: var(--gray);
  border: 2px solid #e9ecef;
  padding: 0.8rem 1.5rem;
  border-radius: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
  display: flex;
  align-items: center;
  gap: 0.5rem;
}

.clear-filters-btn:hover {
  background: white;
  border-color: var(--gold);
  color: var(--dark-brown);
}

/* Winners Grid */
.winners-grid {
  display: grid;
  gap: 2rem;
}

.winner-card {
  background: white;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-left: 5px solid var(--gold);
  transition: var(--transition-smooth);
  display: flex;
  gap: 2rem;
  align-items: center;
  position: relative;
  overflow: hidden;
}

.winner-card::before {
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

.winner-card:hover::before {
  opacity: 1;
}

.winner-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 12px 40px var(--shadow-medium);
}

.winner-badge {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: linear-gradient(135deg, var(--success) 0%, #34ce57 100%);
  color: white;
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 0.3rem;
  z-index: 2;
}

.prize-thumbnail {
  flex: 0 0 150px;
  height: 150px;
  border-radius: 15px;
  overflow: hidden;
  box-shadow: 0 8px 24px var(--shadow-light);
}

.prize-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: var(--transition-smooth);
}

.prize-thumbnail:hover img {
  transform: scale(1.05);
}

.winner-info {
  flex: 1;
  position: relative;
}

.winner-name {
  font-size: 1.5rem;
  font-weight: 700;
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-family: 'Playfair Display', serif;
}

.prize-title {
  color: var(--gold);
  font-size: 1.3rem;
  font-weight: 700;
  margin-bottom: 0.5rem;
}

.prize-description {
  color: var(--gray);
  margin-bottom: 1rem;
  line-height: 1.6;
}

.winner-details {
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

.testimonial {
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(245, 230, 211, 0.3) 100%);
  padding: 1rem;
  border-radius: 12px;
  font-style: italic;
  color: var(--gray);
  border-left: 4px solid var(--gold);
  margin-top: 1rem;
  position: relative;
}

.testimonial::before {
  content: '"';
  font-size: 2rem;
  color: var(--gold);
  position: absolute;
  top: -5px;
  left: 10px;
  font-family: serif;
}

.winner-stats {
  flex: 0 0 auto;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 1rem;
  text-align: center;
}

.prize-value {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  padding: 1rem 1.5rem;
  border-radius: 30px;
  font-size: 1.5rem;
  font-weight: 700;
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.participants-count {
  background: var(--beige);
  color: var(--gray);
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-size: 0.8rem;
  font-weight: 600;
}

/* No Results State */
.no-results {
  text-align: center;
  padding: 4rem 2rem;
  background: white;
  border-radius: 20px;
  box-shadow: 0 8px 32px var(--shadow-light);
}

.no-results i {
  font-size: 4rem;
  color: var(--gold);
  margin-bottom: 2rem;
  opacity: 0.5;
}

.no-results h3 {
  color: var(--dark-brown);
  margin-bottom: 1rem;
  font-size: 1.5rem;
  font-family: 'Playfair Display', serif;
}

.no-results p {
  color: var(--gray);
}

/* Loading State */
.loading-state {
  text-align: center;
  padding: 2rem;
  color: var(--gray);
}

.loading-spinner {
  display: inline-block;
  width: 40px;
  height: 40px;
  border: 4px solid var(--beige);
  border-radius: 50%;
  border-top-color: var(--gold);
  animation: spin 1s ease-in-out infinite;
  margin-bottom: 1rem;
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

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Responsive Design */
@media (max-width: 992px) {
  .content-wrapper {
    margin-left: 0;
  }
  
  .winner-card {
    flex-direction: column;
    text-align: center;
  }
  
  .prize-thumbnail {
    flex: none;
    align-self: center;
  }
  
  .winner-details {
    grid-template-columns: 1fr;
  }
  
  .search-controls {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .sort-controls {
    justify-content: center;
  }
}

@media (max-width: 768px) {
  .winners-container {
    padding: 1rem;
  }
  
  .page-header {
    padding: 2rem;
  }
  
  .search-filter-section {
    padding: 2rem;
  }
  
  .date-filters {
    grid-template-columns: 1fr;
  }
  
  .winner-card {
    padding: 1.5rem;
  }
  
  .prize-thumbnail {
    width: 120px;
    height: 120px;
  }
}

@media (max-width: 480px) {
  .winner-card {
    padding: 1rem;
  }
  
  .prize-thumbnail {
    width: 100px;
    height: 100px;
  }
  
  .winner-name {
    font-size: 1.2rem;
  }
  
  .prize-title {
    font-size: 1.1rem;
  }
  
  .search-input {
    padding: 0.8rem 0.8rem 0.8rem 2.5rem;
  }
  
  .sort-btn {
    padding: 0.8rem 1.2rem;
    font-size: 0.9rem;
  }
}
</style>

<div class="content-wrapper">
  <div class="section-divider"></div>
  
  <div class="winners-container">
    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">Winners Gallery</h1>
      <p class="page-subtitle">Celebrate our amazing winners and their incredible prizes!</p>
    </div>

    <!-- Search and Filter Section -->
    <div class="search-filter-section">
      <h2 class="search-filter-title">Find Winners</h2>
      
      <div class="search-controls">
        <div class="search-input-group">
          <i class="bi bi-search search-icon"></i>
          <input type="text" 
                 class="search-input" 
                 id="searchInput"
                 placeholder="Search by prize name, description, or winner name...">
        </div>
        
        <div class="sort-controls">
          <button class="sort-btn" id="sortBtn" data-order="desc">
            <i class="bi bi-sort-down" id="sortIcon"></i>
            <span id="sortText">Newest First</span>
          </button>
        </div>
      </div>
      
      <div class="date-filters">
        <div class="date-input-group">
          <label for="dateFrom">From Date</label>
          <input type="date" class="date-input" id="dateFrom">
        </div>
        <div class="date-input-group">
          <label for="dateTo">To Date</label>
          <input type="date" class="date-input" id="dateTo">
        </div>
        <div class="date-input-group">
          <label>&nbsp;</label>
          <button class="clear-filters-btn" id="clearFilters">
            <i class="bi bi-x-circle"></i>
            Clear Filters
          </button>
        </div>
      </div>
    </div>

    <!-- Winners Grid -->
    <div class="winners-grid" id="winnersGrid">
      <?php foreach ($winners as $winner): ?>
      <div class="winner-card" 
           data-date="<?= htmlspecialchars($winner['win_date']) ?>"
           data-search="<?= htmlspecialchars(strtolower($winner['prize_title'] . ' ' . $winner['prize_description'] . ' ' . $winner['winner_name'])) ?>">
        
        <div class="winner-badge">
          <i class="bi bi-trophy-fill"></i>
          WINNER
        </div>
        
        <div class="prize-thumbnail">
          <img src="<?= htmlspecialchars($winner['prize_image']) ?>" 
               alt="<?= htmlspecialchars($winner['prize_title']) ?>">
        </div>
        
        <div class="winner-info">
          <h3 class="winner-name"><?= htmlspecialchars($winner['winner_name']) ?></h3>
          <div class="prize-title"><?= htmlspecialchars($winner['prize_title']) ?></div>
          <p class="prize-description"><?= htmlspecialchars($winner['prize_description']) ?></p>
          
          <div class="winner-details">
            <div class="detail-item">
              <i class="bi bi-calendar-check"></i>
              <span>Won: <?= date('M j, Y', strtotime($winner['win_date'])) ?></span>
            </div>
            <div class="detail-item">
              <i class="bi bi-megaphone"></i>
              <span>Announced: <?= date('M j, Y', strtotime($winner['announcement_date'])) ?></span>
            </div>
            <div class="detail-item">
              <i class="bi bi-geo-alt"></i>
              <span><?= htmlspecialchars($winner['location']) ?></span>
            </div>
            <div class="detail-item">
              <i class="bi bi-people"></i>
              <span><?= number_format($winner['participants_count']) ?> participants</span>
            </div>
          </div>
          
          <?php if (!empty($winner['testimonial'])): ?>
          <div class="testimonial">
            <?= htmlspecialchars($winner['testimonial']) ?>
          </div>
          <?php endif; ?>
        </div>
        
        <div class="winner-stats">
          <div class="prize-value"><?= htmlspecialchars($winner['prize_value']) ?></div>
          <div class="participants-count"><?= number_format($winner['participants_count']) ?> entries</div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- No Results State -->
    <div class="no-results" id="noResults" style="display: none;">
      <i class="bi bi-search"></i>
      <h3>No Winners Found</h3>
      <p>Try adjusting your search terms or date filters to find more results.</p>
    </div>

    <!-- Loading State -->
    <div class="loading-state" id="loadingState" style="display: none;">
      <div class="loading-spinner"></div>
      <p>Searching winners...</p>
    </div>
  </div>
</div>

<script>
// Winners filtering and sorting functionality
document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('searchInput');
  const sortBtn = document.getElementById('sortBtn');
  const sortIcon = document.getElementById('sortIcon');
  const sortText = document.getElementById('sortText');
  const dateFrom = document.getElementById('dateFrom');
  const dateTo = document.getElementById('dateTo');
  const clearFiltersBtn = document.getElementById('clearFilters');
  const winnersGrid = document.getElementById('winnersGrid');
  const noResults = document.getElementById('noResults');
  const loadingState = document.getElementById('loadingState');
  
  let currentSortOrder = 'desc'; // newest first by default
  let allWinnerCards = Array.from(document.querySelectorAll('.winner-card'));
  
  // Search functionality
  searchInput.addEventListener('input', function() {
    filterWinners();
  });
  
  // Date filtering
  dateFrom.addEventListener('change', filterWinners);
  dateTo.addEventListener('change', filterWinners);
  
  // Sort functionality
  sortBtn.addEventListener('click', function() {
    currentSortOrder = currentSortOrder === 'desc' ? 'asc' : 'desc';
    updateSortButton();
    sortWinners();
  });
  
  // Clear filters
  clearFiltersBtn.addEventListener('click', function() {
    searchInput.value = '';
    dateFrom.value = '';
    dateTo.value = '';
    currentSortOrder = 'desc';
    updateSortButton();
    filterWinners();
  });
  
  function updateSortButton() {
    if (currentSortOrder === 'desc') {
      sortIcon.className = 'bi bi-sort-down';
      sortText.textContent = 'Newest First';
      sortBtn.classList.remove('desc');
    } else {
      sortIcon.className = 'bi bi-sort-up';
      sortText.textContent = 'Oldest First';
      sortBtn.classList.add('desc');
    }
  }
  
  function filterWinners() {
    showLoading();
    
    setTimeout(() => {
      const searchTerm = searchInput.value.toLowerCase().trim();
      const fromDate = dateFrom.value;
      const toDate = dateTo.value;
      
      let visibleCards = allWinnerCards.filter(card => {
        const cardData = card.dataset.search;
        const cardDate = card.dataset.date;
        
        // Search filter
        const matchesSearch = !searchTerm || cardData.includes(searchTerm);
        
        // Date filters
        let matchesDateRange = true;
        if (fromDate && cardDate < fromDate) matchesDateRange = false;
        if (toDate && cardDate > toDate) matchesDateRange = false;
        
        return matchesSearch && matchesDateRange;
      });
      
      // Hide all cards first
      allWinnerCards.forEach(card => {
        card.style.display = 'none';
      });
      
      // Show filtered cards
      if (visibleCards.length > 0) {
        // Sort the visible cards
        visibleCards.sort((a, b) => {
          const dateA = new Date(a.dataset.date);
          const dateB = new Date(b.dataset.date);
          
          if (currentSortOrder === 'desc') {
            return dateB - dateA;
          } else {
            return dateA - dateB;
          }
        });
        
        // Display cards with staggered animation
        visibleCards.forEach((card, index) => {
          card.style.display = 'flex';
          card.style.opacity = '0';
          card.style.transform = 'translateY(20px)';
          
          setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
          }, index * 100);
        });
        
        noResults.style.display = 'none';
      } else {
        noResults.style.display = 'block';
      }
      
      hideLoading();
    }, 500);
  }
  
  function sortWinners() {
    showLoading();
    
    setTimeout(() => {
      const visibleCards = allWinnerCards.filter(card => 
        card.style.display !== 'none'
      );
      
      visibleCards.sort((a, b) => {
        const dateA = new Date(a.dataset.date);
        const dateB = new Date(b.dataset.date);
        
        if (currentSortOrder === 'desc') {
          return dateB - dateA;
        } else {
          return dateA - dateB;
        }
      });
      
      // Reorder in DOM with animation
      visibleCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
          winnersGrid.appendChild(card);
          card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
          card.style.opacity = '1';
          card.style.transform = 'translateY(0)';
        }, index * 50);
      });
      
      hideLoading();
    }, 300);
  }
  
  function showLoading() {
    loadingState.style.display = 'block';
    winnersGrid.style.opacity = '0.5';
  }
  
  function hideLoading() {
    loadingState.style.display = 'none';
    winnersGrid.style.opacity = '1';
  }
  
  // Initialize animations
  allWinnerCards.forEach((card, index) => {
    card.style.opacity = '0';
    card.style.transform = 'translateY(20px)';
    card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    
    setTimeout(() => {
      card.style.opacity = '1';
      card.style.transform = 'translateY(0)';
    }, index * 100);
  });
  
  // Card hover effects
  allWinnerCards.forEach(card => {
    card.addEventListener('mouseenter', function() {
      this.style.transform = 'translateY(-5px) scale(1.01)';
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
document.querySelectorAll('.winner-card').forEach(card => {
  observer.observe(card);
});
</script>

<?php include 'footer.php'; ?>
