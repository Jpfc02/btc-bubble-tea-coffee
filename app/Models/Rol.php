<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Rol extends Model
{
    public const ADMIN = 1;
    public const CAJA = 2;
    public const PREPARACION = 3;

    /** Clave corta de cada rol, usada en el middleware `rol:` y en el menú. */
    public const CLAVES = [
        self::ADMIN => 'admin',
        self::CAJA => 'caja',
        self::PREPARACION => 'preparacion',
    ];

    protected $table = 'roles';

    public $timestamps = false;

    protected $fillable = ['id', 'nombre', 'descripcion'];

    public function usuarios(): HasMany
    {
        return $this->hasMany(Usuario::class, 'rol_id');
    }

    public function clave(): string
    {
        return self::CLAVES[$this->id] ?? 'sin-rol';
    }
}
