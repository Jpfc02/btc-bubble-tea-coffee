<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Permite el paso solo a los roles indicados: ->middleware('rol:admin,caja').
 * Si la ruta no declara su rol, no se usa este middleware y queda protegida solo por `auth`;
 * por eso toda ruta de un módulo debe declararlo (principio de acceso mínimo, DN01 4.2).
 */
class RequiereRol
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $usuario = $request->user();

        if (! $usuario || ! $usuario->tieneRol(...$roles)) {
            abort(403, 'No tiene permiso para realizar esta acción.');
        }

        return $next($request);
    }
}
