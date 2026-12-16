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
public function handle(Request $request, Closure $next, ...$roles): Response
{
    $rol = $request->user()->rol->nombre ?? '';
    // Normaliza "Dueño/Administrador" a "dueno" y "Preparación" a "preparacion"
    $normalizado = strtolower(str_replace(['Dueño/Administrador', 'Preparación', 'Caja'], ['dueno', 'preparacion', 'caja'], $rol));
    $normalizados = array_map(fn($r) => strtolower(str_replace(['Dueño/Administrador', 'Preparación', 'Caja'], ['dueno', 'preparacion', 'caja'], $r)), $roles);

    if (! in_array($normalizado, $normalizados)) {
        abort(403, 'NO TIENE PERMISO PARA REALIZAR ESTA ACCIÓN.');
    }
    return $next($request);
}
}