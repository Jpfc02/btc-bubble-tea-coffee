{{-- HU-USU-01 y HU-USU-05: listado de usuarios, rol y estado --}}
<x-layouts.app titulo="Usuarios">
    <div class="flex items-center justify-between mb-6">
        <h1 class="font-montserrat text-2xl font-bold text-primary">Usuarios</h1>
        <a href="{{ route('usuarios.create') }}" class="rounded-lg bg-[#1F3864] px-4 py-2 text-white font-semibold hover:opacity-90">+ Nuevo usuario</a>
    </div>

    @if (session('ok'))
        <p class="mb-4 rounded-lg bg-green-100 px-4 py-2 text-green-800">{{ session('ok') }}</p>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-left">
            <thead class="bg-[#1F3864] text-white">
                <tr>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3">Usuario</th>
                    <th class="px-4 py-3">Rol</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3"><span class="sr-only">Acciones</span></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
                @foreach ($usuarios as $u)
                <tr>
                    <td class="px-4 py-3">{{ $u->nombre_completo }}</td>
                    <td class="px-4 py-3">{{ $u->usuario }}</td>
                    <td class="px-4 py-3">{{ $u->rol->nombre ?? '—' }}</td>
                    <td class="px-4 py-3">
                        @if ($u->activo)
                            <span class="rounded bg-[#FFC000] px-2 py-0.5 text-sm font-semibold text-[#1F3864]">Activo</span>
                        @else
                            <span class="rounded bg-gray-200 px-2 py-0.5 text-sm text-gray-700">Desactivado</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('usuarios.edit', $u) }}" class="text-primary font-semibold underline">Editar</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-layouts.app>