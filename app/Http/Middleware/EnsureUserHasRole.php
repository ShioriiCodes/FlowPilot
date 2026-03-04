<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasRole
{
    /**
     * Handle an incoming request.
     * Usage: middleware('role:owner,admin') or middleware('role:owner')
     */
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        if (!$request->user() || !$request->user()->role) {
            abort(403, __('You do not have a role assigned.'));
        }

        $roleName = $request->user()->role->name;
        if (!in_array($roleName, $allowedRoles, true)) {
            abort(403, __('You do not have permission to access this area.'));
        }

        return $next($request);
    }
}
