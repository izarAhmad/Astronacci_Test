<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !auth()->user()->is_admin) {
            // Kalau bukan admin → redirect ke homepage atau 403
            abort(403, 'Unauthorized.');
        }

        return $next($request);
    }
}
