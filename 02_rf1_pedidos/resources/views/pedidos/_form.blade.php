{{--
    Formulario de pedido (crear y modificar).
    Variables: $accion (URL), $metodo (POST|PUT), $lineas (arreglo), $catalogo, $cancelar (URL).
--}}
@php
    $siguienteIndice = count($lineas) ? max(array_map('intval', array_keys($lineas))) + 1 : 0;
@endphp
<form method="POST" action="{{ $accion }}" data-pedido-form data-siguiente-indice="{{ $siguienteIndice }}" class="flex flex-col gap-4" novalidate>
    @csrf
    @if ($metodo !== 'POST')
        @method($metodo)
    @endif

    <div data-lineas class="flex flex-col gap-4">
        @foreach ($lineas as $i => $linea)
            @include('pedidos._linea', ['i' => $i, 'linea' => $linea, 'catalogo' => $catalogo])
        @endforeach
    </div>

    <template data-plantilla-linea>
        @include('pedidos._linea', ['i' => '__i__', 'linea' => ['cantidad' => 1, 'toppings' => []], 'catalogo' => $catalogo])
    </template>

    <div>
        <x-button variant="secondary" data-agregar-linea>
            <x-icon.plus /> Agregar otro producto
        </x-button>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl bg-leche p-4">
        <p class="text-xl">Total del pedido: <strong data-total class="font-titulo">₡0</strong></p>
        <div class="flex flex-wrap gap-2">
            <x-button :href="$cancelar" variant="secondary">Volver</x-button>
            <x-button type="submit" variant="success"><x-icon.check /> {{ $textoBoton }}</x-button>
        </div>
    </div>
</form>
