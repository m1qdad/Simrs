<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = session('user');

        if (!$user) {

            abort(403, 'NO SESSION FOUND');

        }

        $role = is_object($user) ? ($user->bidang ?? null) : ($user['bidang'] ?? null);

        if (is_array($role)) {

            $userRoles = array_map('trim', $role);

        } elseif (is_string($role)) {

            $userRoles = array_map('trim', explode(',', $role));

        } else {

            $userRoles = [];

        }

        if (!array_intersect($userRoles, $roles)) {

            abort(403, 'Unauthorized');

        }

        return $next($request);
    }
}
