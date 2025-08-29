<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GiveawayTitan - Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
    }
    
    body {
      font-family: 'Montserrat', sans-serif;
      background-color: var(--off-white);
      color: var(--text);
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      padding: 20px;
    }
    
    .auth-container {
      width: 100%;
      max-width: 500px;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(75, 46, 26, 0.1);
      border-top: 4px solid var(--gold);
    }
    
    .auth-header {
      background: linear-gradient(135deg, var(--dark-brown) 0%, var(--bronze) 100%);
      padding: 30px;
      color: white;
      position: relative;
      overflow: hidden;
    }
    .auth-header-inner { display: flex; align-items: center; justify-content: center; gap: 16px; max-width: 820px; margin: 0 auto; }
    .brand-left { 
      flex: 0 0 20%; 
      display: flex; 
      align-items: center; 
      justify-content: center;
      min-height: 100px;
      min-width: 100px;
    }
    .brand-right { flex: 1 1 80%; display: flex; }
    .right-col { display: flex; flex-direction: column; width: 100%; }
    .welcome-area { flex: 3; display: flex; align-items: flex-end; justify-content: flex-start; padding-bottom: 6px; }
    .wordmark-area { flex: 5; display: flex; align-items: flex-start; justify-content: center; }
    .right-spacer { flex: 2; }
    .welcome-title { font-family: 'Playfair Display', serif; font-size: 1.9rem; font-weight: 400; line-height: 1.2; margin: 0; width: 100%; }
    .welcome-title .prefix { font-weight: 400; white-space: nowrap; color: var(--off-white); }
    .welcome-title .brand { font-weight: 700; color: var(--gold); }
    .wordmark-area { flex: 5; display: flex; align-items: flex-start; justify-content: flex-start; }
    .wordmark-area img { width: 60%; max-width: 520px; height: auto; display: block; filter: drop-shadow(0 1px 0 rgba(0,0,0,0.25)) drop-shadow(0 0 8px rgba(0,0,0,0.2)); }
    .brand-icon { 
      display: block;
      width: 95%; 
      height: auto; 
      max-width: 160px;
      object-fit: contain;
    }

    /* legacy .auth-brand styles no longer used */
    
    .auth-header::before {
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
      animation: glitter 3s linear infinite;
      opacity: 0.3;
    }
    
    .auth-header h2 {
      font-family: 'Playfair Display', serif;
      margin: 0;
      position: relative;
    }
    
    .form-content {
      padding: 30px;
    }
    
    .form-group {
      margin-bottom: 20px;
    }
    
    .form-label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: var(--dark-brown);
    }
    
    .form-control {
      width: 100%;
      padding: 12px 15px;
      border: 1px solid rgba(139, 90, 43, 0.3);
      border-radius: 6px;
      font-size: 1rem;
      transition: all 0.3s ease;
    }
    
    .form-control:focus {
      outline: none;
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.2);
    }
    
    .submit-btn {
      width: 100%;
      padding: 14px;
      background: linear-gradient(to right, var(--gold) 0%, #e6b949 100%);
      color: var(--dark-brown);
      border: none;
      border-radius: 6px;
      font-weight: 700;
      font-size: 1.1rem;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-top: 10px;
    }
    
    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(212, 166, 66, 0.4);
    }
    
    .forgot-password {
      text-align: right;
      margin-top: 6px;
      margin-bottom: 12px;
    }
    
    .forgot-password a {
      color: var(--bronze);
      font-size: 0.9rem;
      text-decoration: none;
    }
    
    .forgot-password a:hover {
      text-decoration: underline;
    }
    
    .divider {
      display: flex;
      align-items: center;
      margin: 30px 0;
      color: var(--bronze);
    }
    
    .divider::before,
    .divider::after {
      content: "";
      flex: 1;
      border-bottom: 1px solid rgba(139, 90, 43, 0.2);
    }
    
    .divider-text {
      padding: 0 15px;
    }
    
    .social-login {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin-bottom: 20px;
    }
    
    .social-login-btn {
      width: 50px;
      height: 50px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-size: 1.5rem;
      transition: all 0.3s ease;
      border: none;
      cursor: pointer;
      position: relative;
    }
    
    .social-login-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .social-login-btn .social-hover {
      position: absolute;
      background: rgba(0, 0, 0, 0.8);
      color: white;
      padding: 4px 8px;
      border-radius: 4px;
      font-size: 0.8rem;
      bottom: -30px;
      opacity: 0;
      transform: translateY(-10px);
      transition: all 0.3s ease;
      pointer-events: none;
      white-space: nowrap;
    }

    .social-login-btn:hover .social-hover {
      opacity: 1;
      transform: translateY(0);
    }

    .social-login-btn:disabled {
      opacity: 0.7;
      cursor: not-allowed;
      transform: none;
    }

    /* Social login loading state */
    .social-login-btn.loading {
      position: relative;
      pointer-events: none;
    }

    .social-login-btn.loading i {
      opacity: 0;
    }

    .social-login-btn.loading::after {
      content: '';
      position: absolute;
      width: 20px;
      height: 20px;
      border: 2px solid rgba(255,255,255,0.3);
      border-radius: 50%;
      border-top-color: white;
      animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }
    
    .signup-link {
      text-align: center;
      margin-top: 20px;
      color: var(--bronze);
    }
    
    .signup-link a {
      color: var(--gold);
      font-weight: 600;
      text-decoration: none;
    }
    
    .signup-link a:hover {
      text-decoration: underline;
    }
    
    @keyframes glitter {
      0% { background-position: 0 0; }
      100% { background-position: 100px 100px; }
    }

    @media (max-width: 768px) { .auth-header-inner { max-width: 100%; } }
    @media (max-width: 576px) {
      .auth-header { padding: 22px; }
      .auth-header-inner { flex-direction: column; text-align: center; }
      .brand-left, .brand-right { flex: 0 0 auto; width: 100%; }
      .welcome-area { justify-content: center; padding-bottom: 4px; }
      .welcome-title { font-size: 1.5rem; text-align: center; width: 100%; margin: 0 auto; }
      .wordmark-area { justify-content: center; }
      .wordmark-area img { width: 70%; margin: 6px auto 0; }
      .brand-icon { width: 80%; max-width: 130px; }
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <div class="auth-header">
      <div class="auth-header-inner">
        <div class="brand-left">
          <img class="brand-icon" 
               src="assets/brand images/icon.png" 
               alt="GiveawaysTitan icon"
               width="100"
               height="100"
               loading="eager"
               onerror="this.onerror=null; console.log('Image failed to load');">
        </div>
        <div class="wordmark-area">
          <img src="assets/brand images/text.png" alt="GiveawaysTitan wordmark" style="width: 60%; max-width: 520px; height: auto; display: block; filter: drop-shadow(0 1px 0 rgba(0,0,0,0.25)) drop-shadow(0 0 8px rgba(0,0,0,0.2));">
        </div>
        <div class="brand-right">
          <div class="right-col">
            <div class="welcome-area">
              <div class="welcome-title"><span class="prefix">Welcome Back to </span>
              <br><span class="brand">GiveawaysTitan</span></div>
            </div>
            <div class="right-spacer"></div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="form-content">
      <form id="login-form">
  <!-- CSRF field removed: backend code deleted -->
        <div class="form-group">
          <label for="login-email" class="form-label">Email or Username</label>
          <input type="text" id="login-email" class="form-control" required>
        </div>
        
        <div class="form-group">
          <label for="login-password" class="form-label">Password</label>
          <input type="password" id="login-password" class="form-control" required>
          <div class="forgot-password">
            <a href="forgot-password.php">Forgot Password?</a>
          </div>
        </div>
        
  <button type="submit" class="submit-btn">Log In</button>
      </form>
      
      <div class="divider">
        <span class="divider-text">OR</span>
      </div>
      
      <div class="social-login">
        <button type="button" class="social-login-btn" data-provider="google" style="background: #DB4437;">
          <i class="bi bi-google"></i>
          <span class="social-hover">Google</span>
        </button>
        <button type="button" class="social-login-btn" data-provider="facebook" style="background: #1877F2;">
          <i class="bi bi-facebook"></i>
          <span class="social-hover">Facebook</span>
        </button>
        <button type="button" class="social-login-btn" data-provider="tiktok" style="background: #000000;">
          <i class="bi bi-tiktok"></i>
          <span class="social-hover">TikTok</span>
        </button>
        <button type="button" class="social-login-btn" data-provider="twitter" style="background: #1DA1F2;">
          <i class="bi bi-twitter-x"></i>
          <span class="social-hover">Twitter</span>
        </button>
      </div>
      
      <div class="signup-link">
        Don't have an account? <a href="signup.php">Sign Up</a>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script>
    // Make basePath available in JavaScript
    const basePath = '<?php echo htmlspecialchars($basePath, ENT_QUOTES); ?>';
    // Form submission handling
    document.getElementById('login-form').addEventListener('submit', async (e) => {
      e.preventDefault();
      const form = e.target;
      const identifier = (document.getElementById('login-email').value || '').trim();
      const password = document.getElementById('login-password').value || '';
  // Backend login logic removed. Add frontend-only logic or connect to backend later.
    });
    
    // Social login configuration
    const socialConfig = {
      google: {
        name: 'Google',
        scope: 'email profile',
        responseType: 'code',
      },
      facebook: {
        name: 'Facebook',
        scope: 'email,public_profile',
        responseType: 'code',
      },
      twitter: {
        name: 'Twitter',
        scope: 'tweet.read users.read',
        responseType: 'code',
      },
      tiktok: {
        name: 'TikTok',
        scope: 'user.info.basic',
        responseType: 'code',
      }
    };

    // Social login button handlers
    document.querySelectorAll('.social-login-btn').forEach(btn => {
      btn.addEventListener('click', async (e) => {
        const button = e.currentTarget;
        const provider = button.dataset.provider;
        const config = socialConfig[provider];

        if (!config) {
          console.error(`Invalid provider: ${provider}`);
          return;
        }

        try {
          // Show loading state
          button.classList.add('loading');
          button.disabled = true;

          // Store the provider in session for state verification
          sessionStorage.setItem('socialLoginProvider', provider);

          // Generate and store state parameter for security
          const state = generateRandomString(32);
          sessionStorage.setItem('socialLoginState', state);

          // Store return URL
          const returnUrl = window.location.href;
          sessionStorage.setItem('socialLoginReturnUrl', returnUrl);

          // Simulate OAuth redirect (to be replaced with actual OAuth flow)
          console.log(`Initiating ${config.name} login...`);
          console.log(`State: ${state}`);
          console.log(`Scope: ${config.scope}`);
          console.log(`Return URL: ${returnUrl}`);

          // This will be replaced with actual OAuth redirect
          await simulateOAuthFlow(provider);

        } catch (error) {
          console.error(`${config.name} login failed:`, error);
          // Show error message to user
          showErrorMessage(`${config.name} login failed. Please try again.`);
        } finally {
          // Reset button state
          button.classList.remove('loading');
          button.disabled = false;
        }
      });
    });

    // Helper function to generate random string for state parameter
    function generateRandomString(length) {
      const possible = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
      let text = '';
      for (let i = 0; i < length; i++) {
        text += possible.charAt(Math.floor(Math.random() * possible.length));
      }
      return text;
    }

    // Simulate OAuth flow (to be replaced with actual implementation)
    async function simulateOAuthFlow(provider) {
      return new Promise(resolve => {
        setTimeout(() => {
          console.log(`${provider} OAuth flow completed`);
          resolve();
        }, 2000);
      });
    }

    // Show error message to user
    function showErrorMessage(message) {
      // This can be replaced with your preferred error display method
      alert(message);
    }
    
  </script>
  <script src="assets/js/login.js"></script>
</body>
</html>