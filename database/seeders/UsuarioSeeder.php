<?php

namespace Database\Seeders;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

/**
 * Usuarios de demostración, con datos ficticios, solo para desarrollo y pruebas
 * (el DN01 indica que el servidor de pruebas usa datos exclusivamente ficticios).
 * En producción las cuentas las crea el dueño desde el sistema.
 */
class UsuarioSeeder extends Seeder
{
    public const CLAVE_DEMO = 'BtcDemo2026!';

    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $demo = [
            ['admin', 'Administrador de prueba', Rol::ADMIN],
            ['caja', 'Cajero de prueba', Rol::CAJA],
            ['preparacion', 'Preparador de prueba', Rol::PREPARACION],
        ];

        foreach ($demo as [$usuario, $nombre, $rol]) {
            Usuario::updateOrCreate(
                ['usuario' => $usuario],
                ['nombre_completo' => $nombre, 'rol_id' => $rol, 'password' => self::CLAVE_DEMO, 'activo' => true],
            );
        }
    }
}
