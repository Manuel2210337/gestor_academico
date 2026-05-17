<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Si el usuario no está logueado o su rol no coincide con el requerido, bloqueamos el acceso
        if (!Auth::check() || Auth::user()->role !== $role) {
            abort(403, 'No tienes permisos de Administrador para acceder a esta sección.');
        }

        return $next($request);
    }
}