<?php
$pageTitle = 'Account Settings';

// Mock user data (in real implementation, fetch from database based on logged-in user)
$user = [
    'id' => 1,
    'username' => 'sarah_johnson',
    'email' => 'sarah.johnson@email.com',
    'full_name' => 'Sarah Johnson',
    'birthday' => '1995-03-15',
    'phone' => [
        'country_code' => '+1',
        'number' => '555-123-4567'
    ],
    'profile_picture' => 'https://ui-avatars.com/api/?name=Sarah+Johnson&size=200&background=D4A642&color=4B2E1A&bold=true',
    'join_date' => '2024-10-15',
    'last_username_change' => '2024-12-01',
    'email_verified' => true,
    'two_factor_enabled' => false,
    'notification_preferences' => [
        'email_giveaways' => true,
        'email_wins' => true,
        'email_reminders' => false,
        'push_notifications' => true,
        'sms_notifications' => false
    ],
    'privacy_settings' => [
        'profile_visible' => true,
        'show_wins_public' => true,
        'show_participation_count' => false
    ]
];

// Calculate days since last username change
$lastChange = new DateTime($user['last_username_change']);
$now = new DateTime();
$daysSinceChange = $now->diff($lastChange)->days;
$canChangeUsername = $daysSinceChange >= 15;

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

.settings-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
  opacity: 0;
  animation: fadeInUp 0.8s ease-out 0.4s forwards;
  overflow: visible;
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

/* Settings Layout */
.settings-layout {
  display: grid;
  grid-template-columns: 280px 1fr;
  gap: 3rem;
}

/* Settings Navigation */
.settings-nav {
  background: white;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-top: 5px solid var(--gold);
  height: fit-content;
  position: sticky;
  top: 2rem;
}

.nav-title {
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
  color: var(--dark-brown);
  margin-bottom: 1.5rem;
  font-weight: 700;
}

.nav-menu {
  list-style: none;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.nav-item {
  border-radius: 12px;
  overflow: hidden;
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem 1.5rem;
  color: var(--gray);
  text-decoration: none;
  transition: var(--transition-smooth);
  font-weight: 500;
}

.nav-link:hover,
.nav-link.active {
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(245, 230, 211, 0.3) 100%);
  color: var(--dark-brown);
  transform: translateX(5px);
}

.nav-link i {
  font-size: 1.2rem;
  width: 20px;
  text-align: center;
}

/* Settings Content */
.settings-content {
  display: flex;
  flex-direction: column;
  gap: 2rem;
}

.settings-section {
  background: white;
  border-radius: 20px;
  padding: 3rem;
  box-shadow: 0 8px 32px var(--shadow-light);
  border-left: 5px solid var(--gold);
  opacity: 0;
  transform: translateY(20px);
  transition: opacity 0.6s ease, transform 0.6s ease;
  position: relative;
  z-index: 1;
  overflow: visible;
}

.settings-section.visible {
  opacity: 1;
  transform: translateY(0);
}

.section-title {
  font-family: 'Playfair Display', serif;
  font-size: 2rem;
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-weight: 700;
  display: flex;
  align-items: center;
  gap: 1rem;
}

.section-subtitle {
  color: var(--gray);
  margin-bottom: 2rem;
  font-size: 1.1rem;
}

/* Profile Picture Section */
.profile-picture-section {
  display: flex;
  align-items: center;
  gap: 2rem;
  padding: 2rem;
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.05) 0%, rgba(245, 230, 211, 0.1) 100%);
  border-radius: 15px;
  margin-bottom: 2rem;
}

.current-avatar {
  position: relative;
}

.avatar-image {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  object-fit: cover;
  border: 4px solid var(--gold);
  box-shadow: 0 8px 24px var(--shadow-medium);
}

.avatar-badge {
  position: absolute;
  bottom: 5px;
  right: 5px;
  background: var(--success);
  color: white;
  width: 30px;
  height: 30px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 0.8rem;
  border: 3px solid white;
}

.avatar-controls {
  flex: 1;
}

.avatar-controls h4 {
  color: var(--dark-brown);
  margin-bottom: 0.5rem;
  font-size: 1.2rem;
}

.avatar-controls p {
  color: var(--gray);
  margin-bottom: 1.5rem;
}

.avatar-buttons {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

/* Form Styles */
.form-group {
  margin-bottom: 2rem;
}

.form-label {
  display: block;
  color: var(--dark-brown);
  font-weight: 600;
  margin-bottom: 0.5rem;
  font-size: 1rem;
}

.form-input {
  width: 100%;
  padding: 1rem 1.5rem;
  border: 2px solid #e9ecef;
  border-radius: 12px;
  font-size: 1rem;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
  background: var(--off-white);
}

.form-input:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.1);
  background: white;
}

.form-input:disabled {
  background: #f8f9fa;
  color: var(--gray);
  cursor: not-allowed;
}

.form-help {
  font-size: 0.9rem;
  color: var(--gray);
  margin-top: 0.5rem;
}

.form-help.error {
  color: var(--danger);
}

.form-help.success {
  color: var(--success);
}

.form-help.warning {
  color: #b8860b;
}

/* Button Styles */
.btn {
  padding: 1rem 2rem;
  border: none;
  border-radius: 30px;
  font-weight: 600;
  cursor: pointer;
  transition: var(--transition-smooth);
  font-family: 'Montserrat', sans-serif;
  display: inline-flex;
  align-items: center;
  gap: 0.5rem;
  text-decoration: none;
  justify-content: center;
  font-size: 1rem;
}

.btn-primary {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
  color: var(--dark-brown);
  box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
}

.btn-primary:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(212, 166, 66, 0.4);
}

.btn-secondary {
  background: var(--beige);
  color: var(--gray);
  border: 2px solid #e9ecef;
}

.btn-secondary:hover {
  background: white;
  border-color: var(--gold);
  color: var(--dark-brown);
}

.btn-danger {
  background: linear-gradient(135deg, var(--danger) 0%, #e85b75 100%);
  color: white;
  box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
}

.btn-danger:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(220, 53, 69, 0.4);
}

.btn:disabled {
  opacity: 0.6;
  cursor: not-allowed;
  transform: none !important;
}

/* Two-Factor Authentication */
.tfa-status {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1.5rem;
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.05) 0%, rgba(245, 230, 211, 0.1) 100%);
  border-radius: 12px;
  margin-bottom: 1.5rem;
}

.tfa-info {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.tfa-icon {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  color: white;
}

.tfa-icon.enabled {
  background: linear-gradient(135deg, var(--success) 0%, #34ce57 100%);
}

.tfa-icon.disabled {
  background: linear-gradient(135deg, var(--gray) 0%, #6A6A6A 100%);
}

.tfa-details h4 {
  color: var(--dark-brown);
  margin-bottom: 0.2rem;
}

.tfa-details p {
  color: var(--gray);
  font-size: 0.9rem;
}

/* Toggle Switch */
.toggle-switch {
  position: relative;
  display: inline-block;
  width: 60px;
  height: 30px;
}

.toggle-switch input {
  opacity: 0;
  width: 0;
  height: 0;
}

.slider {
  position: absolute;
  cursor: pointer;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: #ccc;
  transition: 0.4s;
  border-radius: 30px;
}

.slider:before {
  position: absolute;
  content: "";
  height: 22px;
  width: 22px;
  left: 4px;
  bottom: 4px;
  background-color: white;
  transition: 0.4s;
  border-radius: 50%;
}

input:checked + .slider {
  background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
}

input:checked + .slider:before {
  transform: translateX(30px);
}

/* Statistics Cards */
.stats-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
  gap: 1.5rem;
  margin-bottom: 2rem;
}

.stat-card {
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(245, 230, 211, 0.3) 100%);
  padding: 1.5rem;
  border-radius: 15px;
  text-align: center;
  border-left: 4px solid var(--gold);
}

.stat-value {
  font-size: 2rem;
  font-weight: 700;
  color: var(--dark-brown);
  display: block;
}

.stat-label {
  color: var(--gray);
  font-size: 0.9rem;
  margin-top: 0.5rem;
}

/* Phone Number Styles */
.phone-group {
  display: flex;
  gap: 1rem;
  align-items: flex-start;
}

.phone-group select {
  width: 280px;
  flex-shrink: 0;
}

.phone-group input {
  flex: 1;
  min-width: 0;
}

.phone-group .select2-container {
  flex-shrink: 0;
}

.country-option {
  display: flex;
  align-items: center;
  padding: 8px 12px;
  gap: 10px;
}

.country-flag {
  width: 24px;
  height: 18px;
  border-radius: 2px;
  object-fit: cover;
}

.country-name {
  flex: 1;
  font-weight: 500;
}

.country-code {
  color: #666;
  font-size: 0.9em;
  font-weight: normal;
}

.selected-country {
  display: flex;
  align-items: center;
  gap: 8px;
}

.selected-country .country-flag {
  margin-right: 4px;
}

/* Select2 Custom Styles for Settings */
.select2-container {
  width: 280px !important;
}

.select2-container--default .select2-selection--single {
  height: 46px !important;
  padding: 0 !important;
  border: 2px solid #e9ecef !important;
  border-radius: 12px !important;
  transition: var(--transition-smooth) !important;
  background: var(--off-white) !important;
}

.select2-container--default .select2-selection--single:focus-within,
.select2-container--default.select2-container--open .select2-selection--single {
  border-color: var(--gold) !important;
  box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.1) !important;
  background: white !important;
}

.select2-container--default .select2-selection--single .select2-selection__rendered {
  line-height: 42px !important;
  padding-left: 40px !important;
  color: var(--text) !important;
  font-family: 'Montserrat', sans-serif !important;
  font-size: 1rem !important;
}

.select2-container--default .select2-selection--single .select2-selection__arrow {
  height: 42px !important;
  right: 10px !important;
}

.select2-dropdown {
  border: 2px solid #e9ecef !important;
  border-radius: 12px !important;
  box-shadow: 0 8px 32px var(--shadow-light) !important;
  z-index: 99999 !important;
  position: absolute !important;
}

.select2-container--open .select2-dropdown {
  z-index: 99999 !important;
}

.select2-container--open {
  z-index: 99999 !important;
}

.settings-section {
  position: relative;
  z-index: 1;
}

.phone-group {
  position: relative;
  z-index: 2;
}

.select2-search--dropdown .select2-search__field {
  padding: 12px !important;
  border: 2px solid #e9ecef !important;
  border-radius: 8px !important;
  font-family: 'Montserrat', sans-serif !important;
  font-size: 1rem !important;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
  background-color: var(--gold) !important;
  color: var(--dark-brown) !important;
}

.select2-results__option {
  padding: 8px 12px !important;
  font-family: 'Montserrat', sans-serif !important;
}

.select2-container--default .select2-selection--single .select2-selection__placeholder {
  color: #6c757d !important;
}

/* Fix dropdown positioning */
.select2-dropdown {
  z-index: 99999 !important;
}

.select2-container .select2-selection--single .select2-selection__rendered {
  padding-right: 20px !important;
}

.select2-container--default .select2-selection--single .select2-selection__clear {
  margin-right: 20px !important;
}

/* Ensure dropdown appears above other elements */
.select2-container--open {
  z-index: 99999 !important;
}

.select2-container--open .select2-dropdown--below {
  z-index: 99999 !important;
}

.select2-container--open .select2-dropdown--above {
  z-index: 99999 !important;
}

/* Preference Lists */
.preference-list {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.preference-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 1rem;
  background: var(--off-white);
  border-radius: 12px;
  border: 1px solid #e9ecef;
}

.preference-info {
  flex: 1;
}

.preference-info h4 {
  color: var(--dark-brown);
  margin-bottom: 0.2rem;
  font-size: 1rem;
}

.preference-info p {
  color: var(--gray);
  font-size: 0.9rem;
}

/* Danger Zone */
.danger-zone {
  border-left-color: var(--danger);
  background: linear-gradient(135deg, rgba(220, 53, 69, 0.05) 0%, rgba(220, 53, 69, 0.02) 100%);
}

.danger-zone .section-title {
  color: var(--danger);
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
  
  .settings-layout {
    grid-template-columns: 1fr;
    gap: 2rem;
  }
  
  .settings-nav {
    position: static;
    border-radius: 15px;
    padding: 1.5rem;
  }
  
  .nav-title {
    text-align: center;
    margin-bottom: 1rem;
  }
  
  .nav-menu {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
    gap: 0.5rem;
    justify-content: center;
  }
  
  .nav-link {
    padding: 0.8rem 1rem;
    text-align: center;
    flex-direction: column;
    gap: 0.5rem;
    font-size: 0.9rem;
  }
  
  .nav-link i {
    font-size: 1.5rem;
  }
  
  .profile-picture-section {
    flex-direction: column;
    text-align: center;
    padding: 1.5rem;
  }
  
  .avatar-buttons {
    justify-content: center;
  }
  
  .phone-group {
    flex-direction: column;
    gap: 1rem;
  }
  
  .phone-group select,
  .phone-group input {
    width: 100%;
  }
  
  .select2-container {
    width: 100% !important;
  }
  
  .page-header {
    padding: 2rem 1.5rem;
  }
  
  .page-title {
    font-size: 2.5rem;
  }
}

@media (max-width: 768px) {
  .settings-container {
    padding: 1rem;
  }
  
  .page-header {
    padding: 1.5rem;
    margin-bottom: 2rem;
  }
  
  .page-title {
    font-size: 2rem;
  }
  
  .page-subtitle {
    font-size: 1rem;
  }
  
  .settings-section {
    padding: 1.5rem;
    margin-bottom: 1.5rem;
  }
  
  .section-title {
    font-size: 1.5rem;
    flex-direction: column;
    align-items: flex-start;
    gap: 0.5rem;
  }
  
  .section-title i {
    align-self: flex-start;
  }
  
  .settings-nav {
    padding: 1rem;
    margin-bottom: 1rem;
  }
  
  .nav-title {
    font-size: 1.2rem;
    margin-bottom: 1rem;
  }
  
  .nav-menu {
    grid-template-columns: repeat(2, 1fr);
    gap: 0.5rem;
  }
  
  .nav-link {
    padding: 1rem 0.5rem;
    font-size: 0.8rem;
  }
  
  .nav-link i {
    font-size: 1.3rem;
  }
  
  .stats-grid {
    grid-template-columns: 1fr;
    gap: 1rem;
  }
  
  .preference-item {
    flex-direction: column;
    align-items: flex-start;
    gap: 1rem;
    padding: 1rem;
  }
  
  .toggle-switch {
    align-self: flex-start;
  }
  
  .tfa-status {
    flex-direction: column;
    gap: 1rem;
    padding: 1rem;
  }
  
  .tfa-info {
    width: 100%;
  }
  
  .toggle-switch {
    align-self: center;
  }
  
  .form-group {
    margin-bottom: 1.5rem;
  }
  
  .btn {
    width: 100%;
    justify-content: center;
    margin-bottom: 1rem;
  }
  
  .avatar-buttons {
    flex-direction: column;
    gap: 0.5rem;
    width: 100%;
  }
  
  .avatar-buttons .btn {
    margin-bottom: 0.5rem;
  }
}

@media (max-width: 480px) {
  .settings-container {
    padding: 0.5rem;
  }
  
  .page-header {
    padding: 1rem;
    margin-bottom: 1rem;
  }
  
  .page-title {
    font-size: 1.8rem;
  }
  
  .page-subtitle {
    font-size: 0.9rem;
  }
  
  .settings-section {
    padding: 1rem;
    border-radius: 15px;
    margin-bottom: 1rem;
  }
  
  .section-title {
    font-size: 1.3rem;
  }
  
  .section-subtitle {
    font-size: 0.9rem;
  }
  
  .avatar-image {
    width: 80px;
    height: 80px;
  }
  
  .avatar-badge {
    width: 24px;
    height: 24px;
    font-size: 0.7rem;
  }
  
  .profile-picture-section {
    padding: 1rem;
  }
  
  .avatar-controls h4 {
    font-size: 1rem;
  }
  
  .avatar-controls p {
    font-size: 0.8rem;
  }
  
  .nav-menu {
    grid-template-columns: 1fr;
    gap: 0.3rem;
  }
  
  .nav-link {
    padding: 0.8rem 0.5rem;
    font-size: 0.85rem;
    flex-direction: row;
    justify-content: flex-start;
    gap: 0.8rem;
  }
  
  .nav-link i {
    font-size: 1.1rem;
  }
  
  .btn {
    padding: 0.8rem 1rem;
    font-size: 0.9rem;
  }
  
  .form-input {
    padding: 0.8rem 1rem;
    font-size: 16px; /* Prevents zoom on iOS */
  }
  
  .form-label {
    font-size: 0.9rem;
  }
  
  .form-help {
    font-size: 0.8rem;
  }
  
  .phone-group {
    flex-direction: column;
    gap: 0.8rem;
  }
  
  .select2-container--default .select2-selection--single {
    height: 44px !important;
  }
  
  .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 40px !important;
    font-size: 16px !important; /* Prevents zoom on iOS */
  }
  
  .preference-item {
    padding: 0.8rem;
  }
  
  .preference-info h4 {
    font-size: 0.9rem;
  }
  
  .preference-info p {
    font-size: 0.8rem;
  }
  
  .tfa-status {
    padding: 1rem;
  }
  
  .tfa-icon {
    width: 40px;
    height: 40px;
    font-size: 1.1rem;
  }
  
  .tfa-details h4 {
    font-size: 0.9rem;
  }
  
  .tfa-details p {
    font-size: 0.8rem;
  }
  
  /* Mobile-specific Select2 adjustments */
  .select2-dropdown {
    border-radius: 8px !important;
  }
  
  .select2-search--dropdown .select2-search__field {
    font-size: 16px !important; /* Prevents zoom on iOS */
    padding: 10px !important;
  }
  
  .select2-results__option {
    padding: 12px !important;
  }
  
  .country-flag {
    width: 20px;
    height: 15px;
  }
  
  .country-name {
    font-size: 0.9rem;
  }
  
  .country-code {
    font-size: 0.8rem;
  }
}
</style>

<div class="content-wrapper">
  <div class="section-divider"></div>
  
  <div class="settings-container">
    <!-- Page Header -->
    <div class="page-header">
      <h1 class="page-title">Account Settings</h1>
      <p class="page-subtitle">Manage your account preferences and security settings</p>
    </div>

    <div class="settings-layout">
      <!-- Settings Navigation -->
      <nav class="settings-nav">
        <h2 class="nav-title">Settings</h2>
        <ul class="nav-menu">
          <li class="nav-item">
            <a href="#profile" class="nav-link active" data-section="profile">
              <i class="bi bi-person-fill"></i>
              Profile
            </a>
          </li>
          <li class="nav-item">
            <a href="#security" class="nav-link" data-section="security">
              <i class="bi bi-shield-lock-fill"></i>
              Security
            </a>
          </li>
          <li class="nav-item">
            <a href="#notifications" class="nav-link" data-section="notifications">
              <i class="bi bi-bell-fill"></i>
              Notifications
            </a>
          </li>
          <li class="nav-item">
            <a href="#privacy" class="nav-link" data-section="privacy">
              <i class="bi bi-eye-fill"></i>
              Privacy
            </a>
          </li>
          <li class="nav-item">
            <a href="#account" class="nav-link" data-section="account">
              <i class="bi bi-gear-fill"></i>
              Account
            </a>
          </li>
        </ul>
      </nav>

      <!-- Settings Content -->
      <div class="settings-content">
        <!-- Profile Section -->
        <section id="profile" class="settings-section visible">
          <h2 class="section-title">
            <i class="bi bi-person-fill"></i>
            Profile Information
          </h2>
          <p class="section-subtitle">Update your profile picture and personal information</p>

          <!-- Profile Picture -->
          <div class="profile-picture-section">
            <div class="current-avatar">
              <img src="<?= htmlspecialchars($user['profile_picture']) ?>" 
                   alt="Profile Picture" 
                   class="avatar-image" 
                   id="currentAvatar">
              <div class="avatar-badge">
                <i class="bi bi-check"></i>
              </div>
            </div>
            <div class="avatar-controls">
              <h4>Profile Picture</h4>
              <p>Upload a new profile picture. JPG, PNG or GIF files are allowed. Maximum file size: 5MB.</p>
              <div class="avatar-buttons">
                <input type="file" id="avatarUpload" accept="image/*" style="display: none;">
                <button class="btn btn-primary" onclick="document.getElementById('avatarUpload').click()">
                  <i class="bi bi-upload"></i>
                  Upload New
                </button>
                <button class="btn btn-secondary" id="removeAvatar">
                  <i class="bi bi-trash"></i>
                  Remove
                </button>
              </div>
            </div>
          </div>

          <!-- Profile Form -->
          <form id="profileForm">
            <div class="form-group">
              <label for="fullName" class="form-label">Full Name</label>
              <input type="text" 
                     id="fullName" 
                     class="form-input" 
                     value="<?= htmlspecialchars($user['full_name']) ?>" 
                     required>
            </div>

            <div class="form-group">
              <label for="birthday" class="form-label">Birthday</label>
              <input type="date" 
                     id="birthday" 
                     class="form-input" 
                     value="<?= htmlspecialchars($user['birthday']) ?>" 
                     max="<?= date('Y-m-d', strtotime('-13 years')) ?>"
                     required>
              <div class="form-help">You must be at least 13 years old to use this platform.</div>
            </div>

            <div class="form-group">
              <label for="phone" class="form-label">Phone Number</label>
              <div class="phone-group">
                <select id="country-code" name="country-code" class="form-input" required>
                  <option value="">Select Country</option>
                </select>
                <input type="tel" 
                       id="phone" 
                       class="form-input" 
                       value="<?= htmlspecialchars($user['phone']['number']) ?>" 
                       placeholder="Enter phone number"
                       pattern="^[0-9\s\-()]+$" 
                       minlength="7" 
                       maxlength="15" 
                       required>
              </div>
              <div class="form-help">Used for account security and important notifications.</div>
              <button type="button" class="btn btn-secondary" onclick="startPhoneChangeProcess()" style="margin-top: 1rem;">
                <i class="bi bi-phone"></i>
                Update Phone Number
              </button>
            </div>

            <div class="form-group">
              <label for="username" class="form-label">Username</label>
              <input type="text" 
                     id="username" 
                     class="form-input" 
                     value="<?= htmlspecialchars($user['username']) ?>"
                     <?= !$canChangeUsername ? 'disabled' : '' ?>
                     required>
              <?php if (!$canChangeUsername): ?>
              <div class="form-help warning">
                <i class="bi bi-clock"></i>
                You can change your username again in <?= 15 - $daysSinceChange ?> days. 
                Last changed on <?= date('M j, Y', strtotime($user['last_username_change'])) ?>.
              </div>
              <?php else: ?>
              <div class="form-help">You can change your username once every 15 days.</div>
              <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">
              <i class="bi bi-check-circle"></i>
              Save Profile Changes
            </button>
          </form>
        </section>

        <!-- Security Section -->
        <section id="security" class="settings-section">
          <h2 class="section-title">
            <i class="bi bi-shield-lock-fill"></i>
            Security Settings
          </h2>
          <p class="section-subtitle">Manage your account security and authentication methods</p>

          <!-- Two-Factor Authentication -->
          <div class="tfa-status">
            <div class="tfa-info">
              <div class="tfa-icon <?= $user['two_factor_enabled'] ? 'enabled' : 'disabled' ?>">
                <i class="bi bi-<?= $user['two_factor_enabled'] ? 'shield-check' : 'shield-x' ?>"></i>
              </div>
              <div class="tfa-details">
                <h4>Two-Factor Authentication</h4>
                <p><?= $user['two_factor_enabled'] ? 'Enabled - Your account is protected' : 'Disabled - Enable for better security' ?></p>
              </div>
            </div>
            <label class="toggle-switch">
              <input type="checkbox" id="tfaToggle" <?= $user['two_factor_enabled'] ? 'checked' : '' ?>>
              <span class="slider"></span>
            </label>
          </div>

          <!-- Email Settings -->
          <form id="emailForm">
            <div class="form-group">
              <label for="currentEmail" class="form-label">Current Email Address</label>
              <input type="email" 
                     id="currentEmail" 
                     class="form-input" 
                     value="<?= htmlspecialchars($user['email']) ?>" 
                     disabled>
              <div class="form-help success">
                <i class="bi bi-check-circle"></i>
                Email verified on <?= date('M j, Y', strtotime($user['join_date'])) ?>
              </div>
            </div>

            <div class="form-group">
              <label for="newEmail" class="form-label">New Email Address</label>
              <input type="email" 
                     id="newEmail" 
                     class="form-input" 
                     placeholder="Enter new email address">
              <div class="form-help">We'll send a verification link to your new email address.</div>
            </div>

            <button type="submit" class="btn btn-primary">
              <i class="bi bi-envelope-check"></i>
              Update Email
            </button>
            
            <div class="form-help info" style="margin-top: 1rem; padding: 1rem; background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(23, 162, 184, 0.05) 100%); border-left: 4px solid var(--info); border-radius: 8px;">
              <i class="bi bi-shield-lock-fill"></i>
              <strong>2FA Required:</strong> You will receive a verification code on your current email address to confirm this change for security purposes.
            </div>
          </form>

          <!-- Password Change -->
          <form id="passwordForm" style="margin-top: 2rem;">
            <h3 style="color: var(--dark-brown); margin-bottom: 1rem; font-family: 'Playfair Display', serif;">
              Change Password
            </h3>

            <div class="form-group">
              <label for="currentPassword" class="form-label">Current Password</label>
              <input type="password" 
                     id="currentPassword" 
                     class="form-input" 
                     required>
            </div>

            <div class="form-group">
              <label for="newPassword" class="form-label">New Password</label>
              <input type="password" 
                     id="newPassword" 
                     class="form-input" 
                     required>
              <div class="form-help">Password must be at least 8 characters long and contain numbers and letters.</div>
            </div>

            <div class="form-group">
              <label for="confirmPassword" class="form-label">Confirm New Password</label>
              <input type="password" 
                     id="confirmPassword" 
                     class="form-input" 
                     required>
            </div>

            <button type="submit" class="btn btn-primary">
              <i class="bi bi-key"></i>
              Change Password
            </button>
            
            <div class="form-help info" style="margin-top: 1rem; padding: 1rem; background: linear-gradient(135deg, rgba(23, 162, 184, 0.1) 0%, rgba(23, 162, 184, 0.05) 100%); border-left: 4px solid var(--info); border-radius: 8px;">
              <i class="bi bi-shield-lock-fill"></i>
              <strong>2FA Required:</strong> You will receive a verification code on your registered email address to confirm this password change for security purposes.
            </div>
          </form>
        </section>

        <!-- Notifications Section -->
        <section id="notifications" class="settings-section">
          <h2 class="section-title">
            <i class="bi bi-bell-fill"></i>
            Notification Preferences
          </h2>
          <p class="section-subtitle">Choose how you want to receive notifications about giveaways and account activity</p>

          <div class="preference-list">
            <div class="preference-item">
              <div class="preference-info">
                <h4>Email Notifications - New Giveaways</h4>
                <p>Get notified when new giveaways are available</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['notification_preferences']['email_giveaways'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>

            <div class="preference-item">
              <div class="preference-info">
                <h4>Email Notifications - Wins</h4>
                <p>Get notified when you win a giveaway</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['notification_preferences']['email_wins'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>

            <div class="preference-item">
              <div class="preference-info">
                <h4>Email Notifications - Reminders</h4>
                <p>Get reminded when giveaways are about to end</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['notification_preferences']['email_reminders'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>

            <div class="preference-item">
              <div class="preference-info">
                <h4>Push Notifications</h4>
                <p>Receive push notifications in your browser</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['notification_preferences']['push_notifications'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>

            <div class="preference-item">
              <div class="preference-info">
                <h4>SMS Notifications</h4>
                <p>Receive notifications via text message</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['notification_preferences']['sms_notifications'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>
          </div>

          <button class="btn btn-primary" style="margin-top: 2rem;">
            <i class="bi bi-check-circle"></i>
            Save Notification Preferences
          </button>
        </section>

        <!-- Privacy Section -->
        <section id="privacy" class="settings-section">
          <h2 class="section-title">
            <i class="bi bi-eye-fill"></i>
            Privacy Settings
          </h2>
          <p class="section-subtitle">Control who can see your profile and activity</p>

          <div class="preference-list">
            <div class="preference-item">
              <div class="preference-info">
                <h4>Public Profile</h4>
                <p>Allow others to view your profile information</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['privacy_settings']['profile_visible'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>

            <div class="preference-item">
              <div class="preference-info">
                <h4>Show Wins Publicly</h4>
                <p>Display your wins in the public winners gallery</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['privacy_settings']['show_wins_public'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>

            <div class="preference-item">
              <div class="preference-info">
                <h4>Show Participation Count</h4>
                <p>Display how many giveaways you've entered on your profile</p>
              </div>
              <label class="toggle-switch">
                <input type="checkbox" <?= $user['privacy_settings']['show_participation_count'] ? 'checked' : '' ?>>
                <span class="slider"></span>
              </label>
            </div>
          </div>

          <button class="btn btn-primary" style="margin-top: 2rem;">
            <i class="bi bi-check-circle"></i>
            Save Privacy Settings
          </button>
        </section>

        <!-- Account Management Section -->
        <section id="account" class="settings-section danger-zone">
          <h2 class="section-title">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Account Management
          </h2>
          <p class="section-subtitle">Manage your account data and deletion options</p>

          <div style="margin-bottom: 2rem;">
            <h3 style="color: var(--dark-brown); margin-bottom: 1rem; font-family: 'Playfair Display', serif;">
              Export Account Data
            </h3>
            <p style="color: var(--gray); margin-bottom: 1.5rem;">
              Download a copy of all your account data including profile information, giveaway entries, and activity history.
            </p>
            <button class="btn btn-secondary">
              <i class="bi bi-download"></i>
              Download My Data
            </button>
          </div>

          <div>
            <h3 style="color: var(--danger); margin-bottom: 1rem; font-family: 'Playfair Display', serif;">
              Delete Account
            </h3>
            <p style="color: var(--gray); margin-bottom: 1.5rem;">
              Permanently delete your account and all associated data. This action cannot be undone.
            </p>
            <button class="btn btn-danger" id="deleteAccountBtn">
              <i class="bi bi-trash"></i>
              Delete My Account
            </button>
          </div>
        </section>
      </div>
    </div>
  </div>
</div>

<!-- OTP Verification Modals -->
<div id="otpModal" class="otp-modal" style="display: none;">
  <div class="otp-modal-content">
    <div class="otp-header">
      <h3 id="otpTitle">Verify Your Identity</h3>
      <button class="otp-close" onclick="closeOtpModal()">&times;</button>
    </div>
    <div class="otp-body">
      <div id="otpMessage" class="otp-message"></div>
      <div class="otp-input-group">
        <label for="otpCode" class="otp-label">Enter Verification Code</label>
        <input type="text" id="otpCode" class="otp-input" maxlength="6" placeholder="000000">
        <div class="otp-help">Check your email or phone for the 6-digit code</div>
      </div>
      <div class="otp-timer">
        <span id="otpTimer">Code expires in: <strong>05:00</strong></span>
      </div>
      <div class="otp-actions">
        <button class="btn btn-secondary" onclick="resendOtp()" id="resendBtn" disabled>
          <i class="bi bi-arrow-clockwise"></i>
          Resend Code
        </button>
        <button class="btn btn-primary" onclick="verifyOtp()" id="verifyBtn">
          <i class="bi bi-check-circle"></i>
          Verify Code
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Two-Step Verification Modal -->
<div id="twoStepModal" class="otp-modal" style="display: none;">
  <div class="otp-modal-content">
    <div class="otp-header">
      <h3>Two-Step Verification Required</h3>
      <button class="otp-close" onclick="closeTwoStepModal()">&times;</button>
    </div>
    <div class="otp-body">
      <div class="verification-steps">
        <div class="step-item" id="step1">
          <div class="step-icon">
            <i class="bi bi-envelope"></i>
          </div>
          <div class="step-content">
            <h4>Step 1: Current Email Verification</h4>
            <p id="step1Message">We've sent a code to your current email</p>
            <input type="text" id="step1Code" class="otp-input" maxlength="6" placeholder="000000">
            <button class="btn btn-primary btn-sm" onclick="verifyStep1()">Verify</button>
          </div>
          <div class="step-status" id="step1Status">
            <i class="bi bi-clock"></i>
          </div>
        </div>
        
        <div class="step-divider"></div>
        
        <div class="step-item" id="step2" style="opacity: 0.5;">
          <div class="step-icon">
            <i class="bi bi-phone"></i>
          </div>
          <div class="step-content">
            <h4>Step 2: New Contact Verification</h4>
            <p id="step2Message">Verify your new contact information</p>
            <input type="text" id="step2Code" class="otp-input" maxlength="6" placeholder="000000" disabled>
            <button class="btn btn-primary btn-sm" onclick="verifyStep2()" disabled>Verify</button>
          </div>
          <div class="step-status" id="step2Status">
            <i class="bi bi-lock"></i>
          </div>
        </div>
      </div>
      
      <div class="two-step-actions">
        <button class="btn btn-secondary" onclick="closeTwoStepModal()">Cancel</button>
        <button class="btn btn-success" onclick="completeTwoStepVerification()" id="completeBtn" disabled>
          <i class="bi bi-check-circle"></i>
          Complete Verification
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Password Change Method Selection Modal -->
<div id="passwordMethodModal" class="otp-modal" style="display: none;">
  <div class="otp-modal-content">
    <div class="otp-header">
      <h3>Choose Verification Method</h3>
      <button class="otp-close" onclick="closePasswordMethodModal()">&times;</button>
    </div>
    <div class="otp-body">
      <div class="method-selection">
        <div class="method-option" onclick="selectPasswordMethod('email')">
          <div class="method-icon">
            <i class="bi bi-envelope-fill"></i>
          </div>
          <div class="method-info">
            <h4>Email Verification</h4>
            <p>Send code to <?= substr($user['email'], 0, 3) ?>****@****.com</p>
          </div>
          <div class="method-check">
            <i class="bi bi-chevron-right"></i>
          </div>
        </div>
        
        <div class="method-option" onclick="selectPasswordMethod('sms')">
          <div class="method-icon">
            <i class="bi bi-phone-fill"></i>
          </div>
          <div class="method-info">
            <h4>SMS Verification</h4>
            <p>Send code to <?= $user['phone']['country_code'] ?> ****<?= substr($user['phone']['number'], -4) ?></p>
          </div>
          <div class="method-check">
            <i class="bi bi-chevron-right"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* OTP Modal Styles */
.otp-modal {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 100000;
  animation: fadeIn 0.3s ease;
}

.otp-modal-content {
  background: white;
  border-radius: 20px;
  max-width: 500px;
  width: 90%;
  max-height: 90vh;
  overflow-y: auto;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  animation: slideInUp 0.3s ease;
}

.otp-header {
  background: linear-gradient(135deg, var(--dark-brown) 0%, var(--bronze) 100%);
  color: white;
  padding: 1.5rem 2rem;
  border-radius: 20px 20px 0 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.otp-header h3 {
  margin: 0;
  font-family: 'Playfair Display', serif;
  font-size: 1.5rem;
}

.otp-close {
  background: none;
  border: none;
  color: white;
  font-size: 1.8rem;
  cursor: pointer;
  line-height: 1;
  opacity: 0.8;
  transition: opacity 0.3s;
}

.otp-close:hover {
  opacity: 1;
}

.otp-body {
  padding: 2rem;
}

.otp-message {
  text-align: center;
  margin-bottom: 2rem;
  padding: 1rem;
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.1) 0%, rgba(245, 230, 211, 0.3) 100%);
  border-radius: 12px;
  border-left: 4px solid var(--gold);
}

.otp-input-group {
  margin-bottom: 2rem;
}

.otp-label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 600;
  color: var(--dark-brown);
}

.otp-input {
  width: 100%;
  padding: 1rem;
  border: 2px solid #e9ecef;
  border-radius: 12px;
  font-size: 1.5rem;
  text-align: center;
  letter-spacing: 0.5rem;
  font-family: 'Courier New', monospace;
  transition: var(--transition-smooth);
}

.otp-input:focus {
  outline: none;
  border-color: var(--gold);
  box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.1);
}

.otp-help {
  font-size: 0.9rem;
  color: var(--gray);
  text-align: center;
  margin-top: 0.5rem;
}

.otp-timer {
  text-align: center;
  margin-bottom: 2rem;
  padding: 1rem;
  background: var(--beige);
  border-radius: 8px;
  font-size: 0.9rem;
  color: var(--dark-brown);
}

.otp-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
}

/* Two-Step Verification Styles */
.verification-steps {
  margin-bottom: 2rem;
}

.step-item {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.5rem;
  border: 2px solid #e9ecef;
  border-radius: 12px;
  margin-bottom: 1rem;
  transition: var(--transition-smooth);
}

.step-item.active {
  border-color: var(--gold);
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.05) 0%, rgba(245, 230, 211, 0.1) 100%);
}

.step-item.completed {
  border-color: var(--success);
  background: linear-gradient(135deg, rgba(40, 167, 69, 0.05) 0%, rgba(40, 167, 69, 0.1) 100%);
}

.step-icon {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: var(--beige);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  color: var(--dark-brown);
}

.step-item.active .step-icon {
  background: var(--gold);
  color: white;
}

.step-item.completed .step-icon {
  background: var(--success);
  color: white;
}

.step-content {
  flex: 1;
}

.step-content h4 {
  margin: 0 0 0.5rem 0;
  color: var(--dark-brown);
  font-size: 1.1rem;
}

.step-content p {
  margin: 0 0 1rem 0;
  color: var(--gray);
  font-size: 0.9rem;
}

.step-content .otp-input {
  margin-bottom: 1rem;
  font-size: 1.2rem;
}

.step-status {
  font-size: 1.5rem;
  color: var(--gray);
}

.step-item.active .step-status {
  color: var(--gold);
}

.step-item.completed .step-status {
  color: var(--success);
}

.step-divider {
  height: 2px;
  background: linear-gradient(90deg, transparent 0%, var(--gold) 50%, transparent 100%);
  margin: 1rem 0;
}

.two-step-actions {
  display: flex;
  gap: 1rem;
  justify-content: center;
}

/* Method Selection Styles */
.method-selection {
  display: flex;
  flex-direction: column;
  gap: 1rem;
}

.method-option {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1.5rem;
  border: 2px solid #e9ecef;
  border-radius: 12px;
  cursor: pointer;
  transition: var(--transition-smooth);
}

.method-option:hover {
  border-color: var(--gold);
  background: linear-gradient(135deg, rgba(212, 166, 66, 0.05) 0%, rgba(245, 230, 211, 0.1) 100%);
}

.method-icon {
  width: 50px;
  height: 50px;
  border-radius: 50%;
  background: var(--beige);
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 1.3rem;
  color: var(--dark-brown);
}

.method-info {
  flex: 1;
}

.method-info h4 {
  margin: 0 0 0.5rem 0;
  color: var(--dark-brown);
}

.method-info p {
  margin: 0;
  color: var(--gray);
  font-size: 0.9rem;
}

.method-check {
  font-size: 1.2rem;
  color: var(--gray);
}

/* Animations */
@keyframes fadeIn {
  from { opacity: 0; }
  to { opacity: 1; }
}

@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Mobile Responsive */
@media (max-width: 768px) {
  .otp-modal-content {
    margin: 1rem;
    width: calc(100% - 2rem);
  }
  
  .otp-header {
    padding: 1rem 1.5rem;
  }
  
  .otp-body {
    padding: 1.5rem;
  }
  
  .otp-actions {
    flex-direction: column;
  }
  
  .two-step-actions {
    flex-direction: column;
  }
  
  .step-item {
    flex-direction: column;
    text-align: center;
  }
  
  .method-selection {
    gap: 0.5rem;
  }
  
  .method-option {
    padding: 1rem;
  }
}
</style>

<script>
// Settings page functionality
document.addEventListener('DOMContentLoaded', function() {
  const navLinks = document.querySelectorAll('.nav-link');
  const sections = document.querySelectorAll('.settings-section');
  
  // Navigation handling
  navLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      
      // Update active nav link
      navLinks.forEach(l => l.classList.remove('active'));
      this.classList.add('active');
      
      // Show corresponding section
      const targetSection = this.dataset.section;
      sections.forEach(section => {
        if (section.id === targetSection) {
          section.classList.add('visible');
          section.style.display = 'block';
        } else {
          section.classList.remove('visible');
          section.style.display = 'none';
        }
      });
    });
  });
  
  // Profile picture upload
  document.getElementById('avatarUpload').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = function(e) {
        document.getElementById('currentAvatar').src = e.target.result;
        showNotification('Profile picture updated successfully!', 'success');
      };
      reader.readAsDataURL(file);
    }
  });
  
  // Remove avatar
  document.getElementById('removeAvatar').addEventListener('click', function() {
    const defaultAvatar = 'https://ui-avatars.com/api/?name=User&size=200&background=D4A642&color=4B2E1A&bold=true';
    document.getElementById('currentAvatar').src = defaultAvatar;
    showNotification('Profile picture removed', 'info');
  });
  
  // Profile form submission
  document.getElementById('profileForm').addEventListener('submit', function(e) {
    e.preventDefault();
    showNotification('Profile updated successfully!', 'success');
  });
  
  // Email form submission
  document.getElementById('emailForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const newEmail = document.getElementById('newEmail').value;
    if (newEmail) {
      startEmailChangeProcess(newEmail);
    }
  });
  
  // Password form submission
  document.getElementById('passwordForm').addEventListener('submit', function(e) {
    e.preventDefault();
    startPasswordChangeProcess();
  });
  
  // Two-factor authentication toggle
  document.getElementById('tfaToggle').addEventListener('change', function() {
    if (this.checked) {
      showNotification('Two-factor authentication enabled!', 'success');
    } else {
      showNotification('Two-factor authentication disabled', 'warning');
    }
  });
  
  // Delete account
  document.getElementById('deleteAccountBtn').addEventListener('click', function() {
    if (confirm('Are you sure you want to delete your account? This action cannot be undone.')) {
      showNotification('Account deletion request submitted. You will receive an email with further instructions.', 'warning');
    }
  });
  
  // Toggle switches
  document.querySelectorAll('.toggle-switch input').forEach(toggle => {
    toggle.addEventListener('change', function() {
      // Auto-save preferences
      setTimeout(() => {
        showNotification('Settings saved automatically', 'success');
      }, 500);
    });
  });
  
  // Initialize section visibility
  sections.forEach(section => {
    if (!section.classList.contains('visible')) {
      section.style.display = 'none';
    }
  });
  
  // Animate sections on scroll
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, { threshold: 0.1 });
  
  sections.forEach(section => {
    observer.observe(section);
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

// OTP Verification System
let currentOtpProcess = null;
let otpTimer = null;
let twoStepData = {};

// Email Change Process
function startEmailChangeProcess(newEmail) {
  // Show OTP modal for current email verification (with send button)
  showOtpModal(
    'Verify Current Email', 
    'Click "Send Code" to receive an OTP on your current email address to verify your identity.',
    true // Show send button
  );
  
  // Set the verification function and data
  window.currentOTPCallback = function(otp) {
    return verifyCurrentEmailForChange(otp, newEmail);
  };
  window.currentVerificationMethod = 'email';
  window.newEmailData = newEmail;
}

function verifyCurrentEmailForChange(otp, newEmail) {
  console.log(`Verifying current email OTP: ${otp} for email change to: ${newEmail}`);
  
  // Simulate OTP verification
  if (otp === '123456') {
    closeOtpModal();
    
    // Show new email verification
    setTimeout(() => {
      showOtpModal(
        'Verify New Email', 
        `Click "Send Code" to receive an OTP on ${newEmail} to complete the email change.`,
        true // Show send button
      );
      
      // Set verification for new email
      window.currentOTPCallback = function(otp) {
        return completeEmailChange(otp, newEmail);
      };
      window.currentVerificationMethod = 'new-email';
      window.newEmailData = newEmail;
    }, 500);
    
    return true;
  } else {
    return false;
  }
}

function completeEmailChange(otp, newEmail) {
  console.log(`Verifying new email OTP: ${otp} for ${newEmail}`);
  
  // Simulate OTP verification
  if (otp === '123456') {
    console.log('Email address changed successfully!');
    
    // Update the UI with new email
    document.getElementById('email').value = newEmail;
    
    closeOtpModal();
    setTimeout(() => {
      showNotification('Email address updated successfully!', 'success');
    }, 500);
    
    return true;
  } else {
    return false;
  }
}

// Phone Change Process (improved security flow)
function startPhoneChangeProcess() {
  showPhoneMethodModal();
}

function showPhoneMethodModal() {
  document.getElementById('passwordMethodModal').style.display = 'flex';
  
  // Update the modal content for phone change
  const modalContent = document.querySelector('#passwordMethodModal .otp-modal-content');
  modalContent.innerHTML = `
    <div class="otp-header">
      <h3>Verify Current Identity</h3>
      <button class="otp-close" onclick="closePasswordMethodModal()">&times;</button>
    </div>
    <div class="otp-body">
      <p style="margin-bottom: 1.5rem; color: var(--text-secondary);">
        To change your phone number, first verify your current identity using one of these methods:
      </p>
      <div class="method-selection">
        <div class="method-option" onclick="processPhoneChangeMethod('email')">
          <div class="method-icon">
            <i class="bi bi-envelope-fill"></i>
          </div>
          <div class="method-info">
            <h4>Email Verification</h4>
            <p>Send code to <?= substr($user['email'], 0, 3) ?>****@****.com</p>
          </div>
          <div class="method-check">
            <i class="bi bi-chevron-right"></i>
          </div>
        </div>
        
        <div class="method-option" onclick="processPhoneChangeMethod('sms')">
          <div class="method-icon">
            <i class="bi bi-phone-fill"></i>
          </div>
          <div class="method-info">
            <h4>SMS Verification</h4>
            <p>Send code to <?= $user['phone']['country_code'] ?> ****<?= substr($user['phone']['number'], -4) ?></p>
          </div>
          <div class="method-check">
            <i class="bi bi-chevron-right"></i>
          </div>
        </div>
      </div>
    </div>
  `;
}

function processPhoneChangeMethod(method) {
  closePasswordMethodModal();
  
  if (method === 'email') {
    // Show OTP modal for current email verification (with send button)
    showOtpModal(
      'Verify with Current Email', 
      'Click "Send Code" to receive an OTP on your current email address to verify your identity.',
      true // Show send button
    );
    
    // Set the verification function and method
    window.currentOTPCallback = function(otp) {
      return verifyCurrentIdentityForPhone(otp, method);
    };
    window.currentVerificationMethod = method;
    
  } else if (method === 'sms') {
    // Show OTP modal for current phone verification (with send button)
    showOtpModal(
      'Verify with Current Phone', 
      'Click "Send Code" to receive an OTP on your current phone number to verify your identity.',
      true // Show send button
    );
    
    // Set the verification function and method
    window.currentOTPCallback = function(otp) {
      return verifyCurrentIdentityForPhone(otp, method);
    };
    window.currentVerificationMethod = method;
  }
}

// Function to send initial OTP when user clicks "Send Code"
function sendInitialOTP() {
  const method = window.currentVerificationMethod;
  
  if (method === 'email') {
    console.log('Sending OTP to current email for verification...');
    
    // Update message to show code was sent
    document.getElementById('otpMessage').innerHTML = 
      '<i class="bi bi-check-circle" style="color: var(--success);"></i> An OTP has been sent to your current email address. Enter it to verify your identity.';
    
  } else if (method === 'sms') {
    console.log('Sending OTP to current phone for verification...');
    
    // Update message to show code was sent
    document.getElementById('otpMessage').innerHTML = 
      '<i class="bi bi-check-circle" style="color: var(--success);"></i> An OTP has been sent to your current phone number. Enter it to verify your identity.';
      
  } else if (method === 'new-phone') {
    const phoneData = window.newPhoneData;
    console.log(`Sending OTP to new phone: ${phoneData.fullPhone}`);
    
    // Update message to show code was sent
    document.getElementById('otpMessage').innerHTML = 
      `<i class="bi bi-check-circle" style="color: var(--success);"></i> An OTP has been sent to ${phoneData.fullPhone}. Enter it to complete the phone number change.`;
      
  } else if (method === 'new-email') {
    const newEmail = window.newEmailData;
    console.log(`Sending OTP to new email: ${newEmail}`);
    
    // Update message to show code was sent
    document.getElementById('otpMessage').innerHTML = 
      `<i class="bi bi-check-circle" style="color: var(--success);"></i> An OTP has been sent to ${newEmail}. Enter it to complete the email change.`;
      
  } else if (method === 'password-email') {
    console.log('Sending password verification OTP to email...');
    
    // Update message to show code was sent
    document.getElementById('otpMessage').innerHTML = 
      '<i class="bi bi-check-circle" style="color: var(--success);"></i> A 6-digit code has been sent to your email address. Enter it to verify password change.';
      
  } else if (method === 'password-sms') {
    console.log('Sending password verification OTP to phone...');
    
    // Update message to show code was sent
    document.getElementById('otpMessage').innerHTML = 
      '<i class="bi bi-check-circle" style="color: var(--success);"></i> A 6-digit code has been sent to your phone number. Enter it to verify password change.';
  }
  
  // Enable input and verify button
  const otpInput = document.getElementById('otpCode');
  const verifyBtn = document.getElementById('verifyBtn');
  const resendBtn = document.getElementById('resendBtn');
  
  otpInput.disabled = false;
  otpInput.placeholder = '000000';
  verifyBtn.disabled = false;
  
  // Change to resend mode
  resendBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Resend Code';
  resendBtn.disabled = true;
  resendBtn.onclick = function() { resendOtp(); };
  
  // Start timer
  startOtpTimer();
  
  // Focus on input
  setTimeout(() => {
    otpInput.focus();
  }, 100);
}

function verifyCurrentIdentityForPhone(otp, method) {
  console.log(`Verifying current identity OTP: ${otp} via ${method}`);
  
  // Simulate OTP verification
  if (otp === '123456') {
    closeOtpModal();
    
    // Show new phone number input
    setTimeout(() => {
      showNewPhoneInputModal();
    }, 500);
    
    return true;
  } else {
    // The OTP modal will handle showing the error
    return false;
  }
}

function showNewPhoneInputModal() {
  const modal = document.getElementById('otpModal');
  const modalContent = modal.querySelector('.otp-modal-content');
  
  modalContent.innerHTML = `
    <div class="otp-header">
      <h3>
        <i class="bi bi-phone-vibrate" style="color: var(--primary); margin-right: 0.5rem;"></i>
        Enter New Phone Number
      </h3>
      <button class="otp-close" onclick="closeOtpModal()">&times;</button>
    </div>
    <div class="otp-body">
      <p style="margin-bottom: 1.5rem; color: var(--text-secondary);">
        Enter your new phone number. We'll send an OTP to verify it.
      </p>
      
      <div class="form-group" style="margin-bottom: 1rem;">
        <label for="newCountryCode" class="form-label">Country</label>
        <select id="newCountryCode" name="newCountryCode" class="form-input" required>
          <option value="">Select Country</option>
        </select>
      </div>
      
      <div class="form-group" style="margin-bottom: 1.5rem;">
        <label for="newPhoneNumber" class="form-label">Phone Number</label>
        <input type="tel" 
               id="newPhoneNumber" 
               class="form-input" 
               placeholder="Enter new phone number"
               pattern="^[0-9\\s\\-()]+$" 
               minlength="7" 
               maxlength="15" 
               required>
      </div>
      
      <div style="display: flex; gap: 1rem;">
        <button type="button" class="btn-cancel" onclick="closeOtpModal()" style="flex: 1;">
          Cancel
        </button>
        <button type="button" class="btn-verify" onclick="sendOTPToNewPhone()" style="flex: 1;">
          <i class="bi bi-send"></i>
          Send OTP
        </button>
      </div>
    </div>
  `;
  
  modal.style.display = 'flex';
  
  // Initialize Select2 for new country code
  setTimeout(() => {
    initializeCountrySelect('#newCountryCode');
  }, 100);
}

function sendOTPToNewPhone() {
  const countryCode = document.getElementById('newCountryCode').value;
  const phoneNumber = document.getElementById('newPhoneNumber').value.trim();
  
  if (!countryCode || !phoneNumber) {
    alert('Please select country and enter phone number');
    return;
  }
  
  if (phoneNumber.length < 7) {
    alert('Please enter a valid phone number');
    return;
  }
  
  const fullPhone = countryCode + phoneNumber;
  
  // Show OTP verification for new phone (with send button)
  showOtpModal(
    'Verify New Phone Number', 
    `Click "Send Code" to receive an OTP on ${fullPhone} to complete the phone number change.`,
    true // Show send button
  );
  
  // Set the verification function for the new phone
  window.currentOTPCallback = function(otp) {
    return completePhoneChange(otp, { countryCode, phoneNumber, fullPhone });
  };
  window.currentVerificationMethod = 'new-phone';
  window.newPhoneData = { countryCode, phoneNumber, fullPhone };
}

function completePhoneChange(otp, params) {
  console.log(`Verifying new phone OTP: ${otp} for ${params.fullPhone}`);
  
  // Simulate OTP verification
  if (otp === '123456') {
    console.log('Phone number changed successfully!');
    
    // Update the UI with new phone number
    document.getElementById('country-code').value = params.countryCode;
    document.getElementById('phone').value = params.phoneNumber;
    
    // Show success message
    closeOtpModal();
    setTimeout(() => {
      showNotification('Phone number updated successfully!', 'success');
    }, 500);
    
    return true;
  } else {
    // The OTP modal will handle showing the error
    return false;
  }
}

// Password Change Process
function startPasswordChangeProcess() {
  const newPassword = document.getElementById('newPassword').value;
  const confirmPassword = document.getElementById('confirmPassword').value;
  
  if (newPassword !== confirmPassword) {
    showNotification('Passwords do not match!', 'error');
    return;
  }
  
  if (newPassword.length < 8) {
    showNotification('Password must be at least 8 characters long!', 'error');
    return;
  }
  
  twoStepData = {
    type: 'password_change',
    newPassword: newPassword
  };
  
  showPasswordMethodModal();
}

// Password Method Selection
function selectPasswordMethod(method) {
  closePasswordMethodModal();
  
  if (method === 'email') {
    showOtpModal(
      'Email Verification', 
      'Click "Send Code" to receive a 6-digit code on your email address.',
      true // Show send button
    );
    
    window.currentOTPCallback = function(otp) {
      return verifyPasswordChangeOTP(otp, method);
    };
    window.currentVerificationMethod = 'password-' + method;
    
  } else if (method === 'sms') {
    showOtpModal(
      'SMS Verification', 
      'Click "Send Code" to receive a 6-digit code on your phone number.',
      true // Show send button
    );
    
    window.currentOTPCallback = function(otp) {
      return verifyPasswordChangeOTP(otp, method);
    };
    window.currentVerificationMethod = 'password-' + method;
  }
}

function verifyPasswordChangeOTP(otp, method) {
  console.log(`Verifying password change OTP: ${otp} via ${method}`);
  
  // Simulate OTP verification
  if (otp === '123456') {
    console.log('Password updated successfully!');
    
    closeOtpModal();
    setTimeout(() => {
      showNotification('Password updated successfully!', 'success');
    }, 500);
    
    return true;
  } else {
    return false;
  }
}

// OTP Modal Functions
function showOtpModal(title, message, showSendButton = false) {
  document.getElementById('otpTitle').textContent = title;
  document.getElementById('otpMessage').innerHTML = `<i class="bi bi-info-circle"></i> ${message}`;
  document.getElementById('otpCode').value = '';
  
  const resendBtn = document.getElementById('resendBtn');
  const otpInput = document.getElementById('otpCode');
  const verifyBtn = document.getElementById('verifyBtn');
  
  if (showSendButton) {
    // Show "Send Code" initially
    resendBtn.innerHTML = '<i class="bi bi-send"></i> Send Code';
    resendBtn.disabled = false;
    resendBtn.onclick = function() { sendInitialOTP(); };
    
    // Disable input and verify button until code is sent
    otpInput.disabled = true;
    otpInput.placeholder = 'Click "Send Code" first';
    verifyBtn.disabled = true;
    
    // Don't start timer yet
  } else {
    // Normal resend mode
    resendBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Resend Code';
    resendBtn.disabled = true;
    resendBtn.onclick = function() { resendOtp(); };
    
    // Enable input and verify button
    otpInput.disabled = false;
    otpInput.placeholder = '000000';
    verifyBtn.disabled = false;
    
    startOtpTimer();
  }
  
  document.getElementById('otpModal').style.display = 'flex';
  
  // Focus on input only if enabled
  if (!otpInput.disabled) {
    setTimeout(() => {
      otpInput.focus();
    }, 300);
  }
}

function closeOtpModal() {
  document.getElementById('otpModal').style.display = 'none';
  clearInterval(otpTimer);
}

function showTwoStepModal() {
  document.getElementById('twoStepModal').style.display = 'flex';
  
  // Update messages based on type
  if (twoStepData.type === 'email_change') {
    document.getElementById('step1Message').textContent = `Code sent to ${twoStepData.currentEmail}`;
    document.getElementById('step2Message').textContent = `Code will be sent to ${twoStepData.newEmail}`;
    document.querySelector('#step2 .step-icon i').className = 'bi bi-envelope';
  } else if (twoStepData.type === 'phone_change') {
    document.getElementById('step1Message').textContent = `Code sent to ${twoStepData.currentEmail}`;
    document.getElementById('step2Message').textContent = `Code will be sent to ${twoStepData.newCountryCode} ${twoStepData.newPhone}`;
    document.querySelector('#step2 .step-icon i').className = 'bi bi-phone';
  }
  
  // Activate step 1
  document.getElementById('step1').classList.add('active');
}

function closeTwoStepModal() {
  document.getElementById('twoStepModal').style.display = 'none';
}

function showPasswordMethodModal() {
  document.getElementById('passwordMethodModal').style.display = 'flex';
}

function closePasswordMethodModal() {
  document.getElementById('passwordMethodModal').style.display = 'none';
}

// OTP Timer
function startOtpTimer() {
  let timeLeft = 300; // 5 minutes
  const timerElement = document.getElementById('otpTimer');
  const resendBtn = document.getElementById('resendBtn');
  
  resendBtn.disabled = true;
  
  otpTimer = setInterval(() => {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    timerElement.innerHTML = `Code expires in: <strong>${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}</strong>`;
    
    if (timeLeft <= 0) {
      clearInterval(otpTimer);
      timerElement.innerHTML = '<span style="color: var(--danger);">Code expired</span>';
      resendBtn.disabled = false;
      resendBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Resend Code';
    }
    
    timeLeft--;
  }, 1000);
  
  // Enable resend after 60 seconds
  setTimeout(() => {
    if (timeLeft > 0) {
      resendBtn.disabled = false;
      resendBtn.innerHTML = '<i class="bi bi-arrow-clockwise"></i> Resend Code';
    }
  }, 60000);
}

// Step Verification Functions
function verifyStep1() {
  const code = document.getElementById('step1Code').value;
  if (!code || code.length !== 6) {
    showNotification('Please enter a valid 6-digit code', 'error');
    return;
  }
  
  // Simulate API call
  setTimeout(() => {
    const step1Element = document.getElementById('step1');
    step1Element.classList.remove('active');
    step1Element.classList.add('completed');
    step1Element.style.opacity = '0.7';
    
    document.getElementById('step1Status').innerHTML = '<i class="bi bi-check-circle"></i>';
    
    // Activate step 2
    const step2Element = document.getElementById('step2');
    step2Element.style.opacity = '1';
    step2Element.classList.add('active');
    
    // Enable step 2 inputs
    document.getElementById('step2Code').disabled = false;
    document.querySelector('#step2 button').disabled = false;
    
    twoStepData.step1Complete = true;
    
    // Send OTP for step 2
    if (twoStepData.type === 'email_change') {
      sendOtpToNewEmail();
    } else if (twoStepData.type === 'phone_change') {
      sendOtpToNewPhone();
    }
    
    showNotification('Step 1 verified! Check your new contact for the second code.', 'success');
  }, 1000);
}

function verifyStep2() {
  const code = document.getElementById('step2Code').value;
  if (!code || code.length !== 6) {
    showNotification('Please enter a valid 6-digit code', 'error');
    return;
  }
  
  // Simulate API call
  setTimeout(() => {
    const step2Element = document.getElementById('step2');
    step2Element.classList.remove('active');
    step2Element.classList.add('completed');
    
    document.getElementById('step2Status').innerHTML = '<i class="bi bi-check-circle"></i>';
    
    twoStepData.step2Complete = true;
    
    // Enable complete button
    document.getElementById('completeBtn').disabled = false;
    
    showNotification('Step 2 verified! You can now complete the process.', 'success');
  }, 1000);
}

function completeTwoStepVerification() {
  if (!twoStepData.step1Complete || !twoStepData.step2Complete) {
    showNotification('Please complete both verification steps', 'error');
    return;
  }
  
  // Simulate API call to update the information
  setTimeout(() => {
    if (twoStepData.type === 'email_change') {
      document.getElementById('currentEmail').value = twoStepData.newEmail;
      showNotification('Email address updated successfully!', 'success');
    } else if (twoStepData.type === 'phone_change') {
      showNotification('Phone number updated successfully!', 'success');
    }
    
    closeTwoStepModal();
    document.getElementById('newEmail').value = '';
  }, 1000);
}

// OTP Verification
function verifyOtp() {
  const code = document.getElementById('otpCode').value;
  if (!code || code.length !== 6) {
    showNotification('Please enter a valid 6-digit code', 'error');
    return;
  }
  
  // Simulate API verification
  setTimeout(() => {
    if (currentOtpProcess && currentOtpProcess.type === 'password_verification') {
      showNotification('Password updated successfully!', 'success');
      document.getElementById('passwordForm').reset();
    }
    
    closeOtpModal();
    currentOtpProcess = null;
  }, 1000);
}

function resendOtp() {
  if (currentOtpProcess) {
    if (currentOtpProcess.method === 'email') {
      sendOtpToEmail();
    } else if (currentOtpProcess.method === 'sms') {
      sendOtpToPhone();
    }
  }
  
  startOtpTimer();
  showNotification('New code sent!', 'info');
}

// Simulate OTP sending functions
function sendOtpToCurrentEmail() {
  console.log('Sending OTP to current email:', twoStepData.currentEmail);
  // In real implementation, make API call to backend
}

function sendOtpToNewEmail() {
  console.log('Sending OTP to new email:', twoStepData.newEmail);
  // In real implementation, make API call to backend
}

function sendOtpToNewPhone() {
  console.log('Sending OTP to new phone:', twoStepData.newCountryCode, twoStepData.newPhone);
  // In real implementation, make API call to backend
}

function sendOtpToEmail() {
  console.log('Sending OTP to email for password change');
  // In real implementation, make API call to backend
}

function sendOtpToPhone() {
  console.log('Sending OTP to phone for password change');
  // In real implementation, make API call to backend
}

// Handle Enter key in OTP inputs
document.addEventListener('keydown', function(e) {
  if (e.key === 'Enter') {
    if (e.target.id === 'otpCode') {
      verifyOtp();
    } else if (e.target.id === 'step1Code') {
      verifyStep1();
    } else if (e.target.id === 'step2Code') {
      verifyStep2();
    }
  }
});

// Auto-format OTP inputs
document.addEventListener('input', function(e) {
  if (e.target.classList.contains('otp-input')) {
    e.target.value = e.target.value.replace(/\D/g, '');
  }
});
</script>

<!-- jQuery and Select2 for country code dropdown -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
// Phone number country code functionality
$(document).ready(function() {
  const countrySelect = $('#country-code');
  
  // Detect mobile device
  const isMobile = window.innerWidth <= 768 || /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
  
  // Load country data
  fetch('assets/data/country-codes.json')
    .then(response => response.json())
    .then(countries => {
      // Sort countries by name
      countries.sort((a, b) => a.name.localeCompare(b.name));
      
      // Add options to select
      countrySelect.empty().append('<option value="">Select Country</option>');
      
      countries.forEach(country => {
        const option = new Option('', country.dialCode);
        option.dataset.code = country.code;
        option.dataset.name = country.name;
        countrySelect.append(option);
      });
      
      // Set current user's country code
      const userCountryCode = '<?= htmlspecialchars($user['phone']['country_code']) ?>';
      if (userCountryCode) {
        countrySelect.val(userCountryCode);
      }
      
      // Initialize Select2
      const select2Config = {
        templateResult: formatCountryOption,
        templateSelection: formatCountrySelection,
        dropdownParent: $('body'),
        placeholder: 'Select your country',
        allowClear: true,
        matcher: matchCustom,
        width: '100%',
        theme: 'default',
        dropdownAutoWidth: false,
        closeOnSelect: true
      };
      
      // Mobile-specific adjustments
      if (isMobile) {
        select2Config.minimumResultsForSearch = 1; // Always show search on mobile
        select2Config.dropdownCssClass = 'mobile-dropdown';
      } else {
        select2Config.minimumResultsForSearch = 3;
      }
      
      countrySelect.select2(select2Config);

      // Custom matcher function for searching
      function matchCustom(params, data) {
        if ($.trim(params.term) === '') {
          return data;
        }

        if (typeof data.text === 'undefined') {
          return null;
        }

        const option = $(data.element);
        const countryName = option.data('name') || '';
        const countryCode = option.data('code') || '';
        const dialCode = data.id || '';

        const searchTerm = params.term.toLowerCase();
        const cleanSearchTerm = searchTerm.replace('+', '');

        if (countryName.toLowerCase().indexOf(searchTerm) > -1) {
          return data;
        }

        if (countryCode.toLowerCase().indexOf(searchTerm) > -1) {
          return data;
        }

        if (dialCode.replace('+', '').indexOf(cleanSearchTerm) > -1) {
          return data;
        }

        return null;
      }
      
      // Handle country selection
      countrySelect.on('change', function() {
        const selected = $(this).find(':selected');
        if (selected.val()) {
          const countryName = selected.data('name');
          $('#phone').attr('placeholder', `Enter phone number for ${countryName}`);
        } else {
          $('#phone').attr('placeholder', 'Enter phone number');
        }
      });
    })
    .catch(error => {
      console.error('Error loading country codes:', error);
      countrySelect.empty().append('<option value="">Error loading countries</option>');
    });
});

// Format country option in dropdown
function formatCountryOption(state) {
  if (!state.id) return state.text;
  
  const option = state.element;
  const countryCode = option.dataset.code.toLowerCase();
  const countryName = option.dataset.name;
  const flagUrl = `assets/data/svg/${countryCode}.svg`;
  
  return $(`
    <div class="country-option">
      <img src="${flagUrl}" class="country-flag" alt="${countryName} flag" onerror="this.style.display='none'"/>
      <span class="country-name">${countryName}</span>
      <span class="country-code">${state.id}</span>
    </div>
  `);
}

// Format selected country
function formatCountrySelection(state) {
  if (!state.id) return state.text;
  
  const option = state.element;
  const countryCode = option.dataset.code.toLowerCase();
  const countryName = option.dataset.name;
  const flagUrl = `assets/data/svg/${countryCode}.svg`;
  
  return $(`
    <span class="selected-country">
      <img src="${flagUrl}" class="country-flag" alt="${countryName} flag" onerror="this.style.display='none'"/>
      <span class="country-code">${state.id}</span>
    </span>
  `);
}
</script>

<?php include 'footer.php'; ?>
