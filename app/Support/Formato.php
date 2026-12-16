<?php

namespace App\Support;

class Formato
{
    /** Formato de colones del negocio: ₡2 137 500 (sin decimales si el monto es entero). */
    public static function colones(float|int|string|null $monto): string
    {
        $monto = (float) $monto;
        $decimales = floor($monto) === $monto ? 0 : 2;

        return '₡'.number_format($monto, $decimales, ',', "\u{00A0}");
    }
}
