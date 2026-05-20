<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Facades\JWTAuth;
use Exception;

class JWTMiddleware
{
    public function handle($request, Closure $next)
{
    try {
        JWTAuth::parseToken()->authenticate();
    } catch (Exception $e) {
        return response()->json([
            'message' => 'Unauthenticated'
        ], 401);
    }

    return $next($request);
}
}
