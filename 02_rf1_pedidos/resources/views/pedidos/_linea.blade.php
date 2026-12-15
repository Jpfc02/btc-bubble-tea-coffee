{{-- Una línea del pedido. $i = índice, $linea = valores actuales, $catalogo = opciones. --}}
@php
    $clase = fn (string $nombre) => $errors->has("lineas.$i.$nombre") ? 'border-rojo' : 'border-cafe/40';
    $elegidos = array_map('intval', $linea['toppings'] ?? []);
@endphp
<div data-linea class="rounded-xl border border-cafe/15 bg-white p-4 shadow-sm">
    <div class="mb-3 flex items-center justify-between gap-2">
        <h4>Bebida o producto</h4>
        <button type="button" data-quitar
                class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-lg px-3 font-semibold text-rojo hover:bg-leche">
            <x-icon.trash /> Quitar
        </button>
    </div>

    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="flex flex-col gap-1 lg:col-span-2">
            <label for="linea-{{ $i }}-producto" class="font-semibold">Producto <span class="text-rojo" aria-hidden="true">*</span></label>
            <select id="linea-{{ $i }}-producto" name="lineas[{{ $i }}][producto_id]" data-campo="producto" required
                    class="min-h-11 rounded-lg border-2 bg-white px-3 py-2 {{ $clase('producto_id') }}">
                <option value="">Elija un producto</option>
                @foreach ($catalogo['productos'] as $producto)
                    <option value="{{ $producto->id }}" data-precio="{{ $producto->precio_base }}"
                            @selected((int) ($linea['producto_id'] ?? 0) === $producto->id)>
                        {{ $producto->nombre }} ({{ \App\Support\Formato::colones($producto->precio_base) }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1">
            <label for="linea-{{ $i }}-tamano" class="font-semibold">Tamaño <span class="text-rojo" aria-hidden="true">*</span></label>
            <select id="linea-{{ $i }}-tamano" name="lineas[{{ $i }}][tamano_id]" data-campo="tamano" required
                    class="min-h-11 rounded-lg border-2 bg-white px-3 py-2 {{ $clase('tamano_id') }}">
                <option value="">Elija el tamaño</option>
                @foreach ($catalogo['tamanos'] as $tamano)
                    <option value="{{ $tamano->id }}" data-recargo="{{ $tamano->recargo }}"
                            @selected((int) ($linea['tamano_id'] ?? 0) === $tamano->id)>
                        {{ $tamano->nombre }}@if ((float) $tamano->recargo > 0) (+{{ \App\Support\Formato::colones($tamano->recargo) }})@endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1">
            <label for="linea-{{ $i }}-base" class="font-semibold">Base <span class="text-rojo" aria-hidden="true">*</span></label>
            <select id="linea-{{ $i }}-base" name="lineas[{{ $i }}][base_id]" data-campo="base" required
                    class="min-h-11 rounded-lg border-2 bg-white px-3 py-2 {{ $clase('base_id') }}">
                <option value="">Elija la base</option>
                @foreach ($catalogo['bases'] as $base)
                    <option value="{{ $base->id }}" data-recargo="{{ $base->recargo }}"
                            @selected((int) ($linea['base_id'] ?? 0) === $base->id)>
                        {{ $base->nombre }}@if ((float) $base->recargo > 0) (+{{ \App\Support\Formato::colones($base->recargo) }})@endif
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1">
            <label for="linea-{{ $i }}-azucar" class="font-semibold">Azúcar <span class="text-rojo" aria-hidden="true">*</span></label>
            <select id="linea-{{ $i }}-azucar" name="lineas[{{ $i }}][nivel_azucar_id]" required
                    class="min-h-11 rounded-lg border-2 bg-white px-3 py-2 {{ $clase('nivel_azucar_id') }}">
                <option value="">Elija el nivel</option>
                @foreach ($catalogo['niveles'] as $nivel)
                    <option value="{{ $nivel->id }}" @selected((int) ($linea['nivel_azucar_id'] ?? 0) === $nivel->id)>{{ $nivel->descripcion }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1">
            <label for="linea-{{ $i }}-cantidad" class="font-semibold">Cantidad <span class="text-rojo" aria-hidden="true">*</span></label>
            <input id="linea-{{ $i }}-cantidad" name="lineas[{{ $i }}][cantidad]" type="number" min="1" max="20" step="1" required
                   value="{{ $linea['cantidad'] ?? 1 }}" data-campo="cantidad"
                   class="min-h-11 rounded-lg border-2 bg-white px-3 py-2 {{ $clase('cantidad') }}">
        </div>
    </div>

    <fieldset class="mt-4">
        <legend class="mb-2 font-semibold">Toppings (opcional)</legend>
        <div class="flex flex-wrap gap-2">
            @foreach ($catalogo['toppings'] as $topping)
                <label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-lg border-2 border-cafe/30 bg-crema px-3 has-[:checked]:border-taro has-[:checked]:bg-leche">
                    <input type="checkbox" name="lineas[{{ $i }}][toppings][]" value="{{ $topping->id }}"
                           data-campo="topping" data-precio="{{ $topping->precio }}"
                           class="size-5 accent-taro" @checked(in_array($topping->id, $elegidos, true))>
                    <span>{{ $topping->nombre }} <span class="text-sm">(+{{ \App\Support\Formato::colones($topping->precio) }})</span></span>
                </label>
            @endforeach
        </div>
    </fieldset>

    <p class="mt-4 text-right">
        Precio unitario: <strong data-precio-unitario>₡0</strong>
        · Subtotal: <strong data-subtotal>₡0</strong>
    </p>
</div>
