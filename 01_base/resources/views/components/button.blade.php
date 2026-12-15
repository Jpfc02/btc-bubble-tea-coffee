@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $base = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg px-5 py-2 text-base font-semibold transition-colors cursor-pointer';
    $variantes = [
        'primary' => 'bg-taro text-white hover:bg-taro/90',
        'secondary' => 'border-2 border-taro bg-white text-taro hover:bg-leche',
        'success' => 'bg-matcha text-white hover:bg-matcha/90',
        'danger' => 'bg-rojo text-white hover:bg-rojo/90',
    ];
    $clases = $base.' '.($variantes[$variant] ?? $variantes['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $clases]) }}>{{ $slot }}</a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $clases]) }}>{{ $slot }}</button>
@endif
