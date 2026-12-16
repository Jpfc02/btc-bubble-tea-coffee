{{-- HU-USU-01: crear usuario con rol --}}
<x-layouts.app titulo="Nuevo usuario">
    <h1 class="font-montserrat text-2xl font-bold text-primary mb-6">Nuevo usuario</h1>

    <form method="POST" action="{{ route('usuarios.store') }}" class="max-w-xl space-y-5">
        @csrf
        <div>
            <label for="nombre_completo" class="block font-semibold mb-1">Nombre completo <span class="text-error">*</span></label>
            <input id="nombre_completo" name="nombre_completo" value="{{ old('nombre_completo') }}" required
                   class="w-full rounded-lg border border-gray-300 px-4 py-3 @error('nombre_completo') border-error @enderror">
            @error('nombre_completo') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="usuario" class="block font-semibold mb-1">Nombre de usuario <span class="text-error">*</span></label>
            <input id="usuario" name="usuario" value="{{ old('usuario') }}" required
                   class="w-full rounded-lg border border-gray-300 px-4 py-3 @error('usuario') border-error @enderror">
            @error('usuario') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="block font-semibold mb-1">Contraseña <span class="text-error">*</span></label>
            <input id="password" name="password" type="password" required
                   class="w-full rounded-lg border border-gray-300 px-4 py-3 @error('password') border-error @enderror">
            @error('password') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="rol_id" class="block font-semibold mb-1">Rol <span class="text-error">*</span></label>
            <select id="rol_id" name="rol_id" required class="w-full rounded-lg border border-gray-300 px-4 py-3 @error('rol_id') border-error @enderror">
                <option value="">Seleccione un rol</option>
                @foreach ($roles as $rol)
                    <option value="{{ $rol->id }}" @selected(old('rol_id') == $rol->id)>{{ $rol->nombre }}</option>
                @endforeach
            </select>
            @error('rol_id') <p class="mt-1 text-sm text-error">Debe seleccionar un rol.</p> @enderror
        </div>
        <button type="submit" class="w-full rounded-lg bg-[#1F3864] py-3 text-lg font-semibold text-white hover:opacity-90">Guardar usuario</button>
    </form>
</x-layouts.app>