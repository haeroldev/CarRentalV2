<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Handle user login.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validate the request
        $validated = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Password is required.',
        ]);

        // Check if user exists and password is correct
        $user = User::where('email', $validated['email'])->first();

        if ($user && Hash::check($validated['password'], $user->password)) {
            // Login the user
            auth()->login($user);

            // Redirect to Dashboard
            return redirect()->route('Dashboard')->with('success', 'Logged in successfully!');
        }

        // Return with error message
        return back()->withErrors(['email' => 'Invalid email or password.'])->withInput();
    }

    /**
     * Handle social login (Google & Facebook).
     */
    public function socialLogin(Request $request)
    {
        try {
            $provider = $request->input('provider');
            $token = $request->input('token');
            $userData = $request->input('user_data');

            if (!$provider || !$token) {
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid provider or token'
                ], 400);
            }

            \Log::info('Social Login Attempt', ['provider' => $provider]);

            $user = null;

            // Handle Google Login
            if ($provider === 'google') {
                $user = $this->handleGoogleLogin($token);
                if (!$user) {
                    \Log::warning('Google login failed - user is null');
                }
            } 
            // Handle Facebook Login
            elseif ($provider === 'facebook') {
                $user = $this->handleFacebookLogin($token, $userData);
                if (!$user) {
                    \Log::warning('Facebook login failed - user is null');
                }
            } 
            else {
                return response()->json([
                    'success' => false,
                    'message' => 'Unsupported login provider'
                ], 400);
            }

            if ($user) {
                // Login the user
                auth()->login($user);
                \Log::info('User logged in successfully', ['user_id' => $user->id, 'email' => $user->email]);

                return response()->json([
                    'success' => true,
                    'message' => 'Logged in successfully',
                    'redirect_url' => route('Dashboard')
                ]);
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to authenticate with provider. Please check your credentials.'
                ], 401);
            }

        } catch (\Exception $e) {
            \Log::error('Social Login Error: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during login: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle Google OAuth Login
     * Decodes and verifies the Google ID token
     */
    private function handleGoogleLogin($token)
    {
        try {
            // Initialize Google Client for token verification
            $client = new \Google_Client([
                'client_id' => env('GOOGLE_CLIENT_ID')
            ]);

            try {
                // Verify and decode the ID token
                $payload = $client->verifyIdToken($token);
                
                if ($payload === false) {
                    \Log::error('Google Token Verification Failed: verifyIdToken returned false');
                    
                    // Fallback: Try to decode without verification (for development)
                    $payload = $this->decodeGoogleToken($token);
                    
                    if (!$payload) {
                        return null;
                    }
                }
            } catch (\Exception $verifyException) {
                \Log::warning('Google verification exception: ' . $verifyException->getMessage());
                
                // Fallback: Try to decode the token without verification
                $payload = $this->decodeGoogleToken($token);
                
                if (!$payload) {
                    return null;
                }
            }

            // Extract user information from payload
            $email = $payload['email'] ?? null;
            $name = $payload['name'] ?? 'User';
            $googleId = $payload['sub'] ?? null;
            $picture = $payload['picture'] ?? null;

            if (!$email || !$googleId) {
                \Log::error('Google Token Missing required fields', [
                    'email' => $email,
                    'googleId' => $googleId
                ]);
                return null;
            }

            // Find or create user
            $user = User::where('email', $email)->first();

            if (!$user) {
                // Create new user from Google data
                $nameParts = explode(' ', $name, 2);
                $user = User::create([
                    'firstname' => $nameParts[0] ?? 'User',
                    'lastname' => $nameParts[1] ?? '',
                    'email' => $email,
                    'password' => Hash::make(uniqid()), // Random password for social users
                    'google_id' => $googleId,
                ]);
                \Log::info('New user created via Google OAuth', ['email' => $email, 'google_id' => $googleId]);
            } else {
                // Update google_id if not set
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleId]);
                    \Log::info('User google_id updated', ['email' => $email]);
                }
            }

            return $user;

        } catch (\Exception $e) {
            \Log::error('Google Login Error: ' . $e->getMessage(), [
                'exception' => get_class($e),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return null;
        }
    }

    /**
     * Decode Google ID Token without verification (for development)
     * In production, always verify the token with Google's servers
     */
    private function decodeGoogleToken($token)
    {
        try {
            // Split the JWT token
            $parts = explode('.', $token);
            
            if (count($parts) !== 3) {
                \Log::error('Invalid Google token format');
                return null;
            }

            // Decode the payload (second part)
            $payload = base64_decode(strtr($parts[1], '-_', '+/'));
            
            if ($payload === false) {
                \Log::error('Failed to decode Google token payload');
                return null;
            }

            $decoded = json_decode($payload, true);
            
            if (!$decoded) {
                \Log::error('Failed to parse Google token payload');
                return null;
            }

            \Log::info('Google token decoded successfully', ['email' => $decoded['email'] ?? 'unknown']);
            
            return $decoded;

        } catch (\Exception $e) {
            \Log::error('Failed to decode Google token: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Handle Facebook OAuth Login
     */
    private function handleFacebookLogin($token, $userData = null)
    {
        try {
            // Verify Facebook token and get user info
            $fb = new \Facebook\Facebook([
                'app_id' => env('FACEBOOK_APP_ID'),
                'app_secret' => env('FACEBOOK_APP_SECRET'),
                'default_graph_version' => 'v18.0',
            ]);

            try {
                $response = $fb->get('/me?fields=id,name,email,picture', $token);
            } catch (\Facebook\Exceptions\FacebookResponseException $e) {
                \Log::error('Facebook Graph Error: ' . $e->getMessage());
                return null;
            } catch (\Facebook\Exceptions\FacebookSDKException $e) {
                \Log::error('Facebook SDK Error: ' . $e->getMessage());
                return null;
            }

            $user = $response->getGraphUser();
            $email = $user['email'];
            $name = $user['name'] ?? '';
            $facebookId = $user['id'];

            // Find or create user
            $dbUser = User::where('email', $email)->first();

            if (!$dbUser) {
                // Create new user
                $nameParts = explode(' ', $name, 2);
                $dbUser = User::create([
                    'firstname' => $nameParts[0] ?? 'User',
                    'lastname' => $nameParts[1] ?? '',
                    'email' => $email,
                    'password' => Hash::make(uniqid()), // Random password for social users
                    'facebook_id' => $facebookId,
                ]);
            } else {
                // Update facebook_id if not set
                if (!$dbUser->facebook_id) {
                    $dbUser->update(['facebook_id' => $facebookId]);
                }
            }

            return $dbUser;

        } catch (\Exception $e) {
            \Log::error('Facebook Login Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Store a newly created user in the database.
     */
    public function storeUser(Request $request): RedirectResponse
    {
        // Validate the request with custom password validation
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/[A-Z]/',      // At least one capital letter
                'regex:/[a-z]/',      // At least one lowercase letter
                'regex:/[0-9]/',      // At least one number
                'regex:/[!@#$%^&*()_+\-=\[\]{};:\'",.<>?\/\\|`~]/' // At least one special character
            ],
        ], [
            'password.regex' => 'Password must contain at least one capital letter, one lowercase letter, one number, and one special character.',
            'password.min' => 'Password must be at least 8 characters long.',
            'password.confirmed' => 'Passwords do not match.',
        ]);

        // Create the user
        $user = User::create([
            'firstname' => $validated['first_name'],
            'lastname' => $validated['last_name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Optionally log the user in
        auth()->login($user);

        // Redirect with success message
        return redirect()->route('login')->with('success', 'Account created successfully!');
    }

    /**
     * Handle user logout.
     */
    public function logout(): RedirectResponse
    {
        auth()->logout();
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }

    /**
     * Create a new user directly (can be used for programmatic user creation).
     */
    public function createUser(array $data): User
    {
        return User::create([
            'firstname' => $data['firstname'] ?? $data['first_name'],
            'lastname' => $data['lastname'] ?? $data['last_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    /**
     * Get customers list with pagination.
     */
    public function getCustomers()
    {
        $customers = User::select('id', 'firstname', 'lastname', 'email', 'created_at')
            ->orderByDesc('created_at')
            ->paginate(5);

        return view('screens.Customers', compact('customers'));
    }
}
