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
	
	<!-- Google Sign-In SDK -->
	<script async src="https://accounts.google.com/gsi/client"></script>
	<!-- Facebook SDK -->
	<div id="fb-root"></div>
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
				<button type="button" id="googleLoginBtn" class="social-btn btn-google" onclick="handleGoogleLogin()" style="display: block; width: 100%; padding: 12px 20px;">
					<svg class="google-icon" viewBox="0 0 24 24" width="18" height="18" style="display: inline-block; margin-right: 8px;">
						<path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
						<path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
						<path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
						<path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
					</svg>
					Continue with Google
				</button>
				<button type="button" id="facebookLoginBtn" class="social-btn btn-facebook" onclick="handleFacebookLogin()" style="display: block; width: 100%; padding: 12px 20px;">
					<i class="bi bi-facebook" style="margin-right: 8px;"></i>
					Continue with Facebook
				</button>
			</div>
			
            
		</form>
	</div>

	<script>
		// Store Google Client ID
		const GOOGLE_CLIENT_ID = '{{ env("GOOGLE_CLIENT_ID") }}';
		const FACEBOOK_APP_ID = '{{ env("FACEBOOK_APP_ID") }}';

		// ============================================
		// PASSWORD VISIBILITY TOGGLE
		// ============================================
		document.addEventListener('DOMContentLoaded', function() {
			const passwordField = document.getElementById('password');
			const togglePassword = document.getElementById('toggle');

			if (togglePassword && passwordField) {
				togglePassword.addEventListener('click', function() {
					const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
					passwordField.setAttribute('type', type);
					
					this.classList.toggle('bi-eye-slash-fill');
					this.classList.toggle('bi-eye-fill');
				});
			}
		});

		// ============================================
		// GOOGLE SIGN-IN INITIALIZATION
		// ============================================
		function initializeGoogleSignIn() {
			if (typeof google === 'undefined' || !google.accounts) {
				console.warn('Google SDK not loaded yet, retrying...');
				setTimeout(initializeGoogleSignIn, 500);
				return;
			}

			if (!GOOGLE_CLIENT_ID || GOOGLE_CLIENT_ID.includes('your_google')) {
				console.warn('Google Client ID not configured');
				return;
			}

			try {
				// Initialize the Google ID Services
				google.accounts.id.initialize({
					client_id: GOOGLE_CLIENT_ID,
					callback: handleGoogleSignInResponse,
					auto_select: false
				});

				console.log('Google Sign-In initialized successfully');
			} catch (error) {
				console.error('Failed to initialize Google Sign-In:', error);
			}
		}

		// Handle Google Sign-In Response
		function handleGoogleSignInResponse(response) {
			console.log('Google Sign-In successful');
			if (response.credential) {
				submitSocialLogin('google', response.credential);
			} else {
				alert('Google Sign-In failed. Please try again.');
			}
		}

		// Trigger Google Sign-In
		function handleGoogleLogin() {
			if (typeof google === 'undefined' || !google.accounts) {
				alert('Google SDK not loaded. Please refresh the page.');
				return;
			}

			if (!GOOGLE_CLIENT_ID || GOOGLE_CLIENT_ID.includes('your_google')) {
				alert('Google Login is not configured. Please add your Google Client ID to the .env file.');
				return;
			}

			try {
				// Use the prompt method to show Google One Tap or sign-in UI
				google.accounts.id.prompt((notification) => {
					if (notification.isNotDisplayed()) {
						console.log('One Tap prompt not displayed');
					}
				});
			} catch (error) {
				console.error('Google Sign-In Error:', error);
				alert('Failed to trigger Google Sign-In. Please try again.');
			}
		}

		// ============================================
		// FACEBOOK LOGIN FUNCTION
		// ============================================
		function handleFacebookLogin() {
			if (!FACEBOOK_APP_ID || FACEBOOK_APP_ID.includes('your_facebook')) {
				alert('Facebook Login is not configured. Please add your Facebook App ID to the .env file.');
				return;
			}

			try {
				// Initialize Facebook SDK
				window.fbAsyncInit = function() {
					FB.init({
						appId: FACEBOOK_APP_ID,
						xfbml: true,
						version: 'v18.0'
					});

					// Trigger Facebook Login
					FB.login(function(response) {
						if (response.authResponse) {
							// User is logged in and has granted permission
							FB.api('/me', {fields: 'id,name,email,picture'}, function(user) {
								submitSocialLogin('facebook', response.authResponse.accessToken, user);
							});
						} else {
							alert('Facebook login was cancelled.');
						}
					}, {scope: 'public_profile,email'});
				};

				// Load the Facebook SDK if not already loaded
				if (typeof FB === 'undefined') {
					(function(d, s, id) {
						var js, fjs = d.getElementsByTagName(s)[0];
						if (d.getElementById(id)) return;
						js = d.createElement(s); 
						js.id = id;
						js.src = "https://connect.facebook.net/en_US/sdk.js";
						fjs.parentNode.insertBefore(js, fjs);
					}(document, 'script', 'facebook-jssdk'));
				}
			} catch (error) {
				console.error('Facebook Login Error:', error);
				alert('Failed to initialize Facebook Login. Please try again.');
			}
		}

		// ============================================
		// SUBMIT SOCIAL LOGIN TO BACKEND
		// ============================================
		function submitSocialLogin(provider, token, userData = null) {
			console.log('Submitting ' + provider + ' login...');
			
			// Show loading state
			const btn = provider === 'google' 
				? document.getElementById('googleLoginBtn') 
				: document.getElementById('facebookLoginBtn');
			
			if (btn) {
				btn.disabled = true;
				btn.innerText = 'Processing...';
			}

			// Prepare form data
			const formData = new FormData();
			formData.append('provider', provider);
			formData.append('token', token);
			if (userData) {
				formData.append('user_data', JSON.stringify(userData));
			}
			
			// Get CSRF token
			const csrfToken = document.querySelector('input[name="_token"]');
			if (csrfToken) {
				formData.append('_token', csrfToken.value);
			}

			// Send to backend
			fetch('{{ route("login.social") }}', {
				method: 'POST',
				body: formData
			})
			.then(response => response.json())
			.then(data => {
				if (data.success) {
					console.log('Login successful, redirecting...');
					window.location.href = data.redirect_url || '{{ route("Dashboard") }}';
				} else {
					alert('Login failed: ' + (data.message || 'Unknown error'));
					if (btn) {
						btn.disabled = false;
						btn.innerText = 'Continue with ' + provider.charAt(0).toUpperCase() + provider.slice(1);
					}
				}
			})
			.catch(error => {
				console.error('Error during login:', error);
				alert('An error occurred: ' + error.message);
				if (btn) {
					btn.disabled = false;
					btn.innerText = 'Continue with ' + provider.charAt(0).toUpperCase() + provider.slice(1);
				}
			});
		}

		// Initialize Google Sign-In when page loads
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', initializeGoogleSignIn);
		} else {
			initializeGoogleSignIn();
		}

		// Also try to initialize when window loads
		window.addEventListener('load', initializeGoogleSignIn);
	</script>
</body>
</html>
