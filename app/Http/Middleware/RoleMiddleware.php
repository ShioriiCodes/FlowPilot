<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Allow route access only if the user has one of the given roles.
     * Usage: ->middleware('role:owner,admin') or ->middleware('role:owner,admin,staff')
     */
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(403, __('You must be logged in to access this area.'));
        }

        $normalized = [];
        foreach ($allowedRoles as $role) {
            foreach (array_map('trim', explode(',', $role)) as $r) {
                if ($r !== '') {
                    $normalized[] = strtolower($r);
                }
            }
        }
        $allowedNormalized = array_unique($normalized);

        $roleName = $this->getUserRoleName($user);
        if ($roleName && in_array(strtolower(trim($roleName)), $allowedNormalized, true)) {
            return $next($request);
        }

        if ($user->ownedBusiness()->exists()) {
            return $next($request);
        }

        abort(403, __('You do not have permission to access this area.'));
    }

    protected function getUserRoleName($user): ?string
    {
        if (!$user->role_id) {
            return null;
        }
        $role = Role::find($user->role_id);
        return $role?->name;
    }
}
