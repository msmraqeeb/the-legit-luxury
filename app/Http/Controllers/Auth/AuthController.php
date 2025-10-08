<?php
// app/Http/Controllers/Auth/AuthController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User; // <-- Import User model
use Illuminate\Support\Facades\Hash; // <-- Import Hashing library
use Illuminate\Support\Facades\Auth; // <-- Import Authentication library

class AuthController extends Controller
{
    // --- REGISTRATION ---

    /**
     * Show the registration form.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle the registration form submission.
     */
    public function register(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // 2. Create the new user
        $user = User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password), // Hash the password securely
        ]);

        // 3. Log the user in automatically
        Auth::login($user);

        // 4. Redirect to the admin dashboard
        return redirect()->route('admin.dashboard');
    }

    // --- LOGIN ---

    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle the login form submission.
     */
    public function login(Request $request)
    {
        // 1. Validate the form data
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // 2. Attempt to authenticate the user
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate(); // Regenerate session to prevent session fixation
            return redirect()->intended(route('admin.dashboard')); // Redirect to intended page or dashboard
        }

        // 3. If authentication fails, redirect back with an error
        return back()->with('error', 'The provided credentials do not match our records.');
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/'); // Redirect to homepage after logout
    }
}