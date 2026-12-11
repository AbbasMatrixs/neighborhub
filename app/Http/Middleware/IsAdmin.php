<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Custom middleware: only users whose role is "admin" may pass.
 * Registered as the "admin" alias in bootstrap/app.php.
 */
class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAdmin()) {
            abort(403, 'Admins only.');
        }

        return $next($request);
    }
}
