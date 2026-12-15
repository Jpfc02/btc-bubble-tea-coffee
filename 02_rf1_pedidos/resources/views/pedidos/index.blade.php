<x-layouts.app titulo="Pedidos">
    @if (auth()->user()->tieneRol('admin', 'caja'))
        <x-slot:acciones>
            <x-button :href="route('pedidos.create')"><x-icon.plus /> Nuevo pedido</x-button>
        </x-slot:acciones>
    @endif

    <form method="GET" action="{{ route('pedidos.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
        <div class="flex flex-col gap-1">
            <label for="estado" class="font-semibold">Mostrar</label>
            <select id="estado" name="estado" class="min-h-11 rounded-lg border-2 border-cafe/40 bg-white px-3 py-2">
                <option value="pendientes" @selected($filtro === 'pendientes')>Pendientes (cola de preparación)</option>
                @foreach ($estados as $id => $nombre)
                    <option value="{{ $id }}" @selected($filtro === (string) $id)>{{ $nombre }}</option>
                @endforeach
                <option value="todos" @selected($filtro === 'todos')>Todos</option>
            </select>
        </div>
        <x-button type="submit" variant="secondary">Filtrar</x-button>
    </form>

    @if ($pedidos->isEmpty())
        <x-card>
            <p>No hay pedidos para mostrar con este filtro.</p>
        </x-card>
    @else
        <x-table>
            <x-slot:head>
                <th>N.º</th>
                <th>Hora</th>
                <th>Detalle</th>
                <th class="text-right">Total</th>
                <th>Estado</th>
                <th><span class="sr-only">Acciones</span></th>
            </x-slot:head>
            @foreach ($pedidos as $pedido)
                <tr>
                    <td class="font-semibold">{{ $pedido->numero_orden }}</td>
                    <td>{{ $pedido->created_at->format('d/m H:i') }}</td>
                    <td>
                        @foreach ($pedido->lineas->take(2) as $linea)
                            <span class="block">{{ $linea->cantidad }}× {{ $linea->producto->nombre }} ({{ $linea->tamano->nombre }})</span>
                        @endforeach
                        @if ($pedido->lineas->count() > 2)
                            <span class="block text-sm">y {{ $pedido->lineas->count() - 2 }} más</span>
                        @endif
                    </td>
                    <td class="text-right">{{ \App\Support\Formato::colones($pedido->total) }}</td>
                    <td><x-estado-badge :estado="$pedido->estado" /></td>
                    <td class="text-right">
                        <x-button :href="route('pedidos.show', $pedido)" variant="secondary"><x-icon.eye /> Ver</x-button>
                    </td>
                </tr>
            @endforeach
        </x-table>

        <div class="mt-4">{{ $pedidos->links() }}</div>
    @endif
</x-layouts.app>
