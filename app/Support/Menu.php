<?php

namespace App\Support;

use App\Models\Usuario;
use Illuminate\Support\Facades\Route;

/**
 * Menú principal según el rol (matriz de permisos del DN01, sección Seguridad).
 *
 * Cada módulo se activa solo cuando existe su ruta. Así, cuando un compañero cree
 * la ruta `inventario.index`, `facturas.index`, `clientes.index` o `usuarios.index`,
 * la opción del menú se enciende sola, sin tocar este archivo.
 */
class Menu
{
    /** @return array<int, array{texto:string, ruta:string, icono:string, activo:bool, actual:bool}> */
    public static function para(?Usuario $usuario): array
    {
        if (! $usuario) {
            return [];
        }

        $modulos = [
            ['texto' => 'Pedidos', 'ruta' => 'pedidos.index', 'icono' => 'shopping-bag', 'roles' => ['admin', 'caja', 'preparacion']],
            ['texto' => 'Inventario', 'ruta' => 'inventario.index', 'icono' => 'archive-box', 'roles' => ['admin', 'preparacion']],
            ['texto' => 'Clientes', 'ruta' => 'clientes.index', 'icono' => 'users', 'roles' => ['admin', 'caja']],
            ['texto' => 'Facturación', 'ruta' => 'facturas.index', 'icono' => 'receipt-percent', 'roles' => ['admin', 'caja']],
            ['texto' => 'Usuarios', 'ruta' => 'usuarios.index', 'icono' => 'user-circle', 'roles' => ['admin']],
        ];

        $items = [];
        foreach ($modulos as $modulo) {
            if (! $usuario->tieneRol(...$modulo['roles'])) {
                continue;
            }

            $existe = Route::has($modulo['ruta']);
            $prefijo = explode('.', $modulo['ruta'])[0];

            $items[] = [
                'texto' => $modulo['texto'],
                'ruta' => $modulo['ruta'],
                'icono' => $modulo['icono'],
                'activo' => $existe,
                'actual' => $existe && request()->routeIs($prefijo.'.*'),
            ];
        }

        return $items;
    }
}
