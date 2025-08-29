<?php
// Secure admin login backend logic
session_start();
require_once '../config.php'; // Add your DB config here

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');
header('Content-Security-Policy: default-src \'self\';');

// Brute-force protection settings
$maxAttempts = 3;
$blockMinutes = 30;
$ip = $_SERVER['REMOTE_ADDR'];

// Connect to DB (update with your credentials)
$pdo = new PDO(DB_DSN, DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// Check if IP is blocked
$stmt = $pdo->prepare('SELECT blocked_until FROM blocked_ips WHERE ip = ?');
$stmt->execute([$ip]);
$blocked = $stmt->fetch(PDO::FETCH_ASSOC);
if ($blocked && strtotime($blocked['blocked_until']) > time()) {
    die('<div style="color:red;text-align:center;margin-top:2rem;">Your IP is temporarily blocked due to too many failed login attempts. Try again later.</div>');
}

// Handle login POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['username'] ?? '');
    $inputPassword = $_POST['password'] ?? '';

    // Track attempts in DB
    $stmt = $pdo->prepare('SELECT attempts FROM login_attempts WHERE ip = ?');
    $stmt->execute([$ip]);
    $attemptRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $attempts = $attemptRow ? (int)$attemptRow['attempts'] : 0;

    // Get admin credentials
    $stmt = $pdo->prepare('SELECT * FROM admin WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row && password_verify($inputPassword, $row['password'])) {
        // Success: reset attempts, create session securely
        $pdo->prepare('DELETE FROM login_attempts WHERE ip = ?')->execute([$ip]);
        session_regenerate_id(true);
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_email'] = $row['email'];
        $_SESSION['is_admin'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        // Failed: increment attempts
        $attempts++;
        if ($attemptRow) {
            $pdo->prepare('UPDATE login_attempts SET attempts = ? WHERE ip = ?')->execute([$attempts, $ip]);
        } else {
            $pdo->prepare('INSERT INTO login_attempts (ip, attempts) VALUES (?, 1)')->execute([$ip]);
        }
        if ($attempts >= $maxAttempts) {
            $blockedUntil = date('Y-m-d H:i:s', strtotime("+$blockMinutes minutes"));
            $pdo->prepare('INSERT INTO blocked_ips (ip, blocked_until) VALUES (?, ?) ON DUPLICATE KEY UPDATE blocked_until = VALUES(blocked_until)')->execute([$ip, $blockedUntil]);
        }
        $error = 'Invalid credentials. Attempts left: ' . max(0, $maxAttempts - $attempts);
    }
} ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - GiveAways Titan</title>
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --gold: #D4A642;
            --bronze: #8B5A2B;
            --dark-brown: #4B2E1A;
            --red: #D94F45;
            --gray: #5A5A5A;
            --light-gray: #f8f9fa;
            --beige: #F5E6D3;
            --off-white: #FAF9F6;
            --text: #2B1B10;
            --success: #28a745;
            --shadow-light: rgba(75, 46, 26, 0.08);
            --shadow-medium: rgba(75, 46, 26, 0.15);
            --shadow-strong: rgba(75, 46, 26, 0.25);
            --transition-smooth: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.1);
            --border-radius: 16px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, var(--beige) 0%, var(--off-white) 50%, #f0f4f8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        
        /* Background decoration */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: 
                radial-gradient(circle at 20% 80%, rgba(212, 166, 66, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(139, 90, 43, 0.03) 0%, transparent 50%),
                radial-gradient(circle at 40% 40%, rgba(75, 46, 26, 0.02) 0%, transparent 50%);
            z-index: -1;
        }
        
        .login-container {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 
                0 20px 60px var(--shadow-medium),
                0 4px 20px var(--shadow-light),
                inset 0 1px 0 rgba(255, 255, 255, 0.8);
            width: 100%;
            max-width: 480px;
            overflow: hidden;
            position: relative;
            backdrop-filter: blur(10px);
        }
        
        .login-header {
            background: linear-gradient(135deg, var(--dark-brown) 0%, var(--bronze) 50%, #6D4C37 100%);
            padding: 3rem 2rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-header::before {
            content: '';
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
                transparent 75%
            );
            background-size: 30px 30px;
            animation: shimmer 4s linear infinite;
            opacity: 0.4;
        }
        
        @keyframes shimmer {
            0% { background-position: 0 0; }
            100% { background-position: 60px 60px; }
        }
        
        .brand-container {
            position: relative;
            z-index: 2;
        }
        
        .brand-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 
                0 8px 25px rgba(212, 166, 66, 0.3),
                inset 0 1px 0 rgba(255, 255, 255, 0.3);
            position: relative;
            overflow: hidden;
        }
        
        .brand-icon img {
            width: 60px;
            height: 60px;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(75, 46, 26, 0.3));
        }
        
        .brand-title {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: white;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
            letter-spacing: -0.5px;
        }
        
        .brand-subtitle {
            color: rgba(255, 255, 255, 0.9);
            font-size: 1rem;
            font-weight: 400;
            margin-bottom: 0;
        }
        
        .login-body {
            padding: 2.5rem 2rem;
        }
        
        .login-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--dark-brown);
            text-align: center;
            margin-bottom: 0.5rem;
        }
        
        .login-description {
            text-align: center;
            color: var(--gray);
            margin-bottom: 2rem;
            font-size: 0.95rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--dark-brown);
            font-size: 0.9rem;
            letter-spacing: 0.2px;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .form-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid #e8ecf0;
            border-radius: 12px;
            font-size: 1rem;
            transition: var(--transition-smooth);
            background: var(--off-white);
            color: var(--text);
            font-weight: 400;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--gold);
            background: white;
            box-shadow: 0 0 0 4px rgba(212, 166, 66, 0.1);
            transform: translateY(-1px);
        }
        
        .form-input::placeholder {
            color: #a0a8b0;
            font-weight: 400;
        }
        
        .input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            font-size: 1.1rem;
            transition: var(--transition-smooth);
        }
        
        .form-input:focus + .input-icon {
            color: var(--gold);
        }
        
        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1.1rem;
            transition: var(--transition-smooth);
            padding: 0.5rem;
            border-radius: 6px;
        }
        
        .password-toggle:hover {
            color: var(--gold);
            background: rgba(212, 166, 66, 0.1);
        }
        
        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--gold) 0%, #E6C35C 100%);
            color: var(--dark-brown);
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition-smooth);
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(212, 166, 66, 0.3);
            letter-spacing: 0.3px;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(212, 166, 66, 0.4);
            background: linear-gradient(135deg, #E6C35C 0%, var(--gold) 100%);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        .back-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .back-link a {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition-smooth);
            padding: 0.5rem 1rem;
            border-radius: 8px;
        }
        
        .back-link a:hover {
            color: var(--gold);
            background: rgba(212, 166, 66, 0.1);
        }
        
        .security-notice {
            background: linear-gradient(135deg, rgba(212, 166, 66, 0.05) 0%, rgba(139, 90, 43, 0.05) 100%);
            border: 1px solid rgba(212, 166, 66, 0.2);
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1.5rem;
            font-size: 0.85rem;
            color: var(--bronze);
        }
        
        .security-notice-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark-brown);
        }
        
        /* Responsive Design */
        @media (max-width: 576px) {
            .login-container {
                margin: 0;
                border-radius: 0;
                min-height: 100vh;
                max-width: none;
            }
            
            .login-header {
                padding: 2rem 1.5rem 1.5rem;
            }
            
            .login-body {
                padding: 2rem 1.5rem;
            }
            
            .brand-icon {
                width: 70px;
                height: 70px;
            }
            
            .brand-icon::before {
                font-size: 2rem;
            }
            
            .brand-title {
                font-size: 1.8rem;
            }
        }
        
        /* Focus ring for accessibility */
        .form-input:focus-visible,
        .login-btn:focus-visible {
            outline: 2px solid var(--gold);
            outline-offset: 2px;
        }
        
        /* Reduce motion for accessibility */
        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <?php if (!empty($error)): ?>
        <div style="color:red;text-align:center;margin-bottom:1rem;">
            <?php echo htmlspecialchars($error); ?>
        </div>
        <?php endif; ?>
        <div class="login-header">
            <div class="brand-container">
                <div class="brand-icon">
                    <img src="../assets/brand%20images/icon.png" alt="GiveAways Titan" />
                </div>
                <h1 class="brand-title">GiveAways Titan</h1>
                <p class="brand-subtitle">Administrative Portal</p>
            </div>
        </div>
        
        <div class="login-body">
            <h2 class="login-title">Welcome Back</h2>
            <p class="login-description">Sign in to access your admin dashboard</p>
            
            <form id="loginForm" method="post">
                <div class="form-group">
                    <label class="form-label" for="username">Admin Username</label>
                    <div class="input-wrapper">
                        <input type="text" id="username" name="username" class="form-input" 
                               placeholder="Enter admin username" required autocomplete="username">
                        <i class="input-icon bi bi-person"></i>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Admin Password</label>
                    <div class="input-wrapper">
                        <input type="password" id="password" name="password" class="form-input" 
                               placeholder="Enter admin password" required autocomplete="current-password">
                        <i class="input-icon bi bi-lock"></i>
                        <button type="button" class="password-toggle" onclick="togglePassword()" aria-label="Toggle password visibility">
                            <i class="bi bi-eye" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="login-btn" id="loginBtn">
                    <i class="bi bi-shield-lock"></i>
                    Sign In to Admin Panel
                </button>
            </form>
            
            <div class="security-notice">
                <div class="security-notice-title">
                    <i class="bi bi-shield-check"></i>
                    Security Notice
                </div>
                <p>This is a secure administrative area. All login attempts are monitored and logged for security purposes.</p>
            </div>
            
            <div class="back-link">
                <a href="../public/">
                    <i class="bi bi-arrow-left"></i>
                    Back to main website
                </a>
            </div>
        </div>
    </div>
    
    <script>
        // Password visibility toggle
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.className = 'bi bi-eye-slash';
            } else {
                passwordInput.type = 'password';
                toggleIcon.className = 'bi bi-eye';
            }
        }
        
        // Focus first input on page load
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('username').focus();
        });
    </script>
</body>
</html>
