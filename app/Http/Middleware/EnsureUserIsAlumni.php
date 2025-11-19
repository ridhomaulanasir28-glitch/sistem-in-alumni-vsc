<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAlumni
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !auth()->user()->isAlumni()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized. Alumni access required.'], 403);
            }
            abort(403, 'Unauthorized. Alumni access required.');
        }
        return $next($request);
    }
}