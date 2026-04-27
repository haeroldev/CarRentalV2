<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
	
			<!--
		<link rel="stylesheet" type="text/css" href="css/bootstrap.min.css">
			
	<link href="[cdn.jsdelivr.net](https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css)" rel="stylesheet">-->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
	<link rel="stylesheet" href="{{ asset('css/common.css') }}">
	<link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
	<div class="wrapper">
		<form action="{{ route('login') }}" method="POST">
			@csrf
			<div class="imagewrapper"><img src="{{ asset('images/carlog.png') }}"></div>
			<br>
			<div class="input-box">
				<input type="email" name="email" value="{{ old('email') }}" required>
				<label>Email</label>
				<i class="bi bi-person-fill"></i>
			</div> 
			<div class="input-box">
				<input type="password" name="password" id="password" required>
				<label>Password</label>
				<i class="bi bi-eye-slash-fill" id="toggle"></i>
			</div> 
			@if($errors->any())
				<div class="alert alert-danger" style="color: #ff6b6b; font-size: 13px; margin-bottom: 15px;">
					@foreach($errors->all() as $error)
						<p>{{ $error }}</p>
					@endforeach
				</div>
			@endif
			<div class="remember-forgot">
				<label>
					<input type="checkbox" name="checkbox"> Remember Me
				</label>
				<a href="#">Forgot password</a>
			</div>
			<button type="submit" class="btn">Login</button>
			<div class="register-link">
				<p>Don't have an account? <a href="{{ route('signup') }}">Sign Up</a></p>
			</div>

            <div class="divider">
				<span>or</span>
			</div>
			
			<!-- Social Login Buttons -->
			<div class="social-login">
				<a href="#" class="social-btn btn-google">
					<svg class="google-icon" viewBox="0 0 24 24">
						<path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
						<path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
						<path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
						<path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
					</svg>
					Continue with Google
				</a>
				<a href="#" class="social-btn btn-facebook">
					<i class="bi bi-facebook"></i>
					Continue with Facebook
				</a>
			</div>
			
            
		</form>
	</div>

	<script>
		const passwordField = document.getElementById('password');
		const togglePassword = document.getElementById('toggle');

		togglePassword.addEventListener('click', function() {
			const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
			passwordField.setAttribute('type', type);
			
			this.classList.toggle('bi-eye-slash-fill');
			this.classList.toggle('bi-eye-fill');
		});
	</script>
</body>
</html>
