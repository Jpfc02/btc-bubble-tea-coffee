<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NivelAzucar extends Model
{
    protected $table = 'niveles_azucar';

    public $timestamps = false;

    protected $fillable = ['id', 'descripcion', 'porcentaje'];
}
