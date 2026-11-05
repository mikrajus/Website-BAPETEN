<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperadmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! auth()->check()) {
            abort(403);
        }

        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        $ok = method_exists($user, 'isSuperadmin') ? (bool) $user->isSuperadmin() : (method_exists($user, 'isSuperAdmin') ? (bool) $user->isSuperAdmin() : false);

        if (! $ok) {
            abort(403);
        }

        return $next($request);
    }
}