<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MembershipAccess
{
    public function handle(Request $request, Closure $next, string $type): Response
    {
        if (auth()->user()->membership_type !== $type) {
            abort(403, 'Akses ditolak. Membership tidak sesuai.');
        }

        return $next($request);
    }
}
