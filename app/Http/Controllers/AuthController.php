<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\WelcomeEmail;
use App\Mail\NewUserRegistrationEmail;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed|regex:/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)/',
            'referral_code' => 'nullable|string|exists:users,referral_code',
        ], [
            'password.regex' => 'Password must contain at least one uppercase, lowercase letter and number',
        ]);

        $referredBy = null;
        if ($request->referral_code) {
            $referrer = User::where('referral_code', $request->referral_code)->first();
            if ($referrer) {
                $referredBy = $referrer->id;
            }
        }

        $user = User::create([
            'name' => strip_tags($request->name),
            'email' => strtolower(trim($request->email)),
            'password' => Hash::make($request->password),
            'role' => 'user',
            'balance' => 0.00,
            'referred_by' => $referredBy,
        ]);

        if ($referredBy && $user->referrer) {
            $settings = \App\Models\ReferralSettings::getSettings();
            if ($settings->is_active && $settings->referee_bonus > 0) {
                $user->balance += $settings->referee_bonus;
                $user->save();
            }
        }

        // Send welcome email to user
        try {
            Mail::to($user->email)->send(new WelcomeEmail($user));
        } catch (\Exception $e) {
            // Silently fail if email sending fails
        }

        // Send notification to admin
        try {
            $adminEmail = config('mail.from.address', 'admin@socialviralhub.com');
            Mail::to($adminEmail)->send(new NewUserRegistrationEmail($user));
        } catch (\Exception $e) {
            // Silently fail if email sending fails
        }

        Auth::login($user);

        return redirect()->route('dashboard');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = strtolower(trim($request->email));
        $throttleKey = 'login:' . $email . '|' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($throttleKey, 5, 1)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()->withErrors([
                'email' => 'Too many login attempts. Please try again in ' . ceil($seconds / 60) . ' minutes.',
            ]);
        }

        $user = User::where('email', $email)->first();
        
        if ($user && $user->isLocked()) {
            return back()->withErrors([
                'email' => 'Account is temporarily locked due to too many failed attempts.',
            ]);
        }

        if (Auth::attempt(['email' => $email, 'password' => $request->password], $request->filled('remember'))) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();
            
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('dashboard');
        }

        RateLimiter::hit($throttleKey, 60);

        if ($user) {
            $user->incrementFailedAttempts();
            if ($user->failed_attempts >= 5) {
                $user->lockAccount();
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}