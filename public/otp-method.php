<?php
$basePath = '/FInale give/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiveawayTitan - Verify Your Identity</title>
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
        }

        .header-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .header-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        .form-content {
            padding: 30px;
        }

        .method-option {
            background: white;
            border: 2px solid rgba(139, 90, 43, 0.2);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .method-option:hover {
            border-color: var(--gold);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(212, 166, 66, 0.1);
        }

        .method-option.selected {
            border-color: var(--gold);
            background-color: rgba(212, 166, 66, 0.05);
        }

        .method-icon {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--beige);
            border-radius: 50%;
            color: var(--dark-brown);
            font-size: 1.2rem;
        }

        .method-details {
            flex: 1;
        }

        .method-title {
            font-weight: 600;
            color: var(--dark-brown);
            margin-bottom: 4px;
        }

        .method-description {
            font-size: 0.9rem;
            color: var(--gray);
            margin: 0;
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

        @media (max-width: 576px) {
            .auth-container {
                margin: 10px;
            }

            .form-content {
                padding: 20px;
            }

            .method-option {
                padding: 15px;
            }

            .method-icon {
                width: 35px;
                height: 35px;
                font-size: 1rem;
            }

            .method-title {
                font-size: 0.95rem;
            }

            .method-description {
                font-size: 0.85rem;
            }

            .submit-btn {
                padding: 12px;
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <h1 class="header-title">Verify Your Identity</h1>
            <p class="header-subtitle">Choose your preferred verification method</p>
        </div>

        <div class="form-content">
            <form id="verification-form">
                <div class="method-option" data-method="email">
                    <div class="method-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <div class="method-details">
                        <h3 class="method-title">Email Verification</h3>
                        <p class="method-description">We'll send a code to your registered email address</p>
                    </div>
                </div>

                <div class="method-option" data-method="sms">
                    <div class="method-icon">
                        <i class="bi bi-chat-dots"></i>
                    </div>
                    <div class="method-details">
                        <h3 class="method-title">SMS Verification</h3>
                        <p class="method-description">We'll send a code to your registered phone number</p>
                    </div>
                </div>

                <button type="submit" class="submit-btn" disabled>Continue</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('verification-form');
            const submitBtn = form.querySelector('.submit-btn');
            const methodOptions = document.querySelectorAll('.method-option');
            let selectedMethod = null;

            // Handle method selection
            methodOptions.forEach(option => {
                option.addEventListener('click', function() {
                    // Remove selected class from all options
                    methodOptions.forEach(opt => opt.classList.remove('selected'));
                    // Add selected class to clicked option
                    this.classList.add('selected');
                    // Store selected method
                    selectedMethod = this.dataset.method;
                    // Enable submit button
                    submitBtn.disabled = false;
                });
            });

            // Handle form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!selectedMethod) return;

                // Store the selected method in sessionStorage (will be replaced with secure backend session)
                sessionStorage.setItem('otpMethod', selectedMethod);

                // Redirect to OTP input page (will include secure token from backend)
                window.location.href = '<?php echo htmlspecialchars($basePath); ?>Public/front end codes/otp.php';
            });
        });
    </script>
</body>
</html>
