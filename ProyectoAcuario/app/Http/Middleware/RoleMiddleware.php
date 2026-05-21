<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Si no está logueado, mandarlo al login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // 2. Verificar si el rol del usuario coincide con alguno de los permitidos en la ruta
        foreach ($roles as $role) {
            if ($request->user()->hasRole($role)) {
                return $next($request);
            }
        }

        // 3. Si está logueado pero no tiene el rol, denegar acceso (403)
        abort(403, 'No tienes permiso para acceder a esta sección.');
    }
}