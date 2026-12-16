@props(['estado'])

@php
    $clases = match ((int) $estado->id) {
        \App\Models\EstadoPedido::RECIBIDO => 'bg-leche text-cafe',
        \App\Models\EstadoPedido::EN_PREPARACION => 'bg-ambar text-white',
        \App\Models\EstadoPedido::LISTO => 'bg-matcha text-white',
        \App\Models\EstadoPedido::ENTREGADO => 'bg-taro text-white',
        \App\Models\EstadoPedido::CANCELADO => 'bg-rojo text-white',
        default => 'bg-leche text-cafe',
    };
@endphp

<span {{ $attributes->class(['inline-block rounded-full px-3 py-1 text-sm font-semibold', $clases]) }}>{{ $estado->nombre }}</span>
