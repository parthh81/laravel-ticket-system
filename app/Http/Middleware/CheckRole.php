<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Required to check the logged-in user

class CheckRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. If the user is not logged in, redirect them to the login screen
        if (!Auth::check()) {
            return redirect('/login');
        }

        // 2. If their assigned role is NOT in the list of allowed roles, block them
        if (!in_array(Auth::user()->role, $roles)) {
            abort(403, 'Unauthorized action. You do not have the right permissions.');
        }

        // 3. If they pass the checks, allow the request to proceed
        return $next($request);
    }
}