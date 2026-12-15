{{-- HU-CLI-01: registrar nuevo cliente --}}
<x-layouts.app titulo="Nuevo cliente">
    <h1 class="font-montserrat text-2xl font-bold text-primary mb-6">Registrar cliente</h1>

    <form method="POST" action="{{ route('clientes.store') }}" class="max-w-xl space-y-5">
        @csrf
        <div>
            <label for="nombre" class="block font-semibold mb-1">Nombre <span class="text-error">*</span></label>
            <input id="nombre" name="nombre" value="{{ old('nombre') }}" required
                   class="w-full rounded-lg border px-4 py-3 text-lg @error('nombre') border-error @else border-gray-300 @enderror">
            @error('nombre') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="telefono" class="block font-semibold mb-1">Teléfono</label>
            <input id="telefono" name="telefono" value="{{ old('telefono') }}" inputmode="tel"
                   class="w-full rounded-lg border px-4 py-3 text-lg @error('telefono') border-error @else border-gray-300 @enderror">
            @error('telefono') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="correo" class="block font-semibold mb-1">Correo</label>
            <input id="correo" name="correo" type="email" value="{{ old('correo') }}"
                   class="w-full rounded-lg border px-4 py-3 text-lg @error('correo') border-error @else border-gray-300 @enderror">
            @error('correo') <p class="mt-1 text-sm text-error">{{ $message }}</p> @enderror
        </div>
        <button type="submit" class="w-full rounded-lg bg-[#1F3864] py-3 text-lg font-semibold text-white hover:opacity-90">Guardar Cliente</button>
    </form>
</x-layouts.app>