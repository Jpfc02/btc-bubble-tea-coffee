<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            Rol::ADMIN => ['Dueño/Administrador', 'Acceso a todos los módulos'],
            Rol::CAJA => ['Caja', 'Pedidos, clientes y facturación'],
            Rol::PREPARACION => ['Preparación', 'Cola de pedidos e ingreso de insumos'],
        ];

        foreach ($roles as $id => [$nombre, $descripcion]) {
            Rol::updateOrCreate(['id' => $id], ['nombre' => $nombre, 'descripcion' => $descripcion]);
        }
    }
}
