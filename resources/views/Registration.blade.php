<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta-name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2 Column Signup Page</title>
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/reg.css') }}">
      <!--  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Toastr CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

</head>
<body>

<div class="wrapper">

    <!-- LEFT COLUMN -->
    <div class="left-column">
        <img src="{{ asset('images/carlog.png') }}" alt="Logo">
        <h1>Bite of Quezon</h1>
        <p>Create your account to get started.</p>
    </div>

    <!-- RIGHT COLUMN -->
    <div class="right-column">
        <form class="signup-form" action="{{ route('register.storeUser') }}" method="POST">
            @csrf
            <h2>Create Account</h2>

            <div class="name-group">
                <div class="input-box">
                    <input type="text" name="first_name" required value="{{ old('first_name') }}">
                    <label>First Name</label>
                </div>

                <div class="input-box">
                    <input type="text" name="last_name" required value="{{ old('last_name') }}">
                    <label>Last Name</label>
                </div>
            </div>

            <div class="input-box">
                <input type="email" name="email" required value="{{ old('email') }}">
                <label>Email Address</label>
            </div>

            <div class="input-box">
                <input type="password" name="password" id="password" required>
                <label>Password</label>
            </div>

            <!-- Password Requirements -->
            <div class="password-requirements">
                <p class="requirements-title">Password Requirements:</p>
                <ul class="requirements-list">
                    <li id="req-length" class="requirement">
                        <span class="requirement-icon">✗</span>
                        At least 8 characters
                    </li>
                    <li id="req-uppercase" class="requirement">
                        <span class="requirement-icon">✗</span>
                        At least one capital letter (A-Z)
                    </li>
                    <li id="req-lowercase" class="requirement">
                        <span class="requirement-icon">✗</span>
                        At least one lowercase letter (a-z)
                    </li>
                    <li id="req-number" class="requirement">
                        <span class="requirement-icon">✗</span>
                        At least one number (0-9)
                    </li>
                    <li id="req-special" class="requirement">
                        <span class="requirement-icon">✗</span>
                        At least one special character (!@#$%^&*etc.)
                    </li>
                </ul>
            </div>

            <!-- Password Strength Indicator -->
            <div class="password-strength">
                <label>Password Strength:</label>
                <div class="strength-meter">
                    <div class="strength-meter-fill" id="strengthMeter"></div>
                </div>
                <p class="strength-text" id="strengthText">Enter a password</p>
            </div>

            <div class="input-box">
                <input type="password" name="password_confirmation" required>
                <label>Confirm Password</label>
            </div>

            <button type="submit" class="btn">Sign Up</button>

            <p class="login-text">
                Already have an account? <a href="{{ route('login') }}">Login</a>
            </p>
        </form>
    </div>

</div>

<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    // Configure toastr
    toastr.options = {
        "closeButton": true,
        "debug": false,
        "newestOnTop": true,
        "progressBar": true,
        "positionClass": "toast-bottom-right",
        "preventDuplicates": true,
        "onclick": null,
        "showDuration": "3000",
        "hideDuration": "3000",
        "timeOut": "5000",
        "extendedTimeOut": "1000",
        "showEasing": "swing",
        "hideEasing": "linear",
        "showMethod": "fadeIn",
        "hideMethod": "fadeOut"
    };

    // Display errors as toast messages
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            toastr.error('{{ $error }}');
        @endforeach
    @endif

    // Display success message
    @if (session('success'))
        toastr.success('{{ session('success') }}');
    @endif

    // Password Strength Checker
    const passwordInput = document.getElementById('password');
    const strengthMeter = document.getElementById('strengthMeter');
    const strengthText = document.getElementById('strengthText');

    const requirements = {
        length: document.getElementById('req-length'),
        uppercase: document.getElementById('req-uppercase'),
        lowercase: document.getElementById('req-lowercase'),
        number: document.getElementById('req-number'),
        special: document.getElementById('req-special')
    };

    function checkPasswordRequirements(password) {
        const checks = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /[0-9]/.test(password),
            special: /[!@#$%^&*()_+\-=\[\]{};:'"",.<>?\/\\|`~]/.test(password)
        };

        // Update requirement UI
        Object.keys(checks).forEach(key => {
            const element = requirements[key];
            if (checks[key]) {
                element.classList.add('met');
                element.querySelector('.requirement-icon').textContent = '✓';
            } else {
                element.classList.remove('met');
                element.querySelector('.requirement-icon').textContent = '✗';
            }
        });

        // Calculate strength
        const metRequirements = Object.values(checks).filter(Boolean).length;
        let strength = 'Weak';
        let strengthPercent = 0;
        let strengthColor = '#d32f2f';

        if (metRequirements === 0) {
            strength = 'Enter a password';
            strengthPercent = 0;
        } else if (metRequirements <= 2) {
            strength = 'Weak';
            strengthPercent = 30;
            strengthColor = '#d32f2f';
        } else if (metRequirements <= 3) {
            strength = 'Medium';
            strengthPercent = 60;
            strengthColor = '#f57c00';
        } else if (metRequirements === 4) {
            strength = 'Strong';
            strengthPercent = 85;
            strengthColor = '#388e3c';
        } else if (metRequirements === 5) {
            strength = 'Very Strong';
            strengthPercent = 100;
            strengthColor = '#1976d2';
        }

        // Update strength meter
        strengthMeter.style.width = strengthPercent + '%';
        strengthMeter.style.backgroundColor = strengthColor;
        strengthText.textContent = strength;
        strengthText.style.color = strengthColor;
    }

    // Add event listener to password input
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            checkPasswordRequirements(this.value);
        });

        // Initial check
        checkPasswordRequirements(passwordInput.value);
    }
</script>

</body>
</html>
