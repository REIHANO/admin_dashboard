<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $routeName = $request->route()?->getName();

        if (! $routeName || in_array($routeName, ['dashboard', 'profile.edit', 'profile.update', 'profile.destroy'], true)) {
            return $next($request);
        }

        if (! $request->user()) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        if (Gate::allows($routeName)) {
            return $next($request);
        }

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
