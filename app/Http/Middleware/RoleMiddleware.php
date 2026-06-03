<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $userRole = Auth::user()->role;

        // Admin has access to all routes
        if ($userRole === 'admin') {
            return $next($request);
        }

        // Check if user has the required role
        if ($userRole === $role) {
            return $next($request);
        }

        // If not authorized, redirect to home
        return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
    }
}
