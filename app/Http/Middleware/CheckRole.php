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
        $user = $request->user();

        $userRole = optional($user->orgUnit)->name;

        $matches = collect($roles)->some(function ($role) use ($userRole) {
            return $userRole === $role || str_starts_with($userRole, $role);
        });

        if (!$user || !$matches) {
            return redirect()->route('unauthorized');
        }
    }
}
