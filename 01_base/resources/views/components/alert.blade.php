@props(['type' => 'info'])

@php
    $estilos = [
        'success' => ['border-matcha bg-white text-cafe', 'check-circle', 'text-matcha'],
        'error' => ['border-rojo bg-white text-cafe', 'x-circle', 'text-rojo'],
        'warning' => ['border-ambar bg-white text-cafe', 'exclamation-triangle', 'text-ambar'],
        'info' => ['border-taro bg-white text-cafe', 'information-circle', 'text-taro'],
    ];
    [$clases, $icono, $colorIcono] = $estilos[$type] ?? $estilos['info'];
@endphp

<div role="{{ in_array($type, ['error', 'warning']) ? 'alert' : 'status' }}"
     {{ $attributes->class(['flex items-start gap-3 rounded-lg border-l-4 p-4 shadow-sm', $clases]) }}>
    <x-dynamic-component :component="'icon.'.$icono" :class="'mt-0.5 size-6 shrink-0 '.$colorIcono" />
    <div>{{ $slot }}</div>
</div>
