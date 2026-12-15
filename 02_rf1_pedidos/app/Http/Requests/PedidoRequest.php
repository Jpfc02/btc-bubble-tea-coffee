<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Reglas de validación del formulario de pedidos (DN01: Form Requests, capa 2). */
class PedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // El acceso por rol lo controla el middleware `rol` de la ruta.
    }

    public function rules(): array
    {
        $activo = fn (string $tabla) => Rule::exists($tabla, 'id')->where('activo', true);

        return [
            'lineas' => ['required', 'array', 'min:1', 'max:30'],
            'lineas.*.producto_id' => ['required', 'integer', $activo('productos')],
            'lineas.*.tamano_id' => ['required', 'integer', $activo('tamanos')],
            'lineas.*.base_id' => ['required', 'integer', $activo('bases')],
            'lineas.*.nivel_azucar_id' => ['required', 'integer', Rule::exists('niveles_azucar', 'id')],
            'lineas.*.cantidad' => ['required', 'integer', 'min:1', 'max:20'],
            'lineas.*.toppings' => ['nullable', 'array', 'max:6'],
            'lineas.*.toppings.*' => ['integer', 'distinct', $activo('toppings')],
        ];
    }

    public function messages(): array
    {
        return [
            'lineas.required' => 'Agregue al menos un producto al pedido.',
            'lineas.min' => 'Agregue al menos un producto al pedido.',
            'lineas.*.producto_id.required' => 'Elija el producto de la línea :position.',
            'lineas.*.producto_id.exists' => 'El producto de la línea :position no está disponible.',
            'lineas.*.tamano_id.required' => 'Elija el tamaño de la línea :position.',
            'lineas.*.tamano_id.exists' => 'El tamaño de la línea :position no está disponible.',
            'lineas.*.base_id.required' => 'Elija la base de la línea :position.',
            'lineas.*.base_id.exists' => 'La base de la línea :position no está disponible.',
            'lineas.*.nivel_azucar_id.required' => 'Elija el nivel de azúcar de la línea :position.',
            'lineas.*.nivel_azucar_id.exists' => 'El nivel de azúcar de la línea :position no es válido.',
            'lineas.*.cantidad.required' => 'Escriba la cantidad de la línea :position.',
            'lineas.*.cantidad.integer' => 'La cantidad de la línea :position debe ser un número entero.',
            'lineas.*.cantidad.min' => 'La cantidad de la línea :position debe ser mayor que cero.',
            'lineas.*.cantidad.max' => 'La cantidad de la línea :position no puede pasar de 20.',
            'lineas.*.toppings.max' => 'Cada bebida admite como máximo 6 toppings.',
            'lineas.*.toppings.*.exists' => 'Uno de los toppings elegidos no está disponible.',
            'lineas.*.toppings.*.distinct' => 'No repita el mismo topping en una línea.',
        ];
    }
}
