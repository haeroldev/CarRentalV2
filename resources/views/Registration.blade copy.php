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
            <div class="error-messages">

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
                <input type="password" name="password" required>
                <label>Password</label>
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
</script>

</body>
</html>
