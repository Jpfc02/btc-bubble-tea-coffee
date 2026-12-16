@php
    $usuario = auth()->user();
    $puedeEditar = $pedido->esEditable() && $usuario->tieneRol('admin', 'caja');
    $puedeAvanzar = $siguiente && $usuario->tieneRol('admin', 'preparacion');
    $cancelado = $pedido->estado_pedido_id === \App\Models\EstadoPedido::CANCELADO;
    $puedeFacturar = $pedido->estado->nombre === 'Entregado' && $usuario->tieneRol('admin', 'caja');
@endphp
<x-layouts.app :titulo="'Pedido N.º '.$pedido->numero_orden">
    <x-slot:acciones>
        <x-button :href="route('pedidos.index')" variant="secondary">Volver a la cola</x-button>
        @if ($puedeEditar)
            <x-button :href="route('pedidos.edit', $pedido)" variant="secondary"><x-icon.pencil-square /> Modificar</x-button>
            <form method="POST" action="{{ route('pedidos.cancelar', $pedido) }}"
                  onsubmit="return confirm('¿Cancelar el pedido N.º {{ $pedido->numero_orden }}? Esta acción no se puede deshacer.')">
                @csrf
                <x-button type="submit" variant="danger"><x-icon.x-mark /> Cancelar pedido</x-button>
            </form>
        @endif
        @if ($puedeFacturar)
            <x-button :href="url('/pedidos/'.$pedido->id.'/facturar')" variant="success">Facturar</x-button>
        @endif
    </x-slot:acciones>

    {{-- Estado del pedido --}}
    <x-card titulo="Estado del pedido" class="mb-4">
        @if ($cancelado)
            <x-alert type="error">Este pedido fue cancelado.</x-alert>
        @else
            <ol class="flex flex-wrap gap-3" aria-label="Avance del pedido">
                @foreach ($estados as $estado)
                    @php
                        $hecho = $estado->id < $pedido->estado_pedido_id;
                        $actual = $estado->id === $pedido->estado_pedido_id;
                    @endphp
                    <li @if ($actual) aria-current="step" @endif
                        class="flex min-h-11 items-center gap-2 rounded-full px-4 py-2 font-semibold {{ $actual ? 'bg-taro text-white' : ($hecho ? 'bg-matcha text-white' : 'bg-leche text-cafe') }}">
                        @if ($hecho)<x-icon.check class="size-5" />@endif
                        {{ $estado->nombre }}
                    </li>
                @endforeach
            </ol>
        @endif

        @if ($puedeAvanzar)
            <form method="POST" action="{{ route('pedidos.avanzar', $pedido) }}" class="mt-4">
                @csrf
                <x-button type="submit" variant="success">Pasar a «{{ $siguiente->nombre }}»</x-button>
            </form>
        @endif
    </x-card>

    <x-card titulo="Detalle" class="mb-4">
        <p class="mb-3 text-sm">
            Registrado por {{ $pedido->usuario->nombre_completo }} el {{ $pedido->created_at->format('d/m/Y H:i') }}
        </p>
        <x-table>
            <x-slot:head>
                <th>Producto</th>
                <th>Tamaño y base</th>
                <th>Azúcar</th>
                <th>Toppings</th>
                <th class="text-right">Cant.</th>
                <th class="text-right">Precio</th>
                <th class="text-right">Subtotal</th>
            </x-slot:head>
            @foreach ($pedido->lineas as $linea)
                <tr>
                    <td class="font-semibold">{{ $linea->producto->nombre }}</td>
                    <td>{{ $linea->tamano->nombre }} · {{ $linea->base->nombre }}</td>
                    <td>{{ $linea->nivelAzucar->descripcion }}</td>
                    <td>{{ $linea->toppings->pluck('nombre')->join(', ') ?: 'Sin toppings' }}</td>
                    <td class="text-right">{{ $linea->cantidad }}</td>
                    <td class="text-right">{{ \App\Support\Formato::colones($linea->precio_unitario) }}</td>
                    <td class="text-right">{{ \App\Support\Formato::colones($linea->subtotal()) }}</td>
                </tr>
            @endforeach
        </x-table>
        <p class="mt-4 text-right text-xl">Total: <strong class="font-titulo">{{ \App\Support\Formato::colones($pedido->total) }}</strong></p>
    </x-card>
</x-layouts.app>