{{-- HU-USU-05: cambiar rol o desactivar usuario --}}
<x-layouts.app titulo="Editar usuario">
    <h1 class="font-montserrat text-2xl font-bold text-primary mb-6">Editar {{ $usuario->nombre_completo }}</h1>

    <form method="POST" action="{{ route('usuarios.update', $usuario) }}" class="max-w-xl space-y-5">
        @csrf @method('PUT')
        <div>
            <label for="rol_id" class="block font-semibold mb-1">Rol</label>
            <select id="rol_id" name="rol_id" class="w-full rounded-lg border border-gray-300 px-4 py-3">
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected($usuario->rol_id == $rol->id)>{{ $rol->nombre }}</option>
                @endforeach
            </select>
            @error('rol_id') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
        </div>
        <label class="flex items-center gap-3">
            <input type="checkbox" name="activo" value="1" @checked($usuario->activo) class="h-5 w-5">
            <span class="font-semibold">Usuario activo (desmarcar para desactivar el acceso)</span>
        </label>
        <button type="submit" class="w-full rounded-lg bg-[#1F3864] py-3 text-lg font-semibold text-white hover:opacity-90">Guardar cambios</button>
    </form>
</x-layouts.app>