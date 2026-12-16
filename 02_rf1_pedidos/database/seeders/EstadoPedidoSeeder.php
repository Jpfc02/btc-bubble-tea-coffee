<?php

namespace Database\Seeders;

use App\Models\EstadoPedido;
use Illuminate\Database\Seeder;

class EstadoPedidoSeeder extends Seeder
{
    public function run(): void
    {
        $estados = [
            EstadoPedido::RECIBIDO => 'Recibido',
            EstadoPedido::EN_PREPARACION => 'En preparación',
            EstadoPedido::LISTO => 'Listo',
            EstadoPedido::ENTREGADO => 'Entregado',
            EstadoPedido::CANCELADO => 'Cancelado',
        ];

        foreach ($estados as $id => $nombre) {
            EstadoPedido::updateOrCreate(['id' => $id], ['nombre' => $nombre]);
        }
    }
}
