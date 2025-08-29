<?php if (!isset($basePath)) { $basePath = '../'; } 
?>
    </main>
  </div>

  <footer class="site-footer">
  <div class="footer-wave"></div>
  
  <div class="container">
    <div class="footer-grid">
      <!-- Brand Column -->
      <div class="footer-brand">
        <div class="footer-logo">
          <img src="assets/brand images/icon.png" alt="GiveawayTitan" class="footer-icon">
          <img src="assets/brand images/text.png" alt="GiveawayTitan" class="footer-text">
        </div>
        <p class="footer-tagline">Your gateway to premium giveaways and exclusive rewards</p>
        
        <div class="social-links">
          <a href="#" class="social-link" aria-label="Instagram">
            <i class="bi bi-instagram"></i>
          </a>
          <a href="#" class="social-link" aria-label="Facebook">
            <i class="bi bi-facebook"></i>
          </a>
          <a href="#" class="social-link" aria-label="TikTok">
            <i class="bi bi-tiktok"></i>
          </a>
          <a href="#" class="social-link" aria-label="Twitter">
            <i class="bi bi-twitter-x"></i>
          </a>
        </div>
      </div>
      
      <!-- Quick Links -->
      <div class="footer-links">
        <h3 class="links-title">Quick Links</h3>
        <ul>
          <li><a href="#" class="footer-link">Home</a></li>
          <li><a href="#" class="footer-link">Current Giveaways</a></li>
          <li><a href="#" class="footer-link">Past Winners</a></li>
          <li><a href="#" class="footer-link">How It Works</a></li>
          <li><a href="#" class="footer-link">FAQ</a></li>
        </ul>
      </div>
      
      <!-- Legal Links -->
      <div class="footer-links">
        <h3 class="links-title">Legal</h3>
        <ul>
          <li><a href="#" class="footer-link">Terms of Service</a></li>
          <li><a href="#" class="footer-link">Privacy Policy</a></li>
          <li><a href="#" class="footer-link">Cookie Policy</a></li>
          <li><a href="#" class="footer-link">GDPR Compliance</a></li>
        </ul>
      </div>
      
      <!-- Newsletter -->
      <div class="footer-newsletter">
        <h3 class="links-title">Stay Updated</h3>
        <p>Subscribe to get notified about new giveaways</p>
        <form class="newsletter-form">
          <input type="email" placeholder="Your email address" required>
          <button type="submit" class="submit-btn">
            <span>Subscribe</span>
            <i class="bi bi-send-fill"></i>
          </button>
        </form>
      </div>
    </div>
    
    <div class="footer-bottom">
      <p class="copyright">&copy; <?= date('Y') ?> GiveawayTitan. All rights reserved.</p>
      <div class="payment-methods">
        <i class="bi bi-paypal"></i>
        <i class="bi bi-credit-card"></i>
        <i class="bi bi-currency-bitcoin"></i>
      </div>
    </div>
  </div>
</footer>

<style>
  /* CSS Variables for consistent theming */
  :root {
    --sidebar-width: 260px;
    --sidebar-collapsed: 80px;
    --dark-brown: #3a2415;
    --beige: #f5e6d3;
    --gold: #d4a642;
  }

  /* Footer Styles */
  .site-footer {
    position: relative;
    background: linear-gradient(to bottom, var(--dark-brown) 0%, #3a2415 100%);
    color: var(--beige);
    padding: 80px 0 30px;
    overflow: hidden;
    width: 100%;
    box-sizing: border-box;
    transition: margin-left 0.3s ease;
    z-index: 1;
    margin-left: var(--sidebar-width);
  }
  
  /* When sidebar is collapsed */
  body:has(#sidebar.collapsed) .site-footer {
    margin-left: var(--sidebar-collapsed);
  }
  
  .footer-wave {
    position: absolute;
    top: -50px;
    left: 0;
    width: 100%;
    height: 50px;
    background: url('data:image/svg+xml;utf8,<svg viewBox="0 0 1200 120" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none"><path d="M0,0V46.29c47.79,22.2,103.59,32.17,158,28,70.36-5.37,136.33-33.31,206.8-37.5C438.64,32.43,512.34,53.67,583,72.05c69.27,18,138.3,24.88,209.4,13.08,36.15-6,69.85-17.84,104.45-29.34C989.49,25,1113-14.29,1200,52.47V0Z" fill="%23f5e6d3" opacity=".25"/><path d="M0,0V15.81C13,36.92,27.64,56.86,47.69,72.05,99.41,111.27,165,111,224.58,91.58c31.15-10.15,60.09-26.07,89.67-39.8,40.92-19,84.73-46,130.83-49.67,36.26-2.85,70.9,9.42,98.6,31.56,31.77,25.39,62.32,62,103.63,73,40.44,10.79,81.35-6.69,119.13-24.28s75.16-39,116.92-43.05c59.73-5.85,113.28,22.88,168.9,38.84,30.2,8.66,59,6.17,87.09-7.5,22.43-10.89,48-26.93,60.65-49.24V0Z" fill="%23f5e6d3" opacity=".5"/><path d="M0,0V5.63C149.93,59,314.09,71.32,475.83,42.57c43-7.64,84.23-20.12,127.61-26.46,59-8.63,112.48,12.24,165.56,35.4C827.93,77.22,886,95.24,951.2,90c86.53-7,172.46-45.71,248.8-84.81V0Z" fill="%23f5e6d3"/></svg>');
    background-size: cover;
    animation: waveAnimation 8s linear infinite;
  }
  
  .site-footer .container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
    position: relative;
    z-index: 2;
  }
  
  .footer-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: clamp(20px, 4vw, 40px);
    margin-bottom: clamp(30px, 5vw, 50px);
  }
  
  .footer-brand {
    display: flex;
    flex-direction: column;
    gap: clamp(15px, 3vw, 20px);
  }
  
  .footer-logo {
    display: flex;
    flex-direction: row;
    align-items: center;
    gap: 16px;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }
  
  .footer-icon {
    height: clamp(55px, 8vw, 80px);
    width: auto;
    filter: drop-shadow(0 2px 0 rgba(255, 255, 255, 0.95))
            drop-shadow(0 0 12px rgba(255, 255, 255, 0.4));
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }
  
  .footer-text {
    height: clamp(28px, 4vw, 40px);
    width: auto;
    filter: drop-shadow(0 2px 0 rgba(255, 255, 255, 0.95))
            drop-shadow(0 0 12px rgba(255, 255, 255, 0.4));
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }
  
  .footer-logo:hover .footer-icon,
  .footer-logo:hover .footer-text {
    transform: scale(1.08);
    filter: drop-shadow(0 3px 0 rgba(255, 255, 255, 1))
            drop-shadow(0 0 16px rgba(255, 255, 255, 0.6));
  }
  
  .footer-tagline {
    font-size: 0.95rem;
    line-height: 1.6;
    opacity: 0.8;
    max-width: 280px;
  }
  
  .social-links {
    display: flex;
    gap: 15px;
  }
  
  .social-link {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    color: var(--beige);
    font-size: 1.2rem;
    transition: all 0.3s ease;
  }
  
  .social-link:hover {
    background: var(--gold);
    color: var(--dark-brown);
    transform: translateY(-3px) rotate(5deg);
  }
  
  .links-title {
    color: var(--gold);
    font-size: clamp(1.1rem, 2vw, 1.3rem);
    margin-bottom: clamp(15px, 3vw, 20px);
    position: relative;
    padding-bottom: 10px;
  }
  
  .links-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 40px;
    height: 2px;
    background: var(--gold);
  }
  
  .footer-links ul {
    list-style: none;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }
  
  .footer-link {
    color: var(--beige);
    text-decoration: none;
    font-size: 0.95rem;
    opacity: 0.8;
    transition: all 0.3s ease;
    position: relative;
    padding-left: 15px;
  }
  
  .footer-link::before {
    content: '»';
    position: absolute;
    left: 0;
    color: var(--gold);
    opacity: 0;
    transition: all 0.3s ease;
  }
  
  .footer-link:hover {
    opacity: 1;
    padding-left: 20px;
    color: var(--gold);
  }
  
  .footer-link:hover::before {
    opacity: 1;
    left: 5px;
  }
  
  .footer-newsletter p {
    font-size: 0.95rem;
    opacity: 0.8;
    margin-bottom: 20px;
    line-height: 1.6;
  }
  
  .newsletter-form {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  
  .newsletter-form input {
    padding: 12px 15px;
    border: none;
    border-radius: 6px;
    background: rgba(255, 255, 255, 0.1);
    color: white;
    font-size: 0.9rem;
  }
  
  .newsletter-form input::placeholder {
    color: rgba(255, 255, 255, 0.6);
  }
  
  .newsletter-form input:focus {
    outline: 2px solid var(--gold);
    background: rgba(255, 255, 255, 0.2);
  }
  
  .submit-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 12px 20px;
    background: linear-gradient(to right, var(--gold) 0%, #e6b949 100%);
    color: var(--dark-brown);
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
  }
  
  .submit-btn i {
    transition: all 0.3s ease;
  }
  
  .submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(212, 166, 66, 0.4);
  }
  
  .submit-btn:hover i {
    transform: translateX(5px);
  }
  
  .footer-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-top: 30px;
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    position: relative;
  }
  
  .footer-bottom::before {
    content: '';
    position: absolute;
    top: 0;
    left: 5px;
    right: 5px;
    height: 1px;
    background: rgba(255, 255, 255, 0.15);
  }
  
  .copyright {
    font-size: 0.85rem;
    opacity: 0.7;
  }
  
  .payment-methods {
    display: flex;
    gap: 15px;
    font-size: 1.3rem;
    color: rgba(255, 255, 255, 0.7);
  }
  
  .payment-methods i {
    transition: all 0.3s ease;
  }
  
  .payment-methods i:hover {
    color: var(--gold);
    transform: translateY(-3px);
  }
  
  /* Animations */
  @keyframes waveAnimation {
    0% { background-position-x: 0; }
    100% { background-position-x: 1200px; }
  }
  
  /* Responsive adjustments */
  @media (max-width: 992px) {
    .site-footer {
      margin-left: 0 !important;
      width: 100% !important;
    }
  }

  @media (max-width: 768px) {
    .site-footer {
      padding: clamp(50px, 8vw, 70px) 0 clamp(25px, 4vw, 35px);
    }
    
    .footer-grid {
      grid-template-columns: repeat(2, 1fr);
      gap: clamp(25px, 5vw, 35px);
      margin-bottom: clamp(25px, 4vw, 35px);
    }

    .footer-brand {
      grid-column: 1 / -1;
      text-align: center;
      margin-bottom: 20px;
    }
    
    .footer-logo {
      justify-content: center;
      margin-bottom: 15px;
    }
    
    .footer-tagline {
      text-align: center;
      max-width: 100%;
      margin: 0 auto 20px;
    }
    
    .social-links {
      justify-content: center;
    }
    
    .footer-links {
      text-align: center;
    }
    
    .footer-newsletter {
      text-align: center;
    }
    
    .links-title {
      text-align: center;
      margin-bottom: clamp(12px, 3vw, 18px);
    }
    
    .links-title::after {
      left: 50%;
      transform: translateX(-50%);
      width: 30px;
    }
    
    .footer-links ul {
      align-items: center;
      gap: clamp(8px, 2vw, 12px);
    }
    
    .footer-bottom {
      flex-direction: column;
      gap: clamp(15px, 3vw, 25px);
      text-align: center;
      padding-top: clamp(20px, 4vw, 30px);
    }
  }
  
  @media (max-width: 480px) {
    .site-footer {
      padding: clamp(35px, 8vw, 50px) 0 clamp(20px, 4vw, 30px);
    }
    
    .footer-grid {
      grid-template-columns: 1fr;
      gap: clamp(20px, 5vw, 30px);
      margin-bottom: clamp(20px, 4vw, 30px);
    }

    .footer-brand,
    .footer-links,
    .footer-newsletter {
      text-align: center;
    }
    
    .footer-brand {
      margin-bottom: clamp(15px, 3vw, 25px);
    }
    
    .footer-logo {
      margin-bottom: clamp(12px, 3vw, 18px);
    }
    
    .footer-tagline {
      font-size: clamp(0.85rem, 2.2vw, 0.95rem);
      line-height: 1.5;
      margin-bottom: clamp(15px, 3vw, 20px);
    }
    
    .social-links {
      gap: clamp(8px, 2vw, 12px);
      flex-wrap: wrap;
      justify-content: center;
    }
    
    .social-link {
      width: clamp(35px, 9vw, 42px);
      height: clamp(35px, 9vw, 42px);
      font-size: clamp(1rem, 2.8vw, 1.2rem);
    }

    .links-title {
      font-size: clamp(1rem, 2.8vw, 1.2rem);
      margin-bottom: clamp(10px, 2.5vw, 15px);
    }

    .footer-link {
      display: inline-block;
      padding: clamp(6px, 1.5vw, 8px) clamp(12px, 3vw, 15px);
      margin: clamp(2px, 0.5vw, 4px);
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      font-size: clamp(0.8rem, 2.2vw, 0.9rem);
      border: 1px solid rgba(255, 255, 255, 0.1);
      transition: all 0.3s ease;
    }

    .footer-link:hover {
      background: rgba(255, 255, 255, 0.12);
      padding: clamp(6px, 1.5vw, 8px) clamp(12px, 3vw, 15px);
      border-color: rgba(212, 166, 66, 0.3);
      transform: translateY(-1px);
    }

    .footer-link::before {
      display: none;
    }

    .footer-newsletter p {
      font-size: clamp(0.85rem, 2.2vw, 0.95rem);
      margin-bottom: clamp(15px, 3vw, 20px);
    }

    .newsletter-form {
      gap: clamp(8px, 2vw, 12px);
    }

    .newsletter-form input {
      border-radius: 25px;
      font-size: clamp(0.8rem, 2.2vw, 0.9rem);
      padding: clamp(10px, 2.5vw, 14px) clamp(15px, 3.5vw, 18px);
    }

    .submit-btn {
      border-radius: 25px;
      font-size: clamp(0.8rem, 2.2vw, 0.9rem);
      padding: clamp(10px, 2.5vw, 14px) clamp(15px, 3.5vw, 18px);
      gap: clamp(6px, 1.5vw, 10px);
    }

    .footer-bottom {
      gap: clamp(12px, 3vw, 20px);
      padding-top: clamp(15px, 3vw, 25px);
    }

    .copyright {
      font-size: clamp(0.75rem, 2vw, 0.85rem);
      line-height: 1.4;
    }

    .payment-methods {
      gap: clamp(10px, 2.5vw, 15px);
      font-size: clamp(1.1rem, 3vw, 1.3rem);
      flex-wrap: wrap;
      justify-content: center;
    }
  }
</style>

  </div>
</footer>

</body>
</html>
<?php ob_end_flush(); ?>