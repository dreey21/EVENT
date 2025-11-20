<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventViewerActions
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // If user is a viewer and trying to make changes
        if ($user->role === 'viewer' && !$request->isMethod('GET')) {
            return response()->json([
                'success' => false,
                'message' => 'Viewers have read-only access.'
            ], 403);
        }

        return $next($request);
    }
}