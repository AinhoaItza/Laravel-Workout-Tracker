<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function index()
    {
        return view('auth.login');
    }

    /**
     * Handle login attempt
     */
    public function login(Request $request)
    {
        // Get user details from form
        $userDetails = [
            "email" => $request->email,
            "password" => $request->password
        ];

        // Attempt to authenticate
        if (Auth::attempt($userDetails)) {
            // Success - regenerate session (security)
            $request->session()->regenerate();
            
            // Redirect to workouts
            return redirect('/workouts');
        }
        
        // Failed - redirect back with error
        return back()->with('error', 'Invalid email or password');
    }

    /**
     * Handle logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    /**
     * Show the registration form
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration
     */
    public function register(Request $request)
    {
        // Validate input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Auto-hashed by model
        ]);

        // Login the user automatically
        Auth::login($user);

        // Redirect to workouts
        return redirect('/workouts');
    }
}