<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pedido extends Model
{
    protected $table = 'pedidos';

    protected $fillable = [
        'cliente_id', 'usuario_id', 'estado_pedido_id', 'numero_orden', 'subtotal', 'descuento', 'total',
    ];

    protected function casts(): array
    {
        return [
            'estado_pedido_id' => 'integer',
            'numero_orden' => 'integer',
            'subtotal' => 'decimal:2',
            'descuento' => 'decimal:2',
            'total' => 'decimal:2',
        ];
    }

    public function estado(): BelongsTo
    {
        return $this->belongsTo(EstadoPedido::class, 'estado_pedido_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    public function lineas(): HasMany
    {
        return $this->hasMany(DetallePedido::class, 'pedido_id');
    }

    /** Solo se puede modificar o cancelar mientras el pedido sigue «recibido». */
    public function esEditable(): bool
    {
        return $this->estado_pedido_id === EstadoPedido::RECIBIDO;
    }

    /** Estado siguiente en el flujo, o null si ya terminó o fue cancelado. */
    public function siguienteEstadoId(): ?int
    {
        $posicion = array_search($this->estado_pedido_id, EstadoPedido::FLUJO, true);

        return $posicion === false ? null : (EstadoPedido::FLUJO[$posicion + 1] ?? null);
    }
}
