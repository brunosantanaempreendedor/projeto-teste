<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    public function handle(Request $request, Closure $next, ...$allowedPermissions): Response
    {
        $user = $request->user();

        if (!$user) {
            abort(401);
        }

        $allowedPermissions = array_map('intval', $allowedPermissions);
        $permission = (int) ($user->permission ?? 0);

        if (!in_array($permission, $allowedPermissions, true)) {
            abort(403);
        }

        return $next($request);
    }
}
