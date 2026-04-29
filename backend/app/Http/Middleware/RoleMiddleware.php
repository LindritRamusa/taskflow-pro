<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();
        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], Response::HTTP_UNAUTHORIZED);
        }

        $normalizedUserRole = strtolower(trim((string) ($user?->role ?? '')));
        if (in_array($normalizedUserRole, ['admin', 'manager'], true)) {
            return $next($request);
        }

        $allowedRoles = array_map(
            static fn (string $role): string => strtolower(trim($role)),
            explode(',', $roles)
        );

        if (!in_array($normalizedUserRole, $allowedRoles, true)) {
            return response()->json(['message' => 'Forbidden'], Response::HTTP_FORBIDDEN);
        }
        return $next($request);
    }
}
