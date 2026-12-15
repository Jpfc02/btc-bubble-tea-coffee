<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    protected $table = 'productos';

    public $timestamps = false;

    protected $fillable = ['id', 'categoria_id', 'codigo_barras', 'nombre', 'precio_base', 'activo'];

    protected function casts(): array
    {
        return ['precio_base' => 'decimal:2', 'activo' => 'boolean'];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoria_id');
    }
}
