<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CekRole
{
    public function handle(Request $request, Closure $next, string ...$roles)
    {
        $user = $request->user();
        if (! $user) {
            abort(403, 'Tidak punya akses ke halaman ini.');
        }

        $userRole = strtolower(trim($user->role?->nma_role ?? ''));
        $allowedRoles = array_map(
            fn ($role) => strtolower(trim($role)),
            $roles
        );

        if (! in_array($userRole, $allowedRoles, true)) {
            abort(403, 'Tidak punya akses ke halaman ini.');
        }
        return $next($request);
    }
}