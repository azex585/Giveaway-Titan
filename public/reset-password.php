<?php
$basePath = '/FInale give/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GiveawayTitan - Set New Password</title>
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

        .password-wrapper {
            position: relative;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            padding: 0;
        }

        .password-strength {
            margin-top: 8px;
            font-size: 0.85rem;
        }

        .strength-bar {
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-bar-fill {
            height: 100%;
            width: 0;
            transition: width 0.3s ease, background-color 0.3s ease;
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

        /* Requirements list styles */
        .requirements-list {
            list-style: none;
            margin: 8px 0 0 0;
            padding: 0;
        }
        .requirements-list li {
            color: rgba(145, 130, 130, 0.69);
            font-size: 0.95em;
            margin-bottom: 2px;
            transition: color 0.2s;
            position: relative;
            padding-left: 22px;
        }
        .requirements-list li.req-default {
            color: rgba(145, 130, 130, 0.69);
        }
        .requirements-list li.req-met {
            color: #198754;
            font-weight: 600;
        }
        .requirements-list li.req-unmet {
            color: #dc3545;
            font-weight: 600;
        }
        .requirements-list .checkmark {
            color: #198754;
            font-size: 1em;
            position: absolute;
            left: 0;
            top: 0;
        }

        @keyframes glitter {
            0% { background-position: 0 0; }
            100% { background-position: 100px 100px; }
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

            .form-content {
                padding: 20px;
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
            <div class="header-content">
                <h1 class="header-title">Set New Password</h1>
            </div>
        </div>

        <div class="form-content">
            <div class="error-message" id="error-message"></div>
            <div class="success-message" id="success-message"></div>

            <form id="reset-password-form">
                <div class="form-group">
                    <label for="new-password" class="form-label">New Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="new-password" name="new-password" class="form-control" required minlength="8">
                        <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <ul class="requirements-list" id="password-req">
                        <li data-req="length">At least 8 characters</li>
                        <li data-req="uppercase">One uppercase letter</li>
                        <li data-req="lowercase">One lowercase letter</li>
                        <li data-req="number">One number</li>
                        <li data-req="special">One special character</li>
                    </ul>
                </div>

                <div class="form-group">
                    <label for="confirm-password" class="form-label">Confirm Password</label>
                    <div class="password-wrapper">
                        <input type="password" id="confirm-password" name="confirm-password" class="form-control" required>
                        <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div id="match-message" style="font-size:0.95em; margin-top:6px; color:#dc3545; display:none;">Passwords do not match</div>
                </div>

                <button type="submit" class="submit-btn" disabled>Reset Password</button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('reset-password-form');
            const newPasswordInput = document.getElementById('new-password');
            const confirmPasswordInput = document.getElementById('confirm-password');
            const submitBtn = form.querySelector('.submit-btn');
            const errorMessage = document.getElementById('error-message');
            const successMessage = document.getElementById('success-message');
            
            // Utility functions for messages
            function showMessage(element, text) {
                element.textContent = text;
                element.style.display = 'block';
                
                // Hide other message
                const otherElement = element === errorMessage ? successMessage : errorMessage;
                otherElement.style.display = 'none';
                
                // Auto-hide after 5 seconds
                setTimeout(() => {
                    element.style.display = 'none';
                }, 5000);
            }
            
            // Toggle password visibility
            document.querySelectorAll('.toggle-password').forEach(button => {
                button.addEventListener('click', function() {
                    const input = this.previousElementSibling;
                    const icon = this.querySelector('i');
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                });
            });

            // Password requirements feedback
            function setReqStatus(list, req, status) {
                const item = list.querySelector(`[data-req="${req}"]`);
                if (!item) return;
                item.classList.remove('req-met', 'req-unmet', 'req-default');
                if (status === 'met') {
                    item.classList.add('req-met');
                    if (!item.innerHTML.includes('checkmark')) {
                        item.innerHTML = '<span class="checkmark">&#10003;</span> ' + item.textContent;
                    }
                } else if (status === 'unmet') {
                    item.classList.add('req-unmet');
                    item.innerHTML = item.textContent;
                } else {
                    item.classList.add('req-default');
                    item.innerHTML = item.textContent;
                }
            }
            
            function resetReqList(list) {
                list.querySelectorAll('li').forEach(li => {
                    li.classList.remove('req-met', 'req-unmet');
                    li.classList.add('req-default');
                    li.innerHTML = li.textContent;
                });
            }
            
            function showAllRequirements() {
                document.querySelectorAll('.requirements-list').forEach(list => {
                    list.style.display = 'block';
                    resetReqList(list);
                });
            }
            
            // Initialize requirements list
            showAllRequirements();
            
            // Password validation
            newPasswordInput.addEventListener('input', function() {
                const val = newPasswordInput.value;
                setReqStatus(passwordReq, 'length', val.length >= 8 ? 'met' : 'unmet');
                setReqStatus(passwordReq, 'uppercase', /[A-Z]/.test(val) ? 'met' : 'unmet');
                setReqStatus(passwordReq, 'lowercase', /[a-z]/.test(val) ? 'met' : 'unmet');
                setReqStatus(passwordReq, 'number', /\d/.test(val) ? 'met' : 'unmet');
                setReqStatus(passwordReq, 'special', /[!@#$%^&*()_+\-=\[\]{};':\"\\|,.<>\/?]/.test(val) ? 'met' : 'unmet');
                validatePasswords();
            });
            
            newPasswordInput.addEventListener('blur', function() {
                newPasswordInput.dispatchEvent(new Event('input'));
            });
            
            const passwordReq = document.getElementById('password-req');
            resetReqList(passwordReq);

            // Password match feedback
            function validatePasswords() {
                const newPassword = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;
                const allMet = [...passwordReq.querySelectorAll('li')].every(li => li.classList.contains('req-met'));
                const matches = newPassword === confirmPassword && confirmPassword.length > 0;
                submitBtn.disabled = !allMet || !matches;
                const matchMsg = document.getElementById('match-message');
                if (confirmPassword && !matches) {
                    matchMsg.style.display = 'block';
                } else {
                    matchMsg.style.display = 'none';
                }
            }
            
            newPasswordInput.addEventListener('input', validatePasswords);
            confirmPasswordInput.addEventListener('input', validatePasswords);

            form.addEventListener('submit', async function(e) {
                e.preventDefault();
                
                const newPassword = newPasswordInput.value;
                const confirmPassword = confirmPasswordInput.value;

                if (newPassword !== confirmPassword) {
                    showMessage(errorMessage, 'Passwords do not match');
                    return;
                }

                try {
                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.classList.add('loading');
                    submitBtn.textContent = 'Resetting...';

                    // Simulate API call (replace with actual backend integration later)
                    await new Promise(resolve => setTimeout(resolve, 1500));

                    // Show success message
                    showMessage(successMessage, 'Password has been reset successfully! Redirecting to login...');
                    
                    // Simulate redirect to login page
                    setTimeout(() => {
                        window.location.href = '<?php echo htmlspecialchars($basePath); ?>Public/front end codes/login.php';
                    }, 2000);

                } catch (error) {
                    showMessage(errorMessage, 'Failed to reset password. Please try again.');
                    submitBtn.disabled = false;
                    submitBtn.classList.remove('loading');
                    submitBtn.textContent = 'Reset Password';
                }
            });
        });
    </script>
</body>
</html>