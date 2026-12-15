<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';

    protected $fillable = ['rol_id', 'usuario', 'nombre_completo', 'password', 'activo'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    /** ¿El usuario tiene alguno de estos roles? Ej.: $usuario->tieneRol('admin', 'caja') */
    public function tieneRol(string ...$claves): bool
    {
        return in_array($this->rol?->clave(), $claves, true);
    }
}
