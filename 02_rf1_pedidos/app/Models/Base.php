<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Base extends Model
{
    protected $table = 'bases';

    public $timestamps = false;

    protected $fillable = ['id', 'insumo_id', 'nombre', 'recargo', 'activo'];

    protected function casts(): array
    {
        return ['recargo' => 'decimal:2', 'activo' => 'boolean'];
    }
}
