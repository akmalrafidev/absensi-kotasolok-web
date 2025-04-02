<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // Get the authenticated user
        $user = $request->user();

        // Debug if user is authenticated and roles are passed correctly
        if (!$user) {
            return redirect()->route('login');
        }

        // Check the user's org unit and role
        $userRole = optional($user->orgUnit)->org_unit_name;  // or role_level if you're using that

        // If the user's role doesn't match any of the allowed roles, redirect
        if (!in_array($userRole, $roles)) {
            return redirect()->route('unauthorized');
        }

        return $next($request);
    }
}
