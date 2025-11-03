<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'message' => 'No autenticado'
            ], Response::HTTP_UNAUTHORIZED);
        }

        if ($user->role !== $role) {
            return response()->json([
                'message' => 'No autorizado. Se requiere rol: ' . $role
            ], Response::HTTP_FORBIDDEN);
        }

        return $next($request);
    }
}