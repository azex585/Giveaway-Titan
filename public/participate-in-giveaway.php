<?php
$pageTitle = isset($_GET['title']) ? htmlspecialchars($_GET['title']) : 'Participate in Giveaway';

// Mock data for the giveaway (in real implementation, fetch from database based on ID)
$giveaway = [
    'id' => isset($_GET['id']) ? intval($_GET['id']) : 1,
    'title' => isset($_GET['title']) ? htmlspecialchars($_GET['title']) : 'iPhone 15 Pro Max Giveaway',
    'description' => 'Win the latest iPhone 15 Pro Max 256GB in stunning Titanium Blue! This premium device features the powerful A17 Pro chip, advanced camera system with 5x optical zoom, and titanium construction for ultimate durability.',
    'image' => 'https://www.tradetoolgiveaways.co.uk/wp-content/uploads/2024/05/PS5-Bundle.jpg',
    'value' => '$1,199',
    'end_date' => '2025-12-31',
    'participants' => 2847,
    'max_participants' => 5000,
    'time_left' => '25 days',
    'features' => [
        'iPhone 15 Pro Max 256GB',
        'Titanium Blue Color',
        'A17 Pro Chip',
        '5x Optical Zoom Camera',
        'Action Button',
        'USB-C Connectivity'
    ],
    'rules' => [
        'One entry per person',
        'Valid worldwide shipping',
        'Winner will be contacted within 48 hours',
        'Prize must be claimed within 7 days'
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

.participation-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
  opacity: 0;
  animation: fadeInUp 0.8s ease-out 0.4s forwards;
}

/* Giveaway Header Section */
.giveaway-header {
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(139, 90, 43, 0.05) 100%);
  border-radius: 20px;
  padding: 3rem;
  margin-bottom: 3rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border: 1px solid rgba(212, 166, 66, 0.2);
  position: relative;
  overflow: hidden;
}

.giveaway-header::before {
  content: '';
  position: absolute;
  top: -50%;
  right: -20%;
  width: 200px;
  height: 200px;
  background: radial-gradient(circle, rgba(212, 166, 66, 0.1) 0%, transparent 70%);
  border-radius: 50%;
}

.giveaway-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(2rem, 4vw, 3.5rem);
  color: var(--dark-brown);
  text-align: center;
  margin-bottom: 1rem;
  font-weight: 700;
  text-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.giveaway-subtitle {
  text-align: center;
  color: var(--gray);
  font-size: 1.2rem;
  margin-bottom: 2rem;
  font-weight: 500;
}

.giveaway-stats {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-top: 2rem;
}

.stat-item {
  text-align: center;
  padding: 1rem;
  background: white;
  border-radius: 12px;
  box-shadow: 0 4px 12px var(--shadow-light);
  border-left: 4px solid var(--gold);
  transition: var(--transition-smooth);
}

.stat-item:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 24px var(--shadow-medium);
}

.stat-value {
  font-size: 1.8rem;
  font-weight: 700;
  color: var(--gold);
  display: block;
}

.stat-label {
  color: var(--gray);
  font-size: 0.9rem;
  margin-top: 0.5rem;
}

/* Giveaway Details Section */
.giveaway-details {
  display: flex;
  align-items: center;
  gap: 3rem;
  margin-bottom: 3rem;
  background: white;
  border-radius: 20px;
  padding: 2.5rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-left: 5px solid var(--gold);
}

.giveaway-image-section {
  flex: 0 0 300px;
  position: relative;
}

.giveaway-image {
  width: 100%;
  height: 300px;
  object-fit: cover;
  border-radius: 15px;
  box-shadow: 0 8px 24px var(--shadow-medium);
  transition: var(--transition-smooth);
}

.giveaway-image:hover {
  transform: scale(1.02);
  box-shadow: 0 12px 30px var(--shadow-medium);
}

.giveaway-info {
  flex: 1;
  padding-left: 1rem;
}

.giveaway-prize-title {
  font-family: 'Playfair Display', serif;
  font-size: 2.2rem;
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-weight: 700;
}

.giveaway-prize-value {
  color: var(--gold);
  font-size: 1.5rem;
  font-weight: 700;
  margin-bottom: 2rem;
}

.giveaway-stats-simple {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.simple-stat {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(245, 230, 211, 0.3) 100%);
  border-radius: 10px;
  border-left: 4px solid var(--gold);
}

.simple-stat-icon {
  background: var(--gold);
  color: var(--dark-brown);
  width: 50px;
  height: 50px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  flex-shrink: 0;
}

.simple-stat-content h4 {
  color: var(--dark-brown);
  margin: 0 0 0.2rem 0;
  font-size: 1.3rem;
  font-weight: 700;
}

.simple-stat-content p {
  color: var(--gray);
  margin: 0;
  font-size: 0.95rem;
}

/* Participation Steps Section */
.participation-steps {
  background: white;
  border-radius: 20px;
  padding: 3rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-top: 5px solid var(--gold);
}

.steps-title {
  font-family: 'Playfair Display', serif;
  font-size: 2.5rem;
  color: var(--dark-brown);
  text-align: center;
  margin-bottom: 1rem;
  font-weight: 700;
}

.steps-subtitle {
  text-align: center;
  color: var(--gray);
  font-size: 1.1rem;
  margin-bottom: 3rem;
}

.step-item {
  display: flex;
  align-items: flex-start;
  gap: 2rem;
  margin-bottom: 3rem;
  padding: 2rem;
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.05) 0%, rgba(245, 230, 211, 0.2) 100%);
  border-radius: 15px;
  border-left: 5px solid var(--gold);
  transition: var(--transition-smooth);
  position: relative;
  overflow: hidden;
}

.step-item::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: linear-gradient(135deg, transparent 0%, rgba(212, 166, 66, 0.1) 100%);
  opacity: 0;
  transition: opacity 0.3s ease;
}

.step-item:hover::before {
  opacity: 1;
}

.step-item:hover {
  transform: translateX(10px);
  box-shadow: 0 8px 24px var(--shadow-medium);
}

.step-number {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  width: 60px;
  height: 60px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.5rem;
  font-weight: 700;
  flex-shrink: 0;
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.step-content h3 {
  color: var(--dark-brown);
  font-size: 1.5rem;
  margin-bottom: 0.5rem;
  font-weight: 600;
}

.step-content p {
  color: var(--gray);
  margin-bottom: 1.5rem;
  line-height: 1.6;
}

/* Social Media Grid */
.social-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1rem;
  margin: 1.5rem 0;
}

.social-platform {
  background: white;
  border: 2px solid #e9ecef;
  border-radius: 12px;
  padding: 1.5rem;
  text-align: center;
  cursor: pointer;
  transition: var(--transition-smooth);
  position: relative;
}

.social-platform:hover {
  border-color: var(--gold);
  transform: translateY(-5px);
  box-shadow: 0 8px 24px var(--shadow-light);
}

.social-platform.selected {
  border-color: var(--gold);
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(245, 230, 211, 0.3) 100%);
}

.social-platform i {
  font-size: 2.5rem;
  margin-bottom: 1rem;
  display: block;
}

.social-platform.facebook i { color: #1877f2; }
.social-platform.instagram i { color: #e4405f; }
.social-platform.twitter i { color: #1da1f2; }
.social-platform.tiktok i { color: #000000; }

.social-platform h4 {
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-weight: 600;
}

.social-platform p {
  color: var(--gray);
  font-size: 0.9rem;
}

.selected-count {
  background: var(--gold);
  color: var(--dark-brown);
  padding: 0.5rem 1rem;
  border-radius: 20px;
  font-weight: 600;
  display: inline-block;
  margin-top: 1rem;
}

/* Complete Offer Button */
.complete-offer-section {
  text-align: center;
  margin-top: 2rem;
  padding: 2rem;
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(139, 90, 43, 0.05) 100%);
  border-radius: 15px;
}

.complete-offer-btn {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  border: none;
  padding: 1.5rem 3rem;
  border-radius: 50px;
  font-size: 1.3rem;
  font-weight: 700;
  cursor: pointer;
  transition: var(--transition-smooth);
  box-shadow: 0 6px 20px rgba(212, 166, 66, 0.3);
  position: relative;
  overflow: hidden;
}

.complete-offer-btn::before {
  content: '';
  position: absolute;
  top: 0;
  left: -100%;
  width: 100%;
  height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.5s;
}

.complete-offer-btn:hover::before {
  left: 100%;
}

.complete-offer-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 30px rgba(212, 166, 66, 0.4);
}

.complete-offer-btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none;
}

/* Progress Tracker */
.progress-tracker {
  display: flex;
  justify-content: center;
  margin: 2rem 0;
  gap: 1rem;
}

.progress-step {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #e9ecef;
  display: flex;
  align-items: center;
  justify-content: center;
  color: var(--gray);
  font-weight: 600;
  transition: var(--transition-smooth);
}

.progress-step.completed {
  background: var(--gold);
  color: var(--dark-brown);
}

.progress-step.active {
  background: var(--gold);
  color: var(--dark-brown);
  animation: pulse 2s infinite;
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
  
  .giveaway-details {
    flex-direction: column;
    text-align: center;
  }
  
  .giveaway-image-section {
    flex: none;
    align-self: center;
  }
  
  .giveaway-stats {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .participation-container {
    padding: 1rem;
  }
  
  .giveaway-header {
    padding: 2rem;
  }
  
  .participation-steps {
    padding: 2rem;
  }
  
  .step-item {
    flex-direction: column;
    text-align: center;
    gap: 1rem;
  }
  
  .social-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  
  .giveaway-stats {
    grid-template-columns: 1fr;
  }
  
  .giveaway-details {
    padding: 1.5rem;
    gap: 2rem;
  }
  
  .giveaway-image-section {
    flex: none;
    width: 100%;
    max-width: 300px;
  }
}

@media (max-width: 480px) {
  .social-grid {
    grid-template-columns: 1fr;
  }
  
  .complete-offer-btn {
    padding: 1.2rem 2rem;
    font-size: 1.1rem;
  }
}

/* New styles for enhanced participation flow */
.continue-btn {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  border: none;
  padding: 1rem 2rem;
  border-radius: 30px;
  font-size: 1.1rem;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  margin-top: 1.5rem;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.continue-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(212, 166, 66, 0.4);
}

.profile-forms {
  display: flex;
  flex-direction: column;
  gap: 1.5rem;
  margin-top: 1.5rem;
}

.profile-form-item {
  background: white;
  padding: 1.5rem;
  border-radius: 12px;
  box-shadow: 0 4px 12px var(--shadow-light);
  border-left: 4px solid var(--gold);
}

.profile-form-item h4 {
  color: var(--dark-brown);
  margin-bottom: 1rem;
  font-size: 1.2rem;
  display: flex;
  align-items: center;
  gap: 10px;
}

.profile-input {
  width: 100%;
  padding: 12px 15px;
  border: 2px solid #e9ecef;
  border-radius: 8px;
  font-size: 1rem;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
}

.profile-input:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.1);
}

.profile-input.valid {
  border-color: #28a745;
  background: rgba(40, 167, 69, 0.05);
}

.giveaway-posts {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 1.5rem;
  margin-top: 1.5rem;
}

.giveaway-post {
  background: white;
  border-radius: 12px;
  padding: 1.5rem;
  box-shadow: 0 4px 12px var(--shadow-light);
  border-left: 4px solid var(--gold);
  transition: var(--transition-smooth);
  position: relative;
}

.giveaway-post:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 24px var(--shadow-medium);
}

.post-platform {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 1rem;
  font-weight: 600;
  color: var(--dark-brown);
}

.post-platform i {
  font-size: 1.5rem;
}

.facebook { color: #1877f2; }
.instagram { color: #E1306C; }
.twitter { color: #1da1f2; }
.tiktok { color: #000000; }

.post-content {
  margin-bottom: 1rem;
  color: var(--gray);
  line-height: 1.6;
}

.post-action-btn {
  width: 100%;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  text-decoration: none;
  font-size: 1rem;
}

.post-action-btn.like-btn {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
}

.post-action-btn.liked {
  background: #28a745;
  color: white;
}

.post-action-btn:hover {
  transform: translateY(-2px);
}

.offer-preview {
  background: white;
  padding: 2rem;
  border-radius: 15px;
  margin-bottom: 2rem;
  box-shadow: 0 4px 12px var(--shadow-light);
  text-align: center;
}

.offer-preview i {
  font-size: 3rem;
  color: var(--gold);
  margin-bottom: 1rem;
}

.offer-preview h4 {
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-size: 1.5rem;
}

.offer-preview p {
  color: var(--gray);
}

/* Loading states */
.loading-spinner {
  display: inline-block;
  width: 20px;
  height: 20px;
  border: 3px solid rgba(255,255,255,0.3);
  border-radius: 50%;
  border-top-color: inherit;
  animation: spin 1s ease-in-out infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Success animation */
@keyframes successPulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}

.success-animation {
  animation: successPulse 0.5s ease-in-out 3;
}

/* Focus states for accessibility */
.social-platform:focus {
  outline: 2px solid var(--gold);
  outline-offset: 2px;
}

.continue-btn:focus,
.complete-offer-btn:focus {
  outline: 2px solid var(--dark-brown);
  outline-offset: 2px;
}
</style>

<div class="content-wrapper">
  <div class="section-divider"></div>
  
  <div class="participation-container">
    <!-- Giveaway Header -->
    <div class="giveaway-header">
      <h1 class="giveaway-title"><?= htmlspecialchars($giveaway['title']) ?></h1>
      <p class="giveaway-subtitle">Win this amazing prize and join thousands of happy winners!</p>
      
      <div class="giveaway-stats">
        <div class="stat-item">
          <span class="stat-value"><?= htmlspecialchars($giveaway['value']) ?></span>
          <span class="stat-label">Prize Value</span>
        </div>
        <div class="stat-item">
          <span class="stat-value"><?= number_format($giveaway['participants']) ?>/<?= number_format($giveaway['max_participants']) ?></span>
          <span class="stat-label">Participants</span>
        </div>
        <div class="stat-item">
          <span class="stat-value"><?= htmlspecialchars($giveaway['time_left']) ?></span>
          <span class="stat-label">Time Left</span>
        </div>
        <div class="stat-item">
          <span class="stat-value"><?= date('M j, Y', strtotime($giveaway['end_date'])) ?></span>
          <span class="stat-label">End Date</span>
        </div>
      </div>
    </div>

    <!-- Giveaway Details -->
    <div class="giveaway-details">
      <div class="giveaway-image-section">
        <img src="<?= htmlspecialchars($giveaway['image']) ?>" 
             alt="<?= htmlspecialchars($giveaway['title']) ?>" 
             class="giveaway-image">
      </div>
      
      <div class="giveaway-info">
        <h2 class="giveaway-prize-title"><?= htmlspecialchars($giveaway['title']) ?></h2>
        <div class="giveaway-prize-value"><?= htmlspecialchars($giveaway['value']) ?></div>
        
        <div class="giveaway-stats-simple">
          <div class="simple-stat">
            <div class="simple-stat-icon">
              <i class="bi bi-people-fill"></i>
            </div>
            <div class="simple-stat-content">
              <h4><?= number_format($giveaway['participants']) ?>/<?= number_format($giveaway['max_participants']) ?></h4>
              <p>People have entered this giveaway</p>
            </div>
          </div>
          
          <div class="simple-stat">
            <div class="simple-stat-icon">
              <i class="bi bi-clock-fill"></i>
            </div>
            <div class="simple-stat-content">
              <h4><?= htmlspecialchars($giveaway['time_left']) ?></h4>
              <p>Time left to enter</p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Participation Steps -->
    <div class="participation-steps">
      <h2 class="steps-title">How to Enter</h2>
      <p class="steps-subtitle">Follow these simple steps to enter the giveaway and win amazing prizes!</p>
      
      <!-- Progress Tracker -->
      <div class="progress-tracker">
        <div class="progress-step active" id="progress-1">1</div>
        <div class="progress-step" id="progress-2">2</div>
        <div class="progress-step" id="progress-3">3</div>
        <div class="progress-step" id="progress-4">4</div>
      </div>

      <!-- Step 1: Select Platforms -->
      <div class="step-item" id="step-1">
        <div class="step-number">1</div>
        <div class="step-content">
          <h3>Select 2 Social Media Platforms</h3>
          <p>Choose exactly 2 platforms where you'll follow us to enter this giveaway:</p>
          
          <div class="social-grid">
            <div class="social-platform facebook" data-platform="facebook" tabindex="0" role="button" aria-label="Select Facebook">
              <i class="bi bi-facebook"></i>
              <h4>Facebook</h4>
              <p>@GiveawaysTitan</p>
            </div>
            <div class="social-platform instagram" data-platform="instagram" tabindex="0" role="button" aria-label="Select Instagram">
              <i class="bi bi-instagram"></i>
              <h4>Instagram</h4>
              <p>@GiveawaysTitan</p>
            </div>
            <div class="social-platform twitter" data-platform="twitter" tabindex="0" role="button" aria-label="Select Twitter">
              <i class="bi bi-twitter"></i>
              <h4>Twitter</h4>
              <p>@GiveawaysTitan</p>
            </div>
            <div class="social-platform tiktok" data-platform="tiktok" tabindex="0" role="button" aria-label="Select TikTok">
              <i class="bi bi-tiktok"></i>
              <h4>TikTok</h4>
              <p>@GiveawaysTitan</p>
            </div>
          </div>
          
          <div class="selected-count" id="selected-count">Selected: 0/2 platforms</div>
        </div>
      </div>

      <!-- Step 2: Enter Profile Information -->
      <div class="step-item" id="step-2" style="opacity: 0.5; pointer-events: none;">
        <div class="step-number">2</div>
        <div class="step-content">
          <h3>Enter Your Profile Information</h3>
          <p>Enter your username or profile link for the platforms you selected:</p>
          
          <div class="profile-forms" id="profile-forms">
            <!-- Dynamic profile forms will be added here -->
          </div>
        </div>
      </div>

      <!-- Step 3: Like Giveaway Posts -->
      <div class="step-item" id="step-3">
        <div class="step-number">3</div>
        <div class="step-content">
          <h3>Like Our Giveaway Posts</h3>
          <p>Like the giveaway posts on your selected platforms. This helps spread awareness!</p>
          
          <div class="giveaway-posts" id="giveaway-posts">
            <!-- Dynamic giveaway posts will be added here -->
          </div>
        </div>
      </div>

      <!-- Step 4: Complete Offer -->
      <div class="step-item" id="step-4" style="opacity: 0.5; pointer-events: none;">
        <div class="step-number">4</div>
        <div class="step-content">
          <h3>Complete an Offer</h3>
          <p>Complete a quick offer to secure your entry and unlock the content locker!</p>
          
          <div class="complete-offer-section">
            <div class="offer-preview">
              <i class="bi bi-gift-fill"></i>
              <h4>Almost There!</h4>
              <p>Complete one simple offer to finalize your giveaway entry</p>
            </div>
            <button class="complete-offer-btn" id="complete-offer-btn" disabled>
              <i class="bi bi-unlock-fill"></i>
              Complete Offer & Enter Giveaway
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
// Enhanced giveaway participation system
let selectedPlatforms = [];
let userProfiles = {};
let likedPosts = {};
let step1Complete = false;
let step2Complete = false;
let step3Complete = false;

// Mock giveaway posts data (in real implementation, fetch from database)
const giveawayPosts = {
  facebook: [
    {
      id: 'fb_post_1',
      content: '🎉 WIN iPhone 15 Pro Max! Enter our amazing giveaway and get a chance to win this incredible device! #Giveaway #iPhone15ProMax #Contest',
      url: 'https://facebook.com/giveawaystitan/posts/12345'
    }
  ],
  instagram: [
    {
      id: 'ig_post_1', 
      content: '📱 iPhone 15 Pro Max Giveaway! Double tap to like and increase your chances! Follow us for more amazing giveaways! #iPhone15ProMax #Giveaway #Contest',
      url: 'https://instagram.com/p/ABC123'
    }
  ],
  twitter: [
    {
      id: 'tw_post_1',
      content: '🚀 HUGE GIVEAWAY ALERT! We\'re giving away an iPhone 15 Pro Max! RT and follow for your chance to win! #Giveaway #iPhone15ProMax #Contest',
      url: 'https://twitter.com/giveawaystitan/status/12345'
    }
  ],
  tiktok: [
    {
      id: 'tt_post_1',
      content: '🎁 iPhone 15 Pro Max Giveaway! Like this video and follow us for a chance to win! #Giveaway #iPhone15ProMax #Contest #Win',
      url: 'https://tiktok.com/@giveawaystitan/video/12345'
    }
  ]
};

// Step 1: Platform Selection
document.querySelectorAll('.social-platform').forEach(platform => {
  platform.addEventListener('click', function() {
    selectPlatform(this);
  });
  
  platform.addEventListener('keypress', function(e) {
    if (e.key === 'Enter' || e.key === ' ') {
      e.preventDefault();
      selectPlatform(this);
    }
  });
});

function selectPlatform(platformElement) {
  const platformName = platformElement.dataset.platform;
  
  if (platformElement.classList.contains('selected')) {
    // Deselect platform
    platformElement.classList.remove('selected');
    selectedPlatforms = selectedPlatforms.filter(p => p !== platformName);
  } else if (selectedPlatforms.length < 2) {
    // Select platform (max 2)
    platformElement.classList.add('selected');
    selectedPlatforms.push(platformName);
  } else {
    // Show warning if trying to select more than 2
    showNotification('You can only select 2 platforms maximum!', 'warning');
    return;
  }
  
  updateSelectedCount();
}

function updateSelectedCount() {
  const countElement = document.getElementById('selected-count');
  countElement.textContent = `Selected: ${selectedPlatforms.length}/2 platforms`;
  
  if (selectedPlatforms.length === 2) {
    countElement.style.background = 'var(--gold)';
    countElement.style.color = 'var(--dark-brown)';
    
    // Automatically proceed to Step 2
    proceedToStep2();
  } else {
    countElement.style.background = '#e9ecef';
    countElement.style.color = 'var(--gray)';
    
    // Hide Step 2 if less than 2 platforms selected
    const step2 = document.getElementById('step-2');
    step2.style.opacity = '0.5';
    step2.style.pointerEvents = 'none';
    
    // Reset step completion states when user changes selection
    step1Complete = false;
    step2Complete = false;
    step3Complete = false;
    
    // Reset progress tracker
    document.getElementById('progress-1').classList.remove('completed');
    document.getElementById('progress-1').classList.add('active');
    document.getElementById('progress-2').classList.remove('active');
    document.getElementById('progress-3').classList.remove('active');
    document.getElementById('progress-4').classList.remove('active');
    
    // Hide subsequent steps
    document.getElementById('step-3').style.opacity = '0.5';
    document.getElementById('step-3').style.pointerEvents = 'none';
    document.getElementById('step-4').style.opacity = '0.5';
    document.getElementById('step-4').style.pointerEvents = 'none';
    
    // Clear profile forms
    document.getElementById('profile-forms').innerHTML = '';
    document.getElementById('continue-step2').style.display = 'none';
  }
}

function proceedToStep2() {
  step1Complete = true;
  
  // Update progress
  document.getElementById('progress-1').classList.add('completed');
  document.getElementById('progress-1').classList.remove('active');
  document.getElementById('progress-2').classList.add('active');
  
  // Enable step 2
  const step2 = document.getElementById('step-2');
  step2.style.opacity = '1';
  step2.style.pointerEvents = 'auto';
  
  // Always regenerate profile forms when platforms change
  generateProfileForms();
  
  // Show notification about selected platforms
  const platformList = selectedPlatforms.map(p => {
    const names = {
      facebook: 'Facebook',
      instagram: 'Instagram', 
      twitter: 'Twitter',
      tiktok: 'TikTok'
    };
    return names[p];
  }).join(' and ');
  
  showNotification(`📝 Now enter your profile information for ${platformList}`, 'info');
  
  // Smooth scroll to step 2
  setTimeout(() => {
    step2.scrollIntoView({ behavior: 'smooth', block: 'center' });
  }, 500);
}

// Step 2: Profile Information
function generateProfileForms() {
  const profileFormsContainer = document.getElementById('profile-forms');
  profileFormsContainer.innerHTML = '';
  
  const platformNames = {
    facebook: 'Facebook',
    instagram: 'Instagram',
    twitter: 'Twitter',
    tiktok: 'TikTok'
  };
  
  const platformIcons = {
    facebook: 'bi-facebook',
    instagram: 'bi-instagram',
    twitter: 'bi-twitter',
    tiktok: 'bi-tiktok'
  };
  
  const placeholders = {
    facebook: 'Enter your Facebook username or profile URL',
    instagram: 'Enter your Instagram username (without @)',
    twitter: 'Enter your Twitter/X username (without @)',
    tiktok: 'Enter your TikTok username (without @)'
  };
  
  // Clear existing user profiles when regenerating forms
  userProfiles = {};
  
  selectedPlatforms.forEach(platform => {
    const formItem = document.createElement('div');
    formItem.className = 'profile-form-item';
    formItem.innerHTML = `
      <h4><i class="bi ${platformIcons[platform]} ${platform}"></i> ${platformNames[platform]} Profile</h4>
      <input type="text" 
             class="profile-input" 
             id="profile-${platform}"
             placeholder="${placeholders[platform]}"
             data-platform="${platform}"
             required>
    `;
    profileFormsContainer.appendChild(formItem);
    
    // Add input validation
    const input = formItem.querySelector('.profile-input');
    input.addEventListener('input', function() {
      validateProfileInput(platform, this.value);
    });
    
    // Add focus and blur effects
    input.addEventListener('focus', function() {
      this.parentElement.style.transform = 'translateY(-2px)';
      this.parentElement.style.boxShadow = '0 6px 20px var(--shadow-medium)';
    });
    
    input.addEventListener('blur', function() {
      this.parentElement.style.transform = 'translateY(0)';
      this.parentElement.style.boxShadow = '0 4px 12px var(--shadow-light)';
    });
  });
  
  // Add animation to form items
  setTimeout(() => {
    document.querySelectorAll('.profile-form-item').forEach((item, index) => {
      item.style.opacity = '0';
      item.style.transform = 'translateY(20px)';
      item.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
      
      setTimeout(() => {
        item.style.opacity = '1';
        item.style.transform = 'translateY(0)';
      }, index * 150);
    });
  }, 100);
}

function validateProfileInput(platform, value) {
  const input = document.getElementById(`profile-${platform}`);
  
  if (value.trim().length > 0) {
    input.classList.add('valid');
    userProfiles[platform] = value.trim();
    checkStep2Complete();
  } else {
    input.classList.remove('valid');
    if (userProfiles[platform]) {
      delete userProfiles[platform];
    }
    
    // Hide continue button if no longer complete
    const continueBtn = document.getElementById('continue-step2');
    if (continueBtn.style.display === 'inline-flex') {
      continueBtn.style.display = 'none';
    }
  }
  
  // Update the display to show which platforms are being configured
  updateProfileFormsDisplay();
}

function updateProfileFormsDisplay() {
  const profileFormsContainer = document.getElementById('profile-forms');
  const completedCount = Object.keys(userProfiles).length;
  const totalCount = selectedPlatforms.length;
  
  // Update step content to show progress
  const stepContent = document.querySelector('#step-2 .step-content p');
  if (stepContent && totalCount > 0) {
    const platformList = selectedPlatforms.map(p => {
      const names = {
        facebook: 'Facebook',
        instagram: 'Instagram', 
        twitter: 'Twitter',
        tiktok: 'TikTok'
      };
      return names[p];
    }).join(' and ');
    
    stepContent.textContent = `Enter your username or profile link for ${platformList}. Progress: ${completedCount}/${totalCount} platforms configured.`;
  }
}

function checkStep2Complete() {
  const validProfiles = Object.keys(userProfiles).length;
  
  if (validProfiles === selectedPlatforms.length && !step2Complete) {
    step2Complete = true;
    
    // Update progress
    document.getElementById('progress-2').classList.add('completed');
    document.getElementById('progress-2').classList.remove('active');
    document.getElementById('progress-3').classList.add('active');
    
    // Enable step 3 and generate giveaway posts automatically
    const step3 = document.getElementById('step-3');
    step3.style.opacity = '1';
    step3.style.pointerEvents = 'auto';
    
    // Generate giveaway posts
    generateGiveawayPosts();
    
    // Smooth scroll to step 3
    setTimeout(() => {
      step3.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }, 500);
  }
}

// Step 3: Like Posts
function generateGiveawayPosts() {
  const postsContainer = document.getElementById('giveaway-posts');
  postsContainer.innerHTML = '';
  
  const platformNames = {
    facebook: 'Facebook',
    instagram: 'Instagram', 
    twitter: 'Twitter',
    tiktok: 'TikTok'
  };
  
  const platformIcons = {
    facebook: 'bi-facebook',
    instagram: 'bi-instagram',
    twitter: 'bi-twitter',
    tiktok: 'bi-tiktok'
  };
  
  // Generic demo links for each platform (in real implementation, fetch from database)
  const platformLinks = {
    facebook: 'https://www.facebook.com/giveawaystitan',
    instagram: 'https://www.instagram.com/giveawaystitan',
    twitter: 'https://www.twitter.com/giveawaystitan',
    tiktok: 'https://www.tiktok.com/@giveawaystitan'
  };
  
  selectedPlatforms.forEach(platform => {
    const postElement = document.createElement('div');
    postElement.className = 'giveaway-post';
    postElement.innerHTML = `
      <div class="post-platform">
        <i class="bi ${platformIcons[platform]} ${platform}"></i>
        ${platformNames[platform]}
      </div>
      <div class="post-content">
        Follow us and like our posts on ${platformNames[platform]} to increase your chances of winning!
      </div>
      <a href="${platformLinks[platform]}" target="_blank" class="post-action-btn like-btn" data-platform="${platform}">
        <i class="bi ${platformIcons[platform]}"></i>
        Visit ${platformNames[platform]} Page
      </a>
    `;
    postsContainer.appendChild(postElement);
  });
  
  // Add click handlers for platform links
  document.querySelectorAll('.post-action-btn').forEach(btn => {
    btn.addEventListener('click', function(e) {
      const platform = this.dataset.platform;
      
      // Mark as visited after clicking
      setTimeout(() => {
        markPlatformAsVisited(this, platform);
      }, 1000);
    });
  });
  
  // Automatically enable Step 4 when posts are generated
  enableStep4();
}

function markPlatformAsVisited(button, platform) {
  button.classList.remove('like-btn');
  button.classList.add('liked');
  button.innerHTML = `<i class="bi bi-check-circle-fill"></i> Visited!`;
  
  // Track visited platforms
  likedPosts[platform] = true;
  
  // Check if both platforms have been visited
  const visitedCount = Object.keys(likedPosts).length;
  if (visitedCount === selectedPlatforms.length) {
    // Both platforms visited, scroll to participate button
    setTimeout(() => {
      const step4 = document.getElementById('step-4');
      step4.scrollIntoView({ behavior: 'smooth', block: 'center' });
      
      // Add a subtle animation to highlight the participate button
      const participateBtn = document.getElementById('complete-offer-btn');
      participateBtn.classList.add('success-animation');
      
      showNotification('🎯 Both platforms visited! You can now complete your entry below.', 'success');
    }, 1000);
  }
}

function enableStep4() {
  step3Complete = true;
  
  // Update progress
  document.getElementById('progress-3').classList.add('completed');
  document.getElementById('progress-3').classList.remove('active');
  document.getElementById('progress-4').classList.add('active');
  
  // Enable step 4
  const step4 = document.getElementById('step-4');
  step4.style.opacity = '1';
  step4.style.pointerEvents = 'auto';
  
  // Enable complete offer button
  const completeOfferBtn = document.getElementById('complete-offer-btn');
  completeOfferBtn.disabled = false;
  
  // Don't automatically scroll to Step 4 - let user see Step 3 posts first
}

// Step 4: Complete Offer (Content Locker)
document.getElementById('complete-offer-btn').addEventListener('click', function() {
  if (!this.disabled) {
    // Trigger content locker
    this.innerHTML = '<i class="bi bi-hourglass-split"></i> Loading Offer...';
    this.disabled = true;
    
    setTimeout(() => {
      // Here you would integrate with your content locker service
      // For demonstration purposes, we'll simulate the process
      
      // Example integration points:
      // - CPAGrip: window.open('your-cpagrip-offer-url', '_blank');
      // - AdGate Media: window.open('your-adgate-offer-url', '_blank');
      // - OGAds: window.open('your-ogads-offer-url', '_blank');
      
      showNotification('Content locker integration would be triggered here!', 'info');
      
      // Mark as completed
      document.getElementById('progress-4').classList.add('completed');
      document.getElementById('progress-4').classList.remove('active');
      
      this.innerHTML = '<i class="bi bi-check-circle-fill"></i> Entry Complete!';
      this.style.background = '#28a745';
      
      // Show success message
      setTimeout(() => {
        showNotification('🎉 Congratulations! Your giveaway entry has been submitted successfully!', 'success');
      }, 1000);
    }, 2000);
  }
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
  }, 5000);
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

// Initialize animations
document.querySelectorAll('.step-item').forEach(step => {
  step.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
  observer.observe(step);
});
</script>

<?php include 'footer.php'; ?>