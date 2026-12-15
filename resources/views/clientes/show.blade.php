{{-- HU-CLI-02: perfil e historial del cliente --}}
<x-layouts.app titulo="Perfil de cliente">
    <div class="grid gap-6 md:grid-cols-3">
        <section class="md:col-span-1 rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="font-montserrat text-xl font-bold text-primary mb-4">{{ $cliente->nombre }}</h2>
            <p><span class="font-semibold">Teléfono:</span> {{ $cliente->telefono ?? '—' }}</p>
            <p><span class="font-semibold">Correo:</span> {{ $cliente->correo ?? '—' }}</p>
        </section>

        <section class="md:col-span-2 rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="font-montserrat text-xl font-bold text-primary mb-4">Preferencias</h2>
            @if ($cliente->preferencia)
                <p>Preferencias registradas.</p>
            @else
                <p class="italic text-gray-600">Sin preferencias registradas</p>
            @endif
        </section>

        <section class="md:col-span-3 rounded-lg border border-gray-200 bg-white p-6">
            <h2 class="font-montserrat text-xl font-bold text-primary mb-4">Historial de consumo</h2>
            @forelse ($cliente->pedidos ?? [] as $pedido)
                <p class="border-b py-2">{{ $pedido->created_at }} · Pedido #{{ $pedido->id }}</p>
            @empty
                <p class="text-gray-600">Este cliente aún no tiene pedidos.</p>
            @endforelse
        </section>
    </div>
</x-layouts.app>