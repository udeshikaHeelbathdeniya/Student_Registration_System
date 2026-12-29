<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Student Registration Form
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Handle Student Registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'student_id' => 'required|string|max:50',
            'department' => 'required|string|max:100',
            'email'      => 'required|email|max:255|unique:users,email',
            'phone'      => 'required|string|max:20',
            'username'   => 'required|string|max:50|unique:users,username',
            'password'   => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name'       => $validated['name'],
            'student_id' => $validated['student_id'],
            'department' => $validated['department'],
            'email'      => $validated['email'],
            'phone'      => $validated['phone'] ?? null,
            'username'   => $validated['username'],
            'password'   => Hash::make($validated['password']),
            'role'       => 'student',
            'status'     => 'pending', // Admin approval required
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please wait for Admin approval before logging in.');
    }

    // Shared Login Form (for both Student & Admin)
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('survey.index')
                : redirect()->route('student.dashboard');
        }

        return view('auth.login');
    }

    // Handle Login with Username + Password
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $credentials['username'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => 'Invalid username or password.']);
        }

        // Check if student is approved by Admin
        if (! $user->isAdmin() && $user->status !== 'approved') {
            $message = $user->status === 'rejected'
                ? 'Your account has been rejected by the Admin.'
                : 'Your account is still pending Admin approval.';

            return back()
                ->withInput($request->only('username'))
                ->withErrors(['username' => $message]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $user->isAdmin()
            ? redirect()->route('survey.index')
            : redirect()->route('student.dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
