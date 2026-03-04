<?php

namespace App\Http\Middleware;

use App\Models\Role;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserCanManageCustomers
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        if (!$user) {
            abort(403, __('You do not have permission to manage customers.'));
        }
        if ($this->canAccess($user, [Role::OWNER, Role::ADMIN])) {
            return $next($request);
        }
        abort(403, __('You do not have permission to manage customers.'));
    }

    protected function canAccess($user, array $allowedRoles): bool
    {
        if ($user->role_id) {
            $role = Role::find($user->role_id);
            if ($role && in_array(strtolower(trim($role->name)), array_map('strtolower', $allowedRoles), true)) {
                return true;
            }
        }
        return $user->ownedBusiness()->exists();
    }
}
