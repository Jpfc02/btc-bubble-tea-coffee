<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EstadoPedido extends Model
{
    public const RECIBIDO = 1;
    public const EN_PREPARACION = 2;
    public const LISTO = 3;
    public const ENTREGADO = 4;
    public const CANCELADO = 5;

    /** Orden normal del flujo de un pedido (el cancelado queda fuera). */
    public const FLUJO = [
        self::RECIBIDO,
        self::EN_PREPARACION,
        self::LISTO,
        self::ENTREGADO,
    ];

    protected $table = 'estados_pedido';

    public $timestamps = false;

    protected $fillable = ['id', 'nombre'];
}
