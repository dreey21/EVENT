<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Handle variable number of parameters
        Log::info('RoleMiddleware RECEIVING:', [
            'raw_parameters' => $roles,
            'parameter_count' => count($roles),
            'first_param' => $roles[0] ?? null,
        ]);
        
        if (!Auth::check()) {
            return redirect('/login');
        }

        // If single parameter with commas, split it
        if (count($roles) === 1 && str_contains($roles[0], ',')) {
            $allowedRoles = explode(',', $roles[0]);
        } else {
            // Multiple parameters passed separately
            $allowedRoles = $roles;
        }
        
        $allowedRoles = array_map('trim', $allowedRoles); // Trim whitespace
        
        $userRole = Auth::user()->role;

        Log::info('RoleMiddleware Debug:', [
            'user_id' => Auth::id(),
            'user_email' => Auth::user()->email,
            'user_role' => $userRole,
            'allowed_roles' => $allowedRoles,
            'role_match' => in_array($userRole, $allowedRoles),
        ]);

        if (!in_array($userRole, $allowedRoles)) {
            Auth::logout();
            return redirect('/login')->withErrors(['access' => 'Access denied.']);
        }

        return $next($request);
    }
}