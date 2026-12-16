{{-- HU-CLI-02: buscar cliente y ver su perfil. Issue relacionado: HU-CLI-02 --}}
<x-layouts.app titulo="Clientes">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-6">
        <h1 class="font-montserrat text-2xl font-bold text-primary">Clientes</h1>
        <a href="{{ route('clientes.create') }}" class="rounded-lg bg-[#1F3864] px-4 py-2 text-white font-semibold hover:opacity-90">+ Nuevo cliente</a>
    </div>

    <form method="GET" action="{{ route('clientes.index') }}" class="flex gap-2 mb-6">
        <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por teléfono o nombre"
               class="w-full max-w-md rounded-lg border border-gray-300 px-4 py-2 font-open-sans focus:border-primary focus:outline-none">
        <button type="submit" class="rounded-lg bg-accent px-4 py-2 font-semibold text-primary">Buscar</button>
    </form>

    @if ($clientes->isEmpty())
        <p class="rounded-lg bg-gray-50 p-6 text-center text-gray-600">
            No se encontraron resultados. <a href="{{ route('clientes.create') }}" class="text-primary underline">Registrar cliente</a>
        </p>
    @else
        <div class="overflow-x-auto rounded-lg border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200 text-left">
                <thead class="bg-primary text-white">
                    <tr>
                        <th class="px-4 py-3">Nombre</th>
                        <th class="px-4 py-3">Teléfono</th>
                        <th class="px-4 py-3">Correo</th>
                        <th class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white">
                    @foreach ($clientes as $cliente)
                    <tr>
                        <td class="px-4 py-3">{{ $cliente->nombre }}</td>
                        <td class="px-4 py-3">{{ $cliente->telefono }}</td>
                        <td class="px-4 py-3">{{ $cliente->correo }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('clientes.show', $cliente) }}" class="text-primary font-semibold underline">Ver perfil</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layouts.app>