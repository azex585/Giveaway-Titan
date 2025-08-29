<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>GiveawayTitan - Sign Up</title>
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
      max-width: 600px;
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
    
    .auth-header-inner { 
      display: flex; 
      align-items: center; 
      justify-content: center; 
      gap: 16px; 
      max-width: 820px; 
      margin: 0 auto; 
    }
    
    .brand-left { 
      flex: 0 0 20%; 
      display: flex; 
      align-items: center; 
      justify-content: center; 
    }
    
    .brand-right { flex: 1 1 80%; display: flex; }
    .right-col { display: flex; flex-direction: column; width: 100%; }
    
    .welcome-title { 
      font-family: 'Playfair Display', serif; 
      font-size: 1.9rem; 
      font-weight: 400; 
      line-height: 1.2; 
      margin: 0; 
      width: 100%; 
    }
    
    .welcome-title .prefix { 
      font-weight: 400; 
      white-space: nowrap; 
      color: var(--off-white); 
    }
    
    .welcome-title .brand { 
      font-weight: 700; 
      color: var(--gold); 
    }
    
    .brand-icon { 
      display: block;
      width: 95%; 
      height: auto; 
      max-width: 160px;
      object-fit: contain;
    }
    
    .form-content {
      padding: 30px;
    }
    
    .form-group {
      margin-bottom: 20px;
      position: relative;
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

    .phone-group {
      display: flex;
      gap: 10px;
    }

    .phone-group select {
      width: 280px;
      flex-shrink: 0;
    }

    .country-option {
      display: flex;
      align-items: center;
      padding: 8px 12px;
    }

    .country-flag {
      width: 24px;
      height: 18px;
      margin-right: 10px;
      border-radius: 2px;
      object-fit: contain;
    }

    .country-name {
      flex: 1;
      margin-right: 10px;
    }

    .country-code {
      color: #666;
      font-size: 0.9em;
    }

    /* Password toggle icon */
    .password-toggle {
      position: absolute;
      right: 31px;
      top: 50%;
      transform: translateY(-50%);
      cursor: pointer;
      color: var(--gray);
      z-index: 3;
      font-size: 1.25em;
      background: none;
      border: none;
      padding: 0;
      line-height: 1;
    }

    /* Select2 Custom Styles */
    .select2-container {
      width: 280px !important;
    }

    .select2-container--default .select2-selection--single {
      height: 46px;
      padding: 8px 12px;
      border: 1px solid rgba(139, 90, 43, 0.3);
      border-radius: 6px;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
      line-height: 28px;
      padding-left: 34px;
      background-repeat: no-repeat;
      background-position: 0 center;
      background-size: 24px auto;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
      height: 44px;
    }

    .select2-dropdown {
      border-color: rgba(139, 90, 43, 0.3);
    }

    .select2-search--dropdown .select2-search__field {
      padding: 8px;
      border-color: rgba(139, 90, 43, 0.3);
    }

    .select2-container--default .select2-results__option--highlighted[aria-selected] {
      background-color: var(--gold);
    }

    .checkbox-group {
      margin-bottom: 15px;
    }

    .custom-checkbox {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      margin-bottom: 10px;
      cursor: pointer;
    }

    .custom-checkbox input {
      margin-top: 5px;
    }

    .custom-checkbox label {
      font-size: 0.9rem;
      color: var(--gray);
      user-select: none;
    }

    .custom-checkbox a {
      color: var(--gold);
      text-decoration: none;
    }

    .custom-checkbox a:hover {
      text-decoration: underline;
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
      margin-top: 20px;
    }
    
    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow: 0 5px 15px rgba(212, 166, 66, 0.4);
    }
    
    .login-link {
      text-align: center;
      margin-top: 20px;
      color: var(--bronze);
    }
    
    .login-link a {
      color: var(--gold);
      font-weight: 600;
      text-decoration: none;
    }
    
    .login-link a:hover {
      text-decoration: underline;
    }

    /* Form validation styles */
    .form-control:required:invalid {
      border-color: #dc3545;
    }

    .form-control:required:invalid:focus {
      border-color: #dc3545;
      box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }

    .form-control:required:valid {
      border-color: #198754;
    }

    .form-control:required:valid:focus {
      border-color: #198754;
      box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
    }

    .error-message {
      display: none;
      color: #dc3545;
      font-size: 0.875em;
      margin-top: 0.25rem;
    }

    .form-control:required:invalid + .error-message {
      display: block;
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

    /* Tablet Responsive Design */
    @media (max-width: 768px) {
      .auth-container {
        max-width: 100%;
        margin: 15px;
      }

      .auth-header-inner { 
        max-width: 100%;
      }

      .welcome-title { 
        font-size: 1.7rem; 
      }

      .phone-group { 
        flex-direction: column; 
        gap: 15px;
      }

      .phone-group select,
      .phone-group input { 
        width: 100%; 
      }

      .form-content {
        padding: 25px;
      }

      .form-group {
        margin-bottom: 25px;
      }
    }

    /* Mobile Responsive Design */
    @media (max-width: 576px) {
      body {
        padding: 10px;
      }

      .auth-container {
        margin: 10px;
        border-radius: 8px;
      }

      .auth-header { 
        padding: 20px;
      }

      .auth-header-inner { 
        flex-direction: column; 
        text-align: center;
        gap: 12px;
      }

      .brand-left, .brand-right { 
        flex: 0 0 auto; 
        width: 100%; 
      }

      .welcome-title { 
        font-size: 1.5rem; 
        text-align: center;
      }

      .form-content { 
        padding: 20px 15px;
      }

      .brand-icon { 
        width: 80%; 
        max-width: 130px;
      }

      .form-label {
        font-size: 0.95rem;
      }

      .form-control {
        font-size: 16px; /* Prevents zoom on mobile */
        padding: 10px 12px;
      }

      .submit-btn {
        padding: 12px;
        font-size: 1rem;
      }

      .custom-checkbox label {
        font-size: 0.85rem;
      }
    }

    /* Enhanced Select2 Styles */
    .select2-container {
      width: 100% !important;
    }

    .select2-selection {
      height: 46px !important;
      padding: 0 !important;
    }

    .select2-selection__rendered {
      padding-left: 40px !important;
      line-height: 46px !important;
      color: #495057 !important;
    }

    .select2-selection__placeholder {
      color: #6c757d !important;
    }

    /* Clear button (x) styling */
    .select2-selection__clear {
      margin-right: 10px !important;
      color: #6c757d !important;
      font-size: 1.2em !important;
    }

    .select2-selection__clear:hover {
      color: #495057 !important;
    }

    .select2-selection__arrow {
      height: 44px !important;
    }

    .select2-selection__placeholder {
      color: #757575 !important;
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

    .select2-results__option {
      padding: 6px 12px !important;
    }

    .select2-results__option--highlighted {
      background-color: var(--gold) !important;
    }

    .select2-dropdown {
      border-color: rgba(139, 90, 43, 0.3) !important;
    }

    .select2-search__field {
      padding: 12px !important;
      border-color: rgba(139, 90, 43, 0.3) !important;
      font-size: 1rem !important;
    }

    .select2-search--dropdown {
      padding: 10px !important;
    }

    .select2-selection--single {
      border-color: rgba(139, 90, 43, 0.3) !important;
    }

    .select2-search__field::placeholder {
      color: #757575 !important;
      font-style: italic;
    }

    /* Style the no-results message */
    .select2-results__message {
      padding: 10px !important;
      color: #666 !important;
      font-style: italic;
    }
  </style>
</head>
<body>
  <div class="auth-container">
    <div class="auth-header">
      <div class="auth-header-inner">
        <div class="brand-left">
          <img class="brand-icon" src="assets/brand images/icon.png" alt="GiveawayTitan icon">
        </div>
        
        <div class="brand-right">
          <div class="right-col">
            <div class="welcome-title">
              <span class="prefix">Join </span>
              <span class="brand">GiveawayTitan</span>
              <br>
              <span class="prefix" style="font-size: 0.9em">Start winning today!</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="form-content">
      <form id="signup-form" novalidate>
        <div class="form-group">
          <label for="username" class="form-label">Username</label>
          <input type="text" id="username" name="username" class="form-control" required 
                 minlength="4" maxlength="20" pattern="^[a-zA-Z0-9]+$" autocomplete="username">
          <ul class="requirements-list" id="username-req">
            <li data-req="length">4-20 characters</li>
            <li data-req="alphanum">Letters and numbers only</li>
          </ul>
        </div>

        <div class="form-group">
          <label for="fullname" class="form-label">Full Name</label>
          <input type="text" id="fullname" name="fullname" class="form-control" required
                 minlength="2" maxlength="50" pattern="^[a-zA-Z\s\-']+$" autocomplete="name">
          <ul class="requirements-list" id="fullname-req">
            <li data-req="length">2-50 characters</li>
            <li data-req="pattern">Letters, spaces, hyphens, apostrophes only</li>
          </ul>
        </div>
        
        <div class="form-group">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" id="email" name="email" class="form-control" required autocomplete="email">
          <ul class="requirements-list" id="email-req">
            <li data-req="format">Valid email format</li>
          </ul>
        </div>

        <div class="form-group">
          <label for="phone" class="form-label">Phone Number</label>
          <div class="phone-group">
            <select id="country-code" name="country-code" class="form-control" required>
              <option value="">Select your country</option>
            </select>
            <input type="tel" id="phone" name="phone" class="form-control" required
                   pattern="^[0-9\s\-()]+$" minlength="7" maxlength="15" autocomplete="tel">
          </div>
          <ul class="requirements-list" id="phone-req">
            <li data-req="length">7-15 digits</li>
            <li data-req="pattern">Numbers only</li>
          </ul>
        </div>
        
        <div class="form-group">
          <label for="password" class="form-label">Password</label>
          <div style="position: relative;">
            <input type="password" id="password" name="password" class="form-control" required
                   minlength="8" maxlength="64" autocomplete="new-password"
                   style="padding-right: 2.2em;">
            <i class="bi bi-eye-slash password-toggle" id="password-toggle"></i>
          </div>
          <ul class="requirements-list" id="password-req">
            <li data-req="length">At least 8 characters</li>
            <li data-req="uppercase">One uppercase letter</li>
            <li data-req="lowercase">One lowercase letter</li>
            <li data-req="number">One number</li>
            <li data-req="special">One special character</li>
          </ul>
        </div>

        <div class="checkbox-group">
          <div class="custom-checkbox">
            <input type="checkbox" id="terms" name="terms" required>
            <label for="terms">
              I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
            </label>
          </div>

          <div class="custom-checkbox">
            <input type="checkbox" id="promotions" name="promotions">
            <label for="promotions">
              I don't want to receive promotional offers
            </label>
          </div>
        </div>
        
        <button type="submit" class="submit-btn">Create Account</button>
      </form>
      
      <div class="login-link">
        Already have an account? <a href="login.php">Log In</a>
      </div>
    </div>
  </div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
  <script>
    $(document).ready(function() {
      // Password visibility toggle
      $('#password-toggle').on('click', function() {
        const passwordInput = $('#password');
        const type = passwordInput.attr('type') === 'password' ? 'text' : 'password';
        passwordInput.attr('type', type);
        
        // Toggle eye icon
        $(this).toggleClass('bi-eye-slash bi-eye');
      });
      
      const countrySelect = $('#country-code');
      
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
          
          // Initialize Select2
          countrySelect.select2({
            templateResult: formatCountryOption,
            templateSelection: formatCountrySelection,
            dropdownParent: $('.auth-container'),
            placeholder: 'Select your country',
            allowClear: true,
            matcher: matchCustom
          });

          // Custom matcher function for searching
          function matchCustom(params, data) {
            // If there are no search terms, return all of the data
            if ($.trim(params.term) === '') {
              return data;
            }

            // Skip if there's no data to search
            if (typeof data.text === 'undefined') {
              return null;
            }

            // Get the country data
            const option = $(data.element);
            const countryName = option.data('name') || '';
            const countryCode = option.data('code') || '';
            const dialCode = data.id || '';

            // Convert search term to lower case
            const searchTerm = params.term.toLowerCase();
            const cleanSearchTerm = searchTerm.replace('+', '');

            // Search in country name
            if (countryName.toLowerCase().indexOf(searchTerm) > -1) {
              return data;
            }

            // Search in country code
            if (countryCode.toLowerCase().indexOf(searchTerm) > -1) {
              return data;
            }

            // Search in dial code (with or without +)
            if (dialCode.replace('+', '').indexOf(cleanSearchTerm) > -1) {
              return data;
            }

            // Return `null` if the term should not be displayed
            return null;
          }
          
          // Handle country selection
          countrySelect.on('change', function() {
            const selected = $(this).find(':selected');
            if (selected.val()) {
              const countryName = selected.data('name');
              $('#phone').attr('placeholder', `Enter phone number for ${countryName}`);
            } else {
              $('#phone').attr('placeholder', '');
            }
          });
        })
        .catch(error => {
          console.error('Error loading country codes:', error);
          countrySelect.empty().append('<option value="">Error loading countries</option>');
        });

      // Live requirements feedback for each field
      function setReqStatus(list, req, status) {
        const item = list.querySelector(`[data-req="${req}"]`);
        if (!item) return;
        item.classList.remove('req-met', 'req-unmet', 'req-default');
        if (status === 'met') {
          item.classList.add('req-met');
          // Only add checkmark if not already present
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

      // Username
      const username = document.getElementById('username');
      const usernameReq = document.getElementById('username-req');
      username.addEventListener('input', function() {
        const val = username.value;
        setReqStatus(usernameReq, 'length', val.length >= 4 && val.length <= 20 ? 'met' : 'unmet');
        setReqStatus(usernameReq, 'alphanum', /^[a-zA-Z0-9]+$/.test(val) ? 'met' : 'unmet');
      });
      username.addEventListener('blur', function() {
        username.dispatchEvent(new Event('input'));
      });
      resetReqList(usernameReq);

      // Full Name
      const fullname = document.getElementById('fullname');
      const fullnameReq = document.getElementById('fullname-req');
      fullname.addEventListener('input', function() {
        const val = fullname.value;
        setReqStatus(fullnameReq, 'length', val.length >= 2 && val.length <= 50 ? 'met' : 'unmet');
        setReqStatus(fullnameReq, 'pattern', /^[a-zA-Z\s\-']+$/.test(val) ? 'met' : 'unmet');
      });
      fullname.addEventListener('blur', function() {
        fullname.dispatchEvent(new Event('input'));
      });
      resetReqList(fullnameReq);

      // Email
      const email = document.getElementById('email');
      const emailReq = document.getElementById('email-req');
      email.addEventListener('input', function() {
        const val = email.value;
        setReqStatus(emailReq, 'format', /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(val) ? 'met' : 'unmet');
      });
      email.addEventListener('blur', function() {
        email.dispatchEvent(new Event('input'));
      });
      resetReqList(emailReq);

      // Phone
      const phone = document.getElementById('phone');
      const phoneReq = document.getElementById('phone-req');
      phone.addEventListener('input', function() {
        const val = phone.value.replace(/\D/g, '');
        setReqStatus(phoneReq, 'length', val.length >= 7 && val.length <= 15 ? 'met' : 'unmet');
        setReqStatus(phoneReq, 'pattern', /^[0-9\s\-()]+$/.test(phone.value) ? 'met' : 'unmet');
      });
      phone.addEventListener('blur', function() {
        phone.dispatchEvent(new Event('input'));
      });
      resetReqList(phoneReq);

      // Password
      const password = document.getElementById('password');
      const passwordReq = document.getElementById('password-req');
      password.addEventListener('input', function() {
        const val = password.value;
        setReqStatus(passwordReq, 'length', val.length >= 8 ? 'met' : 'unmet');
        setReqStatus(passwordReq, 'uppercase', /[A-Z]/.test(val) ? 'met' : 'unmet');
        setReqStatus(passwordReq, 'lowercase', /[a-z]/.test(val) ? 'met' : 'unmet');
        setReqStatus(passwordReq, 'number', /\d/.test(val) ? 'met' : 'unmet');
        setReqStatus(passwordReq, 'special', /[!@#$%^&*()_+\-=\[\]{};':\"\\|,.<>\/?]/.test(val) ? 'met' : 'unmet');
      });
      password.addEventListener('blur', function() {
        password.dispatchEvent(new Event('input'));
      });
      resetReqList(passwordReq);

      // Real-time validation
      const inputs = document.querySelectorAll('input, select');
      inputs.forEach(input => {
        input.addEventListener('input', function() {
          validateInput(this);
        });
        input.addEventListener('blur', function() {
          validateInput(this);
        });
      });

      function validateInput(input) {
        const isValid = input.checkValidity();
        input.classList.toggle('is-invalid', !isValid);
        input.classList.toggle('is-valid', isValid && input.value.length > 0);
        
        // Special handling for phone group
        if (input.id === 'country-code' || input.id === 'phone') {
          const phoneGroup = input.closest('.phone-group');
          const countrySelect = document.getElementById('country-code');
          const phoneInput = document.getElementById('phone');
          const bothValid = countrySelect.value && phoneInput.value && phoneInput.checkValidity();
          
          phoneGroup.classList.toggle('is-invalid', !bothValid);
          phoneGroup.classList.toggle('is-valid', bothValid);
        }
      }

      // Form submission
      $('#signup-form').on('submit', async function(e) {
        e.preventDefault();
        
        // Trigger validation on all form elements
        const form = this;
        const formInputs = form.querySelectorAll('input, select');
        formInputs.forEach(input => validateInput(input));

        // Check if form is valid
        if (!form.checkValidity()) {
          // Show error messages
          $(form).addClass('was-validated');
          return;
        }
        
        if (!$('#terms').prop('checked')) {
          alert('Please accept the Terms of Service and Privacy Policy');
          return;
        }

        const formData = {
          username: $('#username').val().trim(),
          fullname: $('#fullname').val().trim(),
          email: $('#email').val().trim(),
          phone: {
            countryCode: $('#country-code').val(),
            number: $('#phone').val().trim()
          },
          password: $('#password').val(),
          acceptedTerms: $('#terms').prop('checked'),
          noPromotions: $('#promotions').prop('checked')
        };

        console.log('Form submitted with data:', formData);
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
</body>
</html>