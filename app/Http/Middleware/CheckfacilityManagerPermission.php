<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckFacilityManagerPermission
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Super Admin and Admin have full access
        if (in_array($user->role, ['super_admin', 'admin'])) {
            return $next($request);
        }

        // Facility Manager needs to check permissions
        if ($user->role === 'facility_manager') {
            $booking = $request->route('booking');
            
            if ($booking) {
                // Check if facility manager has permission for this booking's facility
                $hasPermission = $user->facilityPermissions()
                    ->where('facility_id', $booking->facility_id)
                    ->where('can_approve', true)
                    ->exists();

                if (!$hasPermission) {
                    abort(403, 'You do not have permission to manage this facility.');
                }
            }
        } else {
            abort(403, 'Unauthorized access.');
        }

        return $next($request);
    }
}