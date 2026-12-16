<x-layouts.app titulo="Nuevo pedido">
    @include('pedidos._form', [
        'accion' => route('pedidos.store'),
        'metodo' => 'POST',
        'lineas' => $lineas,
        'catalogo' => $catalogo,
        'cancelar' => route('pedidos.index'),
        'textoBoton' => 'Registrar pedido',
    ])
</x-layouts.app>
