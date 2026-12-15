<x-layouts.app :titulo="'Modificar pedido N.º '.$pedido->numero_orden">
    @include('pedidos._form', [
        'accion' => route('pedidos.update', $pedido),
        'metodo' => 'PUT',
        'lineas' => $lineas,
        'catalogo' => $catalogo,
        'cancelar' => route('pedidos.show', $pedido),
        'textoBoton' => 'Guardar cambios',
    ])
</x-layouts.app>
