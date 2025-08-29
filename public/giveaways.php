<?php
$pageTitle = 'Giveaways';

// Mock data for giveaways (in real implementation, fetch from database)
$giveaways = [
    [
        'id' => 1,
        'title' => 'iPhone 15 Pro Max Giveaway',
        'image' => 'https://i.postimg.cc/7Y1mhfNw/logo-giveaway.png',
        'value' => '$1,199',
        'participants' => 2847,
        'max_participants' => 5000,
        'winners' => 1,
        'end_date' => '2025-09-30',
        'time_left' => '25 days'
    ],
    [
        'id' => 2,
        'title' => 'PlayStation 5 Ultimate Bundle',
        'image' => 'https://www.dxomark.com/wp-content/uploads/medias/post-155689/Apple-iPhone-15-Pro-Max_-blue-titanium_featured-image-packshot-review.jpg',
        'value' => '$799',
        'participants' => 1523,
        'max_participants' => 3000,
        'winners' => 1,
        'end_date' => '2025-08-25',
        'time_left' => '12 days'
    ],
    [
        'id' => 3,
        'title' => 'Premium Gaming Chair',
        'image' => 'https://via.placeholder.com/400x300/D4A642/FFFFFF?text=Gaming+Chair',
        'value' => '$449',
        'participants' => 892,
        'max_participants' => 2000,
        'winners' => 1,
        'end_date' => '2025-09-15',
        'time_left' => '18 days'
    ],
    [
        'id' => 4,
        'title' => 'MacBook Pro M3 Max',
        'image' => 'https://via.placeholder.com/400x300/D4A642/FFFFFF?text=MacBook+Pro',
        'value' => '$3,999',
        'participants' => 4127,
        'max_participants' => 8000,
        'winners' => 1,
        'end_date' => '2025-10-01',
        'time_left' => '32 days'
    ],
    [
        'id' => 5,
        'title' => 'Apple Watch Ultra 2',
        'image' => 'https://via.placeholder.com/400x300/D4A642/FFFFFF?text=Apple+Watch+Ultra',
        'value' => '$799',
        'participants' => 1654,
        'max_participants' => 4000,
        'winners' => 2,
        'end_date' => '2025-09-20',
        'time_left' => '22 days'
    ],
    [
        'id' => 6,
        'title' => 'Samsung Galaxy S24 Ultra',
        'image' => 'https://via.placeholder.com/400x300/D4A642/FFFFFF?text=Galaxy+S24+Ultra',
        'value' => '$1,299',
        'participants' => 2341,
        'max_participants' => 6000,
        'winners' => 1,
        'end_date' => '2025-09-25',
        'time_left' => '27 days'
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

.page-container {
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
  text-align: center;
  position: relative;
  overflow: hidden;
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
  font-size: clamp(2.5rem, 5vw, 4rem);
  color: var(--dark-brown);
  margin-bottom: 1rem;
  font-weight: 700;
  text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.page-subtitle {
  color: var(--gray);
  font-size: 1.3rem;
  font-weight: 500;
  max-width: 600px;
  margin: 0 auto;
}

/* Giveaways Grid */
.giveaways-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
  gap: 2rem;
  margin-bottom: 2rem;
}

.giveaway-card {
  background: white;
  border-radius: 20px;
  overflow: hidden;
  box-shadow: 0 8px 32px var(--shadow-light);
  transition: var(--transition-smooth);
  border: 1px solid rgba(212, 166, 66, 0.1);
  position: relative;
}

.giveaway-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 12px 40px var(--shadow-medium);
  border-color: rgba(212, 166, 66, 0.3);
}

.giveaway-image {
  width: 100%;
  height: 200px;
  object-fit: cover;
  transition: var(--transition-smooth);
}

.giveaway-card:hover .giveaway-image {
  transform: scale(1.05);
}

.giveaway-body {
  padding: 2rem;
}

.giveaway-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.4rem;
  color: var(--dark-brown);
  margin-bottom: 1rem;
  font-weight: 700;
  line-height: 1.3;
}

.giveaway-value {
  color: var(--gold);
  font-size: 1.3rem;
  font-weight: 700;
  margin-bottom: 1.5rem;
  display: block;
}

.giveaway-stats {
  display: flex;
  flex-direction: column;
  gap: 1rem;
  margin-bottom: 1.5rem;
}

.giveaway-stat {
  display: flex;
  align-items: center;
  gap: 0.8rem;
  padding: 0.8rem;
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.08) 0%, rgba(245, 230, 211, 0.2) 100%);
  border-radius: 8px;
  border-left: 3px solid var(--gold);
}

.stat-icon {
  background: var(--gold);
  color: var(--dark-brown);
  width: 35px;
  height: 35px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
  flex-shrink: 0;
}

.stat-content {
  flex: 1;
}

.stat-value {
  font-weight: 700;
  color: var(--dark-brown);
  font-size: 1rem;
  margin-bottom: 0.1rem;
  display: block;
}

.stat-label {
  color: var(--gray);
  font-size: 0.8rem;
  margin: 0;
}

.giveaway-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding-top: 1rem;
  border-top: 1px solid rgba(212, 166, 66, 0.1);
}

.time-left {
  color: var(--gray);
  font-size: 0.9rem;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 0.4rem;
}

.btn-enter {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  border: none;
  padding: 1rem 1.8rem;
  border-radius: 25px;
  font-weight: 700;
  text-decoration: none;
  transition: var(--transition-smooth);
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
  position: relative;
  overflow: hidden;
  font-size: 0.95rem;
}

.btn-enter::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s;
}

.btn-enter:hover::before {
  left: 100%;
}

.btn-enter:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(212, 166, 66, 0.4);
  text-decoration: none;
  color: var(--dark-brown);
}

/* Progress bar for participants */
.participants-progress {
  margin-top: 0.5rem;
}

.progress-bar {
  background: #e9ecef;
  border-radius: 10px;
  height: 6px;
  overflow: hidden;
  margin-top: 0.3rem;
}

.progress-fill {
  background: linear-gradient(90deg, var(--gold) 0%, #E6C35C 100%);
  height: 100%;
  transition: width 0.3s ease;
  border-radius: 10px;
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

/* Responsive Design */
@media (max-width: 992px) {
  .content-wrapper {
    margin-left: 0;
  }
  
  .giveaways-grid {
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  }
}

@media (max-width: 768px) {
  .page-container {
    padding: 1rem;
  }
  
  .page-header {
    padding: 2rem;
  }
  
  .giveaways-grid {
    grid-template-columns: 1fr;
    gap: 1.5rem;
  }
  
  .giveaway-body {
    padding: 1.5rem;
  }
  
  .giveaway-footer {
    flex-direction: column;
    gap: 1rem;
    align-items: stretch;
  }
  
  .btn-enter {
    text-align: center;
  }
}

@media (max-width: 480px) {
  .giveaways-grid {
    grid-template-columns: 1fr;
  }
  
  .giveaway-body {
    padding: 1.2rem;
  }
}
</style>

<div class="content-wrapper">
  <div class="section-divider"></div>
  
  <div class="page-container">
    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">Current Giveaways</h1>
      <p class="page-subtitle">Enter for a chance to win amazing prizes and join thousands of happy winners!</p>
    </div>
    
    <!-- Giveaways Grid -->
    <div class="giveaways-grid">
      <?php foreach ($giveaways as $giveaway): 
        $participationPercentage = ($giveaway['participants'] / $giveaway['max_participants']) * 100;
      ?>
        <div class="giveaway-card">
          <img src="<?= htmlspecialchars($giveaway['image']) ?>" 
               alt="<?= htmlspecialchars($giveaway['title']) ?>" 
               class="giveaway-image">
          
          <div class="giveaway-body">
            <h3 class="giveaway-title"><?= htmlspecialchars($giveaway['title']) ?></h3>
            <span class="giveaway-value"><?= htmlspecialchars($giveaway['value']) ?></span>
            
            <div class="giveaway-stats">
              <div class="giveaway-stat">
                <div class="stat-icon">
                  <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-content">
                  <span class="stat-value"><?= number_format($giveaway['participants']) ?>/<?= number_format($giveaway['max_participants']) ?></span>
                  <p class="stat-label">Participants</p>
                  <div class="participants-progress">
                    <div class="progress-bar">
                      <div class="progress-fill" style="width: <?= $participationPercentage ?>%"></div>
                    </div>
                  </div>
                </div>
              </div>
              
              <div class="giveaway-stat">
                <div class="stat-icon">
                  <i class="bi bi-trophy-fill"></i>
                </div>
                <div class="stat-content">
                  <span class="stat-value"><?= $giveaway['winners'] ?></span>
                  <p class="stat-label"><?= $giveaway['winners'] == 1 ? 'Winner' : 'Winners' ?></p>
                </div>
              </div>
            </div>
            
            <div class="giveaway-footer">
              <div class="time-left">
                <i class="bi bi-clock-fill"></i>
                <?= htmlspecialchars($giveaway['time_left']) ?> left
              </div>
              <a href="participate-in-giveaway.php?id=<?= $giveaway['id'] ?>&title=<?= urlencode($giveaway['title']) ?>" 
                 class="btn-enter">
                <i class="bi bi-gift-fill"></i>
                Enter Now
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
  
  <!-- Section Divider before Footer -->
  <div class="section-divider" style="margin-top: 2rem; margin-bottom: 0;"></div>
</div>

<?php include 'footer.php'; ?>