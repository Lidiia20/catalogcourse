<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        if ($request->user()->role !== 'ADMIN') {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Admin access only.'
            ], 403);
        }

        return $next($request);
    }
}