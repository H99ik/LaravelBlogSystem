<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Usage examples:
     *   ->middleware('role:admin')
     *   ->middleware('role:admin|editor')
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Not logged in → go to login (instead of 403)
        if (! $request->user()) {
            return redirect()->route('login');
        }

        // Support single "admin|editor" arg and variadic args
        if (count($roles) === 1 && is_string($roles[0]) && str_contains($roles[0], '|')) {
            $roles = explode('|', $roles[0]);
        }

        // Normalize roles and user's role
        $allowed   = array_map(fn ($r) => strtolower(trim($r)), $roles);
        $userRole  = strtolower((string) ($request->user()->role ?? ''));

        if ($userRole === '' || ! in_array($userRole, $allowed, true)) {
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}