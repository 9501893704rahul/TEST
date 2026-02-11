<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is not authenticated
        if (!Auth::check()) {
            // Store the intended URL for redirect after login (only if session is started)
            try {
                if ($request->hasSession()) {
                    $request->session()->put('url.intended', $request->fullUrl());
                }
            } catch (\Exception $e) {
                // Session not available, continue without storing intended URL
                \Log::debug('AdminAuth: Could not store intended URL - ' . $e->getMessage());
            }
            
            // Redirect to login page
            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
