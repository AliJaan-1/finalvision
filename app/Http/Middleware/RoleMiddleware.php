<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        
        if (!Auth::check()) {
            return redirect('/login');
        }
        

        $roles = array_map('trim', explode('|', $role));
        $userRole = strtolower(Auth::user()->role);
        $normalizedRoles = array_map('strtolower', array_filter($roles));

        if (!in_array($userRole, $normalizedRoles, true)) {
            abort(403, 'Unauthorized');
        }

        return $next($request);
    }
}
