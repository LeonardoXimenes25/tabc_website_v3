<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class FilamentRoleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
        $user = Auth::guard('admin')->user();

        if (! $user || ! in_array($user->role, ['admin', 'majelis'])) {
            abort(403);
        }

        return $next($request);
    }
}
