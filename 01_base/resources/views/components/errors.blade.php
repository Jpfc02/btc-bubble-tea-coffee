{{-- Resumen de errores de validación: indica qué dato corregir (DN01, estándares de interfaz). --}}
@if ($errors->any())
    <x-alert type="error" {{ $attributes }}>
        <p class="font-semibold">Revise los siguientes datos:</p>
        <ul class="mt-1 list-disc pl-5">
            @foreach ($errors->all() as $mensaje)
                <li>{{ $mensaje }}</li>
            @endforeach
        </ul>
    </x-alert>
@endif
