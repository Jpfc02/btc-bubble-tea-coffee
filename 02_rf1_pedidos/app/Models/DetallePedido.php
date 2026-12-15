<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class DetallePedido extends Model
{
    protected $table = 'detalle_pedido';

    public $timestamps = false;

    protected $fillable = [
        'pedido_id', 'producto_id', 'tamano_id', 'base_id', 'nivel_azucar_id', 'cantidad', 'precio_unitario',
    ];

    protected function casts(): array
    {
        return ['precio_unitario' => 'decimal:2', 'cantidad' => 'integer'];
    }

    public function pedido(): BelongsTo
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function tamano(): BelongsTo
    {
        return $this->belongsTo(Tamano::class, 'tamano_id');
    }

    public function base(): BelongsTo
    {
        return $this->belongsTo(Base::class, 'base_id');
    }

    public function nivelAzucar(): BelongsTo
    {
        return $this->belongsTo(NivelAzucar::class, 'nivel_azucar_id');
    }

    public function toppings(): BelongsToMany
    {
        return $this->belongsToMany(Topping::class, 'detalle_pedido_topping', 'detalle_pedido_id', 'topping_id')
            ->withPivot('precio');
    }

    public function subtotal(): float
    {
        return round((float) $this->precio_unitario * $this->cantidad, 2);
    }
}
