<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\SystemSetting;
use Illuminate\Support\Facades\Auth;

class CheckSystemMaintenance
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Allow certain paths (Auth routes, Maintenance Toggle, Assets)
        if ($request->is('login') || $request->is('logout') || $request->is('register') || $request->is('admin/maintenance/toggle') || $request->is('_debugbar/*')) {
            return $next($request);
        }

        // Check if maintenance mode is enabled
        $maintenance = SystemSetting::where('key', 'maintenance_mode')->first();
        
        if ($maintenance && $maintenance->value === '1') {
            // If user is logged in
            if (Auth::check()) {
                // If user is admin (or coordinator/IT if desired), allow access
                if (Auth::user()->role === 'admin') {
                    return $next($request);
                }

                // If logged in but not admin, force logout
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }
            
            // Otherwise, show maintenance view
            return response()->view('errors.maintenance', [], 503);
        }

        return $next($request);
    }
}
