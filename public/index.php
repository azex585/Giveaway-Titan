
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>GiveawaysTitan - Your Gateway to Exciting Giveaways</title>
  <meta name="description" content="Participate in exclusive giveaways by completing simple CPA offers. Win amazing prizes while discovering new products and services.">
  <meta name="keywords" content="giveaways, prizes, CPA offers, contests, rewards, free stuff">
  <link rel="shortcut icon" href="<?= htmlspecialchars($basePath) ?>assets/images/favicon.png" type="image/x-icon">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="shortcut icon" href="assets/brand images/favicon.png" type="image/x-icon">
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
      box-sizing: border-box;
    }

    body {
      font-family: 'Montserrat', sans-serif;
      margin: 0;
      padding: 0;
      background-color: var(--off-white);
      color: var(--text);
      line-height: 1.6;
      overflow-x: hidden;
    }

    /* =Header Styles */
    .site-header {
      background: linear-gradient(135deg, var(--dark-brown) 0%, var(--bronze) 100%);
      padding: 1rem 0;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      position: relative;
      overflow: hidden;
    }

    .site-header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(
        45deg,
        rgba(212, 166, 66, 0.1) 25%,
        transparent 25%,
        transparent 50%,
        rgba(212, 166, 66, 0.1) 50%,
        rgba(212, 166, 66, 0.1) 75%,
        transparent 75%,
        transparent
      );
      background-size: 20px 20px;
      animation: headerGlitter 3s linear infinite;
      opacity: 0.3;
      pointer-events: none;
    }

    .header-container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 2rem;
      position: relative;
      z-index: 2;
    }

    .header-brand {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 1rem;
      transition: var(--transition-smooth);
    }

    .header-brand:hover {
      transform: scale(1.02);
    }

    .brand-icon {
      height: 60px;
      width: auto;
      filter: drop-shadow(0 2px 0 rgba(255, 255, 255, 0.95)) 
              drop-shadow(0 0 12px rgba(255, 255, 255, 0.4));
      transition: var(--transition-smooth);
    }

    .brand-text {
      height: 40px;
      width: auto;
      filter: drop-shadow(0 2px 0 rgba(255, 255, 255, 0.95)) 
              drop-shadow(0 0 12px rgba(255, 255, 255, 0.4));
      transition: var(--transition-smooth);
    }

    .header-brand:hover .brand-icon,
    .header-brand:hover .brand-text {
      filter: drop-shadow(0 3px 0 rgba(255, 255, 255, 1)) 
              drop-shadow(0 0 16px rgba(255, 255, 255, 0.6));
    }

    @keyframes headerGlitter {
      0% { background-position: 0 0; }
      100% { background-position: 100px 100px; }
    }

    /* =Main Content and Container */
    .main-content { 
      padding: 0; 
      background-color: var(--off-white); 
    }
    
    .container { 
      max-width: 1200px; 
      margin: 0 auto; 
      padding: 0 2rem; 
    }

    /* =About (Hero) Section */
    .about-section { 
      text-align: center; 
      padding: 4rem 0 5rem; 
      background: var(--off-white); 
      border-bottom: 1px solid rgba(139,90,43,0.15); 
    }
    
    .section-divider { 
      height: 10px; 
      background: linear-gradient(90deg, var(--gold) 0%, var(--red) 50%, var(--gold) 100%); 
      opacity: 0.8; 
    }

    /* =Platform Logo */
    .platform-logo { 
      margin-bottom: 3rem; 
      display: flex; 
      flex-direction: column; 
      align-items: center; 
      gap: 1.5rem; 
    }
    
    .logo-icon, .logo-text { 
      width: auto; 
      transition: var(--transition-smooth); 
      user-select: none; 
      filter: drop-shadow(0 1px 0 rgba(255, 255, 255, 0.95)) 
              drop-shadow(0 0 8px rgba(255, 255, 255, 0.35)); 
    }
    
    .logo-icon { height: 130px; }
    .logo-text { height: 65px; }
    
    .platform-logo:hover .logo-icon, 
    .platform-logo:hover .logo-text { 
      transform: scale(1.05); 
      filter: drop-shadow(0 2px 0 rgba(255, 255, 255, 1)) 
              drop-shadow(0 0 12px rgba(255, 255, 255, 0.55)); 
    }

    /* =Generic Section Title (About) */
    .section-title { 
      font-family: 'Playfair Display', serif; 
      color: var(--dark-brown); 
      font-size: clamp(2rem, 5vw, 2.5rem);
      margin-bottom: 1.5rem; 
      position: relative; 
      display: inline-block; 
    }
    
    .section-title::after { 
      content: ''; 
      position: absolute; 
      bottom: -10px; 
      left: 50%; 
      transform: translateX(-50%); 
      width: 80px; 
      height: 3px; 
      background: var(--gold); 
    }
    
    .description-text { 
      color: var(--text); 
      font-size: clamp(1rem, 2.5vw, 1.1rem);
      line-height: 1.8; 
      max-width: 800px; 
      margin: 0 auto 1.25rem; 
    }

    /* =Rules Section - Premium Styling */
    .rules-section {
      padding: 5rem 0;
      background: var(--off-white);
      position: relative;
      overflow: hidden;
    }
    
    .rules-section::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 10px;
      background: linear-gradient(90deg, 
        var(--gold) 0%, 
        var(--red) 50%, 
        var(--gold) 100%);
      opacity: 0.8;
    }
    
    .rules-section .section-title {
      position: relative;
      display: inline-flex;
      align-items: center;
      gap: 1rem;
      font-size: clamp(2.2rem, 6vw, 2.8rem);
      color: var(--dark-brown);
      margin-bottom: 4rem;
      padding-bottom: 1rem;
    }
    
    .rules-section .section-title::after {
      content: "";
      position: absolute;
      bottom: 0;
      left: 50%;
      transform: translateX(-50%);
      width: 150px;
      height: 3px;
      background: linear-gradient(90deg, transparent 0%, var(--gold) 50%, transparent 100%);
    }
    
    .title-icon {
      display: flex;
      align-items: center;
      justify-content: center;
      width: clamp(60px, 8vw, 70px);
      height: clamp(60px, 8vw, 70px);
      background: linear-gradient(135deg, var(--gold) 0%, #e6b949 100%);
      color: white;
      border-radius: 50%;
      box-shadow: 0 5px 15px rgba(212, 166, 66, 0.4);
      animation: float 3s ease-in-out infinite;
      font-size: clamp(1.5rem, 3vw, 1.8rem);
    }
    
    .rules-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2rem;
      position: relative;
      z-index: 2;
    }
    
    .rule-card {
      background: white;
      border-radius: 16px;
      padding: 2rem;
      box-shadow: 0 10px 30px var(--shadow-light);
      transition: var(--transition-smooth);
      position: relative;
      overflow: hidden;
      border-top: 3px solid var(--gold);
      will-change: transform, box-shadow;
    }
    
    .rule-card::before {
      content: attr(data-step);
      position: absolute;
      top: 1rem;
      right: 1rem;
      font-size: 1.2rem;
      font-weight: 800;
      background: linear-gradient(135deg, #F7DFA4 0%, #E6B949 35%, #D4A642 65%, #B8892D 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      text-shadow: 0 1px 0 rgba(255, 255, 255, 0.6), 0 0 8px rgba(212, 166, 66, 0.4);
      opacity: 0.95;
      z-index: 0;
    }
    
    .rule-card:hover {
      transform: translateY(-10px);
      box-shadow: 0 15px 40px var(--shadow-medium);
    }
    
    .rule-icon {
      width: clamp(60px, 8vw, 70px);
      height: clamp(60px, 8vw, 70px);
      background: linear-gradient(135deg, var(--off-white) 0%, white 100%);
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 1.5rem;
      color: var(--gold);
      font-size: clamp(1.5rem, 3vw, 1.8rem);
      box-shadow: 0 5px 15px rgba(212, 166, 66, 0.2);
      transition: var(--transition-smooth);
    }
    
    .rule-card:hover .rule-icon {
      transform: scale(1.1);
      color: var(--red);
    }
    
    .rule-content h3 {
      color: var(--dark-brown);
      font-size: clamp(1.3rem, 3vw, 1.5rem);
      margin-bottom: 1rem;
      position: relative;
      display: inline-block;
    }
    
    .rule-content h3::after {
      content: "";
      position: absolute;
      bottom: -5px;
      left: 0;
      width: 40px;
      height: 2px;
      background: var(--gold);
      transition: width 0.3s ease;
    }
    
    .rule-card:hover .rule-content h3::after {
      width: 100%;
    }
    
    .rule-content p {
      color: var(--text);
      line-height: 1.7;
      margin-bottom: 1.25rem;
      font-size: clamp(0.95rem, 2.5vw, 1rem);
    }
    
    .rule-detail {
      display: flex;
      align-items: center;
      gap: 0.75rem;
      color: var(--bronze);
      font-size: clamp(0.9rem, 2.5vw, 0.95rem);
      margin-top: 1rem;
    }
    
    .rule-detail i {
      color: var(--gold);
    }
    
    .social-badges {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
      gap: 0.75rem;
      margin-top: 1rem;
    }
    
    .social-badge {
      display: flex;
      align-items: center;
      gap: 0.5rem;
      padding: 0.5rem 0.75rem;
      border-radius: 8px;
      font-size: clamp(0.8rem, 2.5vw, 0.85rem);
      background: rgba(139, 90, 43, 0.05);
      transition: var(--transition-smooth);
    }
    
    .social-badge:hover {
      transform: translateY(-2px);
      background: rgba(139, 90, 43, 0.1);
    }
    
    .social-badge.instagram { color: #E1306C; }
    .social-badge.tiktok { color: #000000; }
    .social-badge.twitter { color: #1DA1F2; }
    .social-badge.facebook { color: #1877F2; }
    
    .live-indicator {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      background: rgba(217, 79, 69, 0.1);
      color: var(--red);
      padding: 0.5rem 1rem;
      border-radius: 20px;
      margin-top: 1rem;
      font-weight: 600;
      position: relative;
      overflow: hidden;
    }
    
    .live-pulse {
      width: 10px;
      height: 10px;
      background: var(--red);
      border-radius: 50%;
      animation: pulse 1.5s infinite;
    }
    
    /* =Participate CTA Section */
    .participate-section { 
      padding: 5rem 0; 
      background-color: var(--off-white); 
      border-top: 1px solid rgba(139, 90, 43, 0.1); 
      text-align: center; 
    }
    
    .participate-section .section-title { 
      color: var(--bronze); 
      font-family: 'Playfair Display', serif; 
      font-size: clamp(2rem, 5vw, 2.5rem);
      margin-bottom: 1.5rem; 
      position: relative; 
      display: inline-block; 
    }
    
    .participate-section .section-title::after { 
      content: ''; 
      position: absolute; 
      bottom: -10px; 
      left: 50%; 
      transform: translateX(-50%); 
      width: 80px; 
      height: 3px; 
      background: var(--gold); 
    }
    
    .participate-section .description-text { 
      color: var(--text); 
      font-size: clamp(1rem, 2.5vw, 1.1rem);
      line-height: 1.8; 
      max-width: 700px; 
      margin: 0 auto 2rem; 
    }
    
    .participate-btn { 
      display: inline-block; 
      padding: clamp(1rem, 3vw, 1.25rem) clamp(2rem, 5vw, 3rem);
      background: linear-gradient(135deg, var(--gold) 0%, #e6b949 100%);
      color: var(--dark-brown); 
      font-weight: 700; 
      font-size: clamp(1.1rem, 3vw, 1.25rem);
      border-radius: 30px; 
      text-decoration: none; 
      transition: var(--transition-smooth);
      user-select: none;
      box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
    }
    
    .participate-btn:hover { 
      transform: translateY(-3px) scale(1.05);
      box-shadow: 0 8px 25px rgba(212, 166, 66, 0.4);
      color: var(--dark-brown);
      text-decoration: none;
    }

    /* =Subtle reveal animation */
    .reveal-on-scroll { 
      opacity: 0; 
      transform: translateY(30px); 
      transition: all 0.8s ease; 
    }
    
    .reveal-on-scroll.in-view { 
      opacity: 1; 
      transform: translateY(0); 
    }

    /* =Animations */
    @keyframes float {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-10px); }
    }
    
    @keyframes pulse {
      0% { transform: scale(1); opacity: 1; }
      50% { transform: scale(1.3); opacity: 0.7; }
      100% { transform: scale(1); opacity: 1; }
    }
    
    /* =Responsive Design */
    @media (max-width: 1200px) {
      .container { padding: 0 1.5rem; }
      .rules-grid { gap: 1.5rem; }
      .rule-card { padding: 1.5rem; }
    }
    
    @media (max-width: 992px) {
      .rules-grid { grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
      .rules-section { padding: 4rem 0; }
      .about-section { padding: 3rem 0 4rem; }
      .participate-section { padding: 4rem 0; }
    }
    
    @media (max-width: 768px) {
      .container { padding: 0 1rem; }
      .header-container { padding: 0 1rem; }
      
      .brand-icon { height: 50px; }
      .brand-text { height: 35px; }
      
      .logo-icon { height: 100px; }
      .logo-text { height: 50px; }
      
      .about-section { padding: 2rem 0 3rem; }
      .rules-section { padding: 3rem 0; }
      .participate-section { padding: 3rem 0; }
      
      .rules-section .section-title { 
        flex-direction: column; 
        gap: 0.75rem; 
      }
      
      .social-badges { 
        grid-template-columns: 1fr; 
      }
    }

    @media (max-width: 480px) {
      .container { padding: 0 0.75rem; }
      .header-container { padding: 0 0.75rem; }
      
      .brand-icon { height: 45px; }
      .brand-text { height: 30px; }
      
      .logo-icon { height: 80px; }
      .logo-text { height: 40px; }
      
      .rule-card { padding: 1.25rem; }
      .title-icon { 
        width: 50px; 
        height: 50px; 
        font-size: 1.2rem; 
      }
    }

    /* =Performance Optimizations */
    .rule-card,
    .platform-logo,
    .participate-btn {
      will-change: transform;
    }
    
    .title-icon,
    .live-pulse {
      will-change: transform, opacity;
    }
    
    /* =Accessibility Improvements */
    .participate-btn:focus,
    .social-badge:focus {
      outline: 2px solid var(--gold);
      outline-offset: 2px;
    }
    
    /* =Print Styles */
    @media print {
      .site-header,
      .participate-section,
      .section-divider {
        display: none;
      }
      
      .main-content {
        background: white;
        color: black;
      }
    }
  </style>
</head>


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
    }

    header {
      background: linear-gradient(135deg, var(--dark-brown) 0%, var(--bronze) 100%);
      background-color: #4B2E1A;
      padding: 3px 8%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      position: relative;
      overflow: hidden;
    }

    .logo-container {
      display: flex;
      align-items: center;
      gap: 15px;
      padding-left: 6px;
      padding-top: 0;
      opacity: 0;
      transform: translateY(-6px);
      animation: brandIntro 500ms ease-out forwards 120ms;
    }

    .brand-icon,
    .brand-text {
      display: block;
      height: 50px;
      width: auto;
      user-select: none;
      transition: transform 220ms ease, filter 220ms ease;
      will-change: transform, filter;
      filter: drop-shadow(0 1px 0 rgba(255, 255, 255, 0.95))
              drop-shadow(0 0 8px rgba(255, 255, 255, 0.35));
    }

    .logo-container:hover .brand-icon,
    .logo-container:hover .brand-text {
      transform: scale(1.08);
      filter: drop-shadow(0 2px 0 rgba(255, 255, 255, 1))
              drop-shadow(0 0 12px rgba(255, 255, 255, 0.55));
    }

    nav {
      padding-right: 6px;
      opacity: 0;
      transform: translateY(-6px);
      animation: brandIntro 520ms ease-out forwards 180ms;
    }

    .navbar-nav, nav ul {
      display: flex;
      gap: 25px;
      list-style: none;
      align-items: center;
    }

    .nav-item, nav ul li {
      position: relative;
    }

    .nav-link, nav ul li a {
      color: var(--beige);
      text-decoration: none;
      font-weight: 600;
      font-size: 1.1rem;
      transition: color 0.3s ease, transform 220ms ease;
      padding: 5px 0;
      user-select: none;
      display: inline-block;
      will-change: transform;
    }

    /* Color change on hover for header items */
    .nav-link:hover, nav ul li a:hover { color: var(--gold); transform: scale(1.08); }
    .nav-link:active { color: #ffd57a; }

    .nav-link::before, nav ul li a::before {
      content: '';
      position: absolute;
      width: 100%;
      height: 2px;
      bottom: 0;
      left: 0;
      background-color: var(--gold);
      visibility: hidden;
      transform: scaleX(0);
      transition: all 0.3s ease-in-out;
    }

    .nav-link:hover::before, nav ul li a:hover::before {
      visibility: visible;
      transform: scaleX(1);
    }

    /* Bootstrap hamburger button restyle */
    .navbar-toggler {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      padding: 8px;
      border: 1px solid rgba(255, 255, 255, 0.28);
      background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0.02));
      color: var(--beige);
      cursor: pointer;
      border-radius: 12px;
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.12), 0 6px 14px rgba(0,0,0,0.18);
      transition: transform 180ms ease, background-color 180ms ease, color 180ms ease, box-shadow 180ms ease, border-color 180ms ease;
    }

    .navbar-toggler:hover,
    .navbar-toggler:focus-visible {
      transform: scale(1.06);
      background: rgba(255,255,255,0.10);
      color: var(--gold);
      border-color: rgba(255, 255, 255, 0.45);
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.18), 0 10px 20px rgba(0,0,0,0.25), 0 0 0 3px rgba(212,166,66,0.20);
      outline: none;
    }

    .navbar-toggler:active { transform: scale(0.98); }

    /* Filled buttons: always visible, not just on hover */
    .nav-link.login-btn,
    .nav-link.signup-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      padding: 8px 20px;
      border-radius: 25px;
      transition: all 0.3s ease;
    }

    .nav-link.login-btn { background-color: var(--red); color: #fff; margin-left: 10px; }
    .nav-link.signup-btn { background-color: var(--gold); color: var(--dark-brown); }

    .nav-link.login-btn:hover {
      background-color: #c0392b;
      transform: scale(1.05);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    .nav-link.signup-btn { font-weight: 700; }

    .nav-link.signup-btn:hover {
      background-color: #e6b949;
      transform: scale(1.05);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    }

    /* Glitter animation for header (scoped name to avoid conflicts) */
    @keyframes headerGlitter {
      0% {
        background-position: 0 0;
      }
      100% {
        background-position: 100px 100px;
      }
    }

    header::before {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: linear-gradient(
        45deg,
        rgba(212, 166, 66, 0.1) 25%,
        transparent 25%,
        transparent 50%,
        rgba(212, 166, 66, 0.1) 50%,
        rgba(212, 166, 66, 0.1) 75%,
        transparent 75%,
        transparent
      );
      background-size: 20px 20px;
      animation: headerGlitter 3s linear infinite;
      opacity: 0.3;
      pointer-events: none;
      z-index: 0;
    }

    /* To make sure content is above glitter */
    header > * {
      position: relative;
      z-index: 1;
    }
    nav ul li a.login-btn::before,
    nav ul li a.signup-btn::before,
    .nav-link.login-btn::before,
    .nav-link.signup-btn::before {
    display: none;
}

    /* Intro animation for the brand */
    @keyframes brandIntro {
      0% { opacity: 0; transform: translateY(-6px); }
      100% { opacity: 1; transform: translateY(0); }
    }

    /* Responsive sizing */
    @media (max-width: 640px) {
      .brand-icon,
      .brand-text { height: 42px; }
    }

    /* Desktop spacing: pull items slightly in from edges */
    @media (min-width: 992px) {
      header { padding: 3px 6%; }
      .navbar-nav { gap: 28px; }
    }

    /* Touch devices: emulate hover with active/focus */
    @media (hover: none) {
      .nav-link:active, .nav-link:focus-visible,
      nav ul li a:active, nav ul li a:focus-visible {
        color: var(--gold);
        transform: scale(1.08);
      }

      .login-btn:active, .signup-btn:active {
        transform: scale(1.05);
      }
    }

    /* Ensure navbar toggler icon is visible on custom background */
    .navbar-dark .navbar-toggler-icon,
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba(245,230,211, 0.95)' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
  </style>
  <header class="navbar navbar-expand-lg">
    <div class="container">
      <div class="logo-container" aria-label="GiveawaysTitan brand">
  <img class="brand-icon" src="assets/brand images/icon.png" alt="GiveawaysTitan icon" />
  <img class="brand-text" src="assets/brand images/text.png" alt="GiveawaysTitan wordmark" />
      </div>

      <button class="navbar-toggler ms-2" type="button" data-bs-toggle="collapse" data-bs-target="#primary-navigation" aria-controls="primary-navigation" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <nav id="primary-navigation" class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link login-btn" href="login.php">Login</a></li>
          <li class="nav-item"><a class="nav-link signup-btn" href="signup.php">Sign Up</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="main-content">
    <!-- Logo and Description Section -->
    <section class="about-section">
      <div class="container">
        <div class="platform-logo reveal-on-scroll">
            <img src="assets/brand images/icon.png" alt="GiveawayTitan Icon" class="logo-icon">
            <img src="assets/brand images/text.png" alt="GiveawayTitan" class="logo-text">
        </div>
        
        <div class="platform-description reveal-on-scroll">
          <h1 class="section-title">Your Gateway to Exciting Giveaways</h1>
          <p class="description-text">
            GiveawayTitan is a premier platform where users can participate in exclusive giveaways by completing simple CPA offers. 
            We connect enthusiastic participants with brands looking to promote their products through rewarding experiences.
          </p>
          <p class="description-text">
            Our mission is to create a fair and transparent giveaway ecosystem where everyone has an equal chance to win amazing prizes 
            while discovering new products and services.
          </p>
        </div>
      </div>
      
    </section>

    <!-- How It Works Section -->
    <section class="rules-section">
      <div class="container">
        <h2 class="section-title reveal-on-scroll">
          <span class="title-icon"><i class="bi bi-trophy-fill"></i></span>
          How It Works
        </h2>
        
        <div class="rules-grid">
          <!-- Rule 1 -->
          <div class="rule-card reveal-on-scroll" data-step="1">
            <div class="rule-icon">
              <i class="bi bi-person-plus-fill"></i>
            </div>
            <div class="rule-content">
              <h3>Create Account</h3>
              <p>Register and verify your email/phone to activate your participant profile.</p>
              <div class="rule-detail">
                <i class="bi bi-check-circle-fill"></i>
                <span>Instant access to all giveaways</span>
              </div>
            </div>
          </div>
          
          <!-- Rule 2 -->
          <div class="rule-card reveal-on-scroll" data-step="2">
            <div class="rule-icon">
              <i class="bi bi-people-fill"></i>
            </div>
            <div class="rule-content">
              <h3>Follow Socials</h3>
              <p>Connect with us on at least 2 platforms:</p>
              <div class="social-badges">
                <span class="social-badge instagram">
                  <i class="bi bi-instagram"></i> @giveawaytitan
                </span>
                <span class="social-badge tiktok">
                  <i class="bi bi-tiktok"></i> @giveawaytitan
                </span>
                <span class="social-badge twitter">
                  <i class="bi bi-twitter-x"></i> @giveawaytitan
                </span>
                <span class="social-badge facebook">
                  <i class="bi bi-facebook"></i> @giveawaytitan
                </span>
              </div>
            </div>
          </div>
          
          <!-- Rule 3 -->
          <div class="rule-card reveal-on-scroll" data-step="3">
            <div class="rule-icon">
              <i class="bi bi-gift-fill"></i>
            </div>
            <div class="rule-content">
              <h3>Join & Complete</h3>
              <p>Select a giveaway and finish required offers. Higher value prizes may need more completions.</p>
              <div class="rule-detail">
                <i class="bi bi-arrow-repeat"></i>
                <span>Automatically entered upon completion</span>
              </div>
            </div>
          </div>
          
          <!-- Rule 4 -->
          <div class="rule-card reveal-on-scroll" data-step="4">
            <div class="rule-icon">
              <i class="bi bi-broadcast-pin"></i>
            </div>
            <div class="rule-content">
              <h3>Live Drawings</h3>
              <p>Winners selected by admins during transparent live streams on our platform.</p>
              <div class="live-indicator">
                <div class="live-pulse"></div>
                <span>Real-time verification</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <div class="section-divider"></div>

    <!-- Participate CTA Section -->
    <section class="participate-section">
      <div class="container text-center">
        <h2 class="section-title reveal-on-scroll">Ready to Join the Excitement?</h2>
        <p class="description-text reveal-on-scroll">
          Participate in our exclusive giveaways by completing simple CPA offers and get your chance to win amazing prizes!
        </p>
        <a href="<?= htmlspecialchars($guestBasePath) ?>giveaways.php" class="participate-btn reveal-on-scroll">
          <i class="bi bi-trophy"></i> Participate Now
        </a>
      </div>
    </section>

    <div class="section-divider"></div>
  </main>

  <?php include_once __DIR__ . '/footer.php'; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script>
    // Optimized reveal on scroll functionality
    const observerOptions = {
      threshold: 0.1,
      rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          observer.unobserve(entry.target); // Stop observing once revealed
        }
      });
    }, observerOptions);

    // Observe all reveal elements
    document.addEventListener('DOMContentLoaded', () => {
      const revealElements = document.querySelectorAll('.reveal-on-scroll');
      revealElements.forEach(el => observer.observe(el));
    });

    // Performance optimization: Throttle scroll events
    let ticking = false;
    function updateScroll() {
      ticking = false;
    }

    function requestTick() {
      if (!ticking) {
        requestAnimationFrame(updateScroll);
        ticking = true;
      }
    }

    // Add smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
      anchor.addEventListener('click', function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
          target.scrollIntoView({
            behavior: 'smooth',
            block: 'start'
          });
        }
      });
    });
  </script>
</body>
</html>
