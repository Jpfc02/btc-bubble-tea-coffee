<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Topping extends Model
{
    protected $table = 'toppings';

    public $timestamps = false;

    protected $fillable = ['id', 'insumo_id', 'nombre', 'precio', 'activo'];

    protected function casts(): array
    {
        return ['precio' => 'decimal:2', 'activo' => 'boolean'];
    }
}
