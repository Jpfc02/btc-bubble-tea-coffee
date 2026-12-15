<?php

namespace Database\Seeders;

use App\Models\Base;
use App\Models\Categoria;
use App\Models\NivelAzucar;
use App\Models\Producto;
use App\Models\Tamano;
use App\Models\Topping;
use Illuminate\Database\Seeder;

/** Catálogo de ejemplo con precios ficticios para desarrollar y probar. El negocio carga el real. */
class CatalogoSeeder extends Seeder
{
    public function run(): void
    {
        $bubbleTea = Categoria::updateOrCreate(['id' => 1], ['nombre' => 'Bubble tea']);
        $cafe = Categoria::updateOrCreate(['id' => 2], ['nombre' => 'Café']);
        $alimentos = Categoria::updateOrCreate(['id' => 3], ['nombre' => 'Alimentos']);

        $productos = [
            [1, $bubbleTea, 'Té de taro', 2300],
            [2, $bubbleTea, 'Té de matcha', 2500],
            [3, $bubbleTea, 'Té negro con leche', 2100],
            [4, $bubbleTea, 'Té de frutos rojos', 2200],
            [5, $cafe, 'Café latte', 1800],
            [6, $cafe, 'Capuchino', 1900],
            [7, $alimentos, 'Waffle de la casa', 2600],
        ];
        foreach ($productos as [$id, $categoria, $nombre, $precio]) {
            Producto::updateOrCreate(['id' => $id], [
                'categoria_id' => $categoria->id, 'nombre' => $nombre, 'precio_base' => $precio, 'activo' => true,
            ]);
        }

        foreach ([[1, 'Pequeño', 0], [2, 'Mediano', 300], [3, 'Grande', 600]] as [$id, $nombre, $recargo]) {
            Tamano::updateOrCreate(['id' => $id], ['nombre' => $nombre, 'recargo' => $recargo, 'activo' => true]);
        }

        foreach ([[1, 'Té negro', 0], [2, 'Té verde', 0], [3, 'Leche de vaca', 0], [4, 'Leche de avena', 400]] as [$id, $nombre, $recargo]) {
            Base::updateOrCreate(['id' => $id], ['nombre' => $nombre, 'recargo' => $recargo, 'activo' => true]);
        }

        foreach ([[1, 'Perlas de tapioca', 500], [2, 'Jalea de coco', 400], [3, 'Popping boba', 500], [4, 'Pudín de huevo', 600]] as [$id, $nombre, $precio]) {
            Topping::updateOrCreate(['id' => $id], ['nombre' => $nombre, 'precio' => $precio, 'activo' => true]);
        }

        foreach ([[1, 'Sin azúcar (0 %)', 0], [2, '25 %', 25], [3, '50 %', 50], [4, '75 %', 75], [5, '100 %', 100]] as [$id, $texto, $porcentaje]) {
            NivelAzucar::updateOrCreate(['id' => $id], ['descripcion' => $texto, 'porcentaje' => $porcentaje]);
        }
    }
}
