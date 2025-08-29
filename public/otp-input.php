<?php
$basePath = '/FInale give/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiveawayTitan - Enter Verification Code</title>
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
            text-align: center;
        }

        .otp-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 25px 0;
        }

        .otp-input {
            width: 50px;
            height: 60px;
            font-size: 1.5rem;
            text-align: center;
            border: 2px solid rgba(139, 90, 43, 0.2);
            border-radius: 8px;
            background: white;
            transition: all 0.3s ease;
        }

        .otp-input:focus {
            outline: none;
            border-color: var(--gold);
            box-shadow: 0 0 0 3px rgba(212, 166, 66, 0.2);
        }

        .otp-input.filled {
            border-color: var(--gold);
            background-color: rgba(212, 166, 66, 0.05);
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

        .resend-link {
            display: inline-block;
            margin-top: 20px;
            color: var(--gold);
            text-decoration: none;
            font-size: 0.9rem;
            cursor: pointer;
        }

        .resend-link:hover {
            text-decoration: underline;
        }

        .resend-link.disabled {
            color: var(--gray);
            cursor: not-allowed;
            text-decoration: none;
        }

        .timer {
            color: var(--gray);
            font-size: 0.9rem;
            margin-top: 10px;
        }

        @media (max-width: 576px) {
            .auth-container {
                margin: 10px;
            }

            .form-content {
                padding: 20px;
            }

            .otp-container {
                gap: 8px;
            }

            .otp-input {
                width: 45px;
                height: 55px;
                font-size: 1.3rem;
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
            <h1 class="header-title">Enter Verification Code</h1>
            <p class="header-subtitle" id="method-text">We've sent a code to your email</p>
        </div>

        <div class="form-content">
            <form id="otp-form">
                <div class="otp-container">
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                    <input type="text" class="otp-input" maxlength="1" pattern="[0-9]" inputmode="numeric" required>
                </div>

                <button type="submit" class="submit-btn" disabled>Verify</button>
            </form>

            <div class="timer" style="display: none;">Resend code in <span id="countdown">60</span>s</div>
            <a href="#" class="resend-link">Resend Code</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('otp-form');
            const inputs = form.querySelectorAll('.otp-input');
            const submitBtn = form.querySelector('.submit-btn');
            const resendLink = document.querySelector('.resend-link');
            const timerDisplay = document.querySelector('.timer');
            const methodText = document.getElementById('method-text');
            let resendTimer = null;

            // Set verification method text
            const otpMethod = sessionStorage.getItem('otpMethod') || 'email';
            methodText.textContent = `We've sent a code to your ${otpMethod === 'email' ? 'email' : 'phone'}`;

            // Handle input focus and navigation
            inputs.forEach((input, index) => {
                input.addEventListener('input', function(e) {
                    // Remove non-numeric characters
                    this.value = this.value.replace(/[^0-9]/g, '');

                    if (this.value) {
                        this.classList.add('filled');
                        if (index < inputs.length - 1) {
                            inputs[index + 1].focus();
                        }
                    } else {
                        this.classList.remove('filled');
                    }

                    // Enable submit button if all inputs are filled
                    submitBtn.disabled = !Array.from(inputs).every(input => input.value);
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !this.value && index > 0) {
                        inputs[index - 1].focus();
                    }
                });

                // Handle paste event
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const paste = (e.clipboardData || window.clipboardData).getData('text');
                    const numbers = paste.match(/\d/g);
                    
                    if (numbers) {
                        inputs.forEach((input, i) => {
                            if (numbers[i]) {
                                input.value = numbers[i];
                                input.classList.add('filled');
                            }
                        });
                        // Focus the next empty input or the last input
                        const emptyInput = Array.from(inputs).find(input => !input.value) || inputs[inputs.length - 1];
                        emptyInput.focus();
                    }
                });
            });

            // Start resend timer
            function startResendTimer() {
                let timeLeft = 60;
                resendLink.classList.add('disabled');
                timerDisplay.style.display = 'block';
                
                resendTimer = setInterval(() => {
                    timeLeft--;
                    document.getElementById('countdown').textContent = timeLeft;
                    
                    if (timeLeft <= 0) {
                        clearInterval(resendTimer);
                        resendLink.classList.remove('disabled');
                        timerDisplay.style.display = 'none';
                    }
                }, 1000);
            }

            // Initialize timer
            startResendTimer();

            // Handle resend
            resendLink.addEventListener('click', function(e) {
                e.preventDefault();
                if (this.classList.contains('disabled')) return;

                // Clear inputs
                inputs.forEach(input => {
                    input.value = '';
                    input.classList.remove('filled');
                });
                submitBtn.disabled = true;

                // Restart timer
                startResendTimer();

                // Here you would typically make an API call to resend the OTP
                console.log('Resending OTP...');
            });

            // Handle form submission
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                // Get OTP value
                const otp = Array.from(inputs).map(input => input.value).join('');
                
                // Here you would typically make an API call to verify the OTP
                console.log('Verifying OTP:', otp);

                // Clear session storage after successful verification
                sessionStorage.removeItem('otpMethod');

                // Redirect to dashboard (will be handled by backend response)
                // window.location.href = '<?php echo htmlspecialchars($basePath); ?>dashboard.php';
            });
        });
    </script>
</body>
</html>
