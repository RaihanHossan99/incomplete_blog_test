<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate user input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::min(1)],
        ]);

        // Get user IP and details from helpers.php
        $ip = getUserIP();                  // Accurate IP
        $details = getLocationFromIP($ip);       // Country, City, ISP
        $browser = getBrowser();            // Browser Name
        $device = getDeviceType();              // Device Type

        // Create the user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),

            // Registration info (permanent)
            'register_ip' => $ip,
            'register_country' => $details['country'] ?? null,
            'register_city' => $details['city'] ?? null,
            'register_isp' => $details['isp'] ?? null,
            'register_browser' => $browser,
            'register_device' => $device,

            // Current info (same at registration)
            'current_ip' => $ip,
            'current_country' => $details['country'] ?? null,
            'current_city' => $details['city'] ?? null,
            'current_isp' => $details['isp'] ?? null,
            'current_browser' => $browser,
            'current_device' => $device,
        ]);

        // Fire registered event
        event(new Registered($user));

        // Login the user
        Auth::login($user);

        // Redirect to dashboard or home
        return redirect()->route('dashboard');
    }
}