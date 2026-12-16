<?php

namespace App\Events;

use App\Models\Pedido;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Se dispara desde PedidoService. El módulo de inventario (RF2) puede escuchar este
 * evento para descontar o revertir insumos (DN01: eventos y listeners).
 */
class PedidoConfirmado
{
    use Dispatchable, SerializesModels;

    public function __construct(public Pedido $pedido)
    {
    }
}
