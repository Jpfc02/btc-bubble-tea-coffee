@props(['name', 'label', 'hint' => null, 'required' => false])

{{-- Campo de formulario: etiqueta, control (slot), ayuda y mensaje de error claro. --}}
<div {{ $attributes->class('flex flex-col gap-1') }}>
    <label for="{{ $name }}" class="font-semibold text-cafe">
        {{ $label }}@if ($required)<span class="text-rojo" aria-hidden="true"> *</span>@endif
    </label>
    {{ $slot }}
    @if ($hint)
        <p class="text-sm text-cafe/80">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="text-sm font-semibold text-rojo" role="alert">{{ $message }}</p>
    @enderror
</div>
