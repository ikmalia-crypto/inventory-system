<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: ->middleware(App\Http\Middleware\RoleMiddleware::class.':admin|gudang')
     */
    public function handle(Request $request, Closure $next, ?string $roles = null)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect('/login');
        }

        // If no roles specified, allow authenticated users
        if (! $roles) {
            return $next($request);
        }

        $allowed = explode('|', $roles);

        // allow admin always
        if ($user->role === 'admin' || in_array($user->role, $allowed, true)) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
