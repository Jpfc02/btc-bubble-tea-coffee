<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamano extends Model
{
    protected $table = 'tamanos';

    public $timestamps = false;

    protected $fillable = ['id', 'nombre', 'recargo', 'activo'];

    protected function casts(): array
    {
        return ['recargo' => 'decimal:2', 'activo' => 'boolean'];
    }
}
