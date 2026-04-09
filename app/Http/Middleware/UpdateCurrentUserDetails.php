<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateCurrentUserDetails
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {

            $details = getUserDetails(); // your helper file

            $user = Auth::user();

            $user->current_ip = $details['ip'];
            $user->current_country = $details['country'];
            $user->current_city = $details['city'];
            $user->current_isp = $details['isp'];
            $user->current_browser = $details['browser'];
            $user->current_device = $details['device'];

            // $user->save();
        }

        return $next($request);
    }
}
