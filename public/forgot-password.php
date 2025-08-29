<?php
$basePath = '/FInale give/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiveawayTitan - Reset Password</title>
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
            padding: 25px;
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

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

        .header-content {
            position: relative;
            z-index: 1;
        }

        .header-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .header-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            max-width: 400px;
            margin: 0 auto;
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
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 166, 66, 0.4);
        }

        .submit-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: var(--bronze);
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .error-message,
        .success-message {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: none;
        }

        .error-message {
            background-color: rgba(217, 79, 69, 0.1);
            border: 1px solid var(--red);
            color: var(--red);
        }

        .success-message {
            background-color: rgba(25, 135, 84, 0.1);
            border: 1px solid #198754;
            color: #198754;
        }

        .form-text {
            font-size: 0.85rem;
            color: var(--gray);
            margin-top: 6px;
        }

        @keyframes glitter {
            0% { background-position: 0 0; }
            100% { background-position: 100px 100px; }
        }

        @media (max-width: 576px) {
            .auth-container {
                margin: 10px;
            }

            .auth-header {
                padding: 20px;
            }

            .header-title {
                font-size: 1.3rem;
            }

            .header-subtitle {
                font-size: 0.9rem;
            }

            .form-content {
                padding: 20px;
            }

            .submit-btn {
                padding: 12px;
                font-size: 1rem;
            }
        }

        /* Loading animation */
        .loading {
            position: relative;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            top: 50%;
            left: 50%;
            margin: -10px 0 0 -10px;
            border: 3px solid rgba(255,255,255,0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="header-content">
                <h1 class="header-title">Reset Your Password</h1>
                <p class="header-subtitle">Enter your email address and we'll send you instructions to reset your password.</p>
            </div>
        </div>

        <div class="form-content">
            <div class="error-message" id="error-message"></div>
            <div class="success-message" id="success-message"></div>

            <form id="forgot-password-form">
                <div class="form-group">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" required
                           pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                    <div class="form-text">We'll send a password reset link to this email address.</div>
                </div>

                <button type="submit" class="submit-btn">Send Reset Link</button>
            </form>

            <a href="<?php echo htmlspecialchars($basePath); ?>login.php" class="back-link">
                <i class="bi bi-arrow-left"></i> Back to Login
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('forgot-password-form');
            const submitBtn = form.querySelector('.submit-btn');
            const errorMessage = document.getElementById('error-message');
            const successMessage = document.getElementById('success-message');

            function showMessage(element, message) {
                element.textContent = message;
                element.style.display = 'block';
                setTimeout(() => {
                    element.style.display = 'none';
                }, 5000);
            }

            function validateEmail(email) {
                const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
                return re.test(String(email).toLowerCase());
            }

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const email = document.getElementById('email').value.trim();

                // Hide any existing messages
                errorMessage.style.display = 'none';
                successMessage.style.display = 'none';

                // Validate email
                if (!validateEmail(email)) {
                    showMessage(errorMessage, 'Please enter a valid email address');
                    return;
                }

                try {
                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.classList.add('loading');
                    submitBtn.textContent = 'Sending...';

                    // Simulate API call (replace with actual backend integration)
                    await new Promise(resolve => setTimeout(resolve, 1500));

                    // Show success message
                    showMessage(successMessage, 'Password reset instructions have been sent to your email.');
                    
                    // Clear form
                    form.reset();

                } catch (error) {
                    showMessage(errorMessage, 'Failed to send reset instructions. Please try again.');
                } finally {
                    // Reset button state
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                    submitBtn.textContent = 'Send Reset Link';
                }
            });

            // Real-time email validation
            const emailInput = document.getElementById('email');
            emailInput.addEventListener('input', function() {
                submitBtn.disabled = !this.value || !validateEmail(this.value);
            });
        });
    </script>
</body>
</html>
