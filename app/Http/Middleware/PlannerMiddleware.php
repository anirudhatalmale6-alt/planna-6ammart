<?php

namespace App\Http\Middleware;

use App\CentralLogics\Helpers;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlannerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::guard('planner')->user() && Auth::guard('planner')->user()->is_logged_in == 0) {
            auth()->guard('planner')->logout();
        }

        if (Auth::guard('planner')->user()) {
            if (!Auth::guard('planner')->user()->status) {
                auth()->guard('planner')->logout();
                return redirect()->route('home');
            }

            if (session('login_remember_token') !== Auth::guard('planner')->user()?->login_remember_token) {
                $user_link = Helpers::get_login_url('planner_login_url');
                Auth::guard('planner')->logout();
                session()->invalidate();
                session()->regenerateToken();

                return redirect()->route('login', [$user_link])
                    ->withErrors(['Your session has expired. Please log in again.']);
            }
        }

        if (Auth::guard('planner')->check()) {
            if (!Auth::guard('planner')->user()?->onboarding_completed_at && !$request->routeIs('planner.profile.onboarding') && !$request->routeIs('planner.profile.complete-onboarding')) {
                return redirect()->route('planner.profile.onboarding');
            }
            return $next($request);
        }

        return redirect()->route('home');
    }
}