<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle post-login authenticated actions.
     * Updates current user IP, location, ISP, browser, device.
     */
    protected function authenticated(Request $request, $user)
    {
        // Get accurate IP
        $ip = getUserIP();

        // Get location + ISP from IP
        $details = getLocationFromIP($ip);

        // Update current details
        $user->update([
            'current_ip' => $ip,
            'current_country' => $details['country'] ?? null,
            'current_city' => $details['city'] ?? null,
            'current_isp' => $details['isp'] ?? null,
            'current_browser' => getBrowser(),
            'current_device' => getDeviceType(),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // Attempt login
        $request->authenticate();

        // Regenerate session
        $request->session()->regenerate();

        // Call authenticated to update current IP / location
        $this->authenticated($request, $request->user());

        // Redirect based on user type
        if ($request->user()->userType === "admin") {
            return redirect('/admin/dashboard');
        }

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}