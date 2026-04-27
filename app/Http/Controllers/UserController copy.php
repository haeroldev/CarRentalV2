<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Handle user login.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function login(Request $request)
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
     * Store a newly created user in the database.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function storeUser(Request $request)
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
     *
     * @return \Illuminate\Http\Response
     */
    public function logout()
    {
        auth()->logout();
        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }

    /**
     * Create a new user directly (can be used for programmatic user creation).
     *
     * @param array $data
     * @return User
     */
    public function createUser(array $data)
    {
        return User::create([
            'firstname' => $data['firstname'] ?? $data['first_name'],
            'lastname' => $data['lastname'] ?? $data['last_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
