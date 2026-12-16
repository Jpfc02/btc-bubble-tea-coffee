{{-- HU-CLI-05, criterio 3: corrección manual de preferencias --}}
@extends('layouts.app')
@section('titulo', 'Preferencias del cliente')
@section('contenido')
<h1 class="font-montserrat text-2xl font-bold text-primary mb-6">Preferencias de {{ $cliente->nombre }}</h1>

<form method="POST" action="{{ route('clientes.preferencias.update', $cliente) }}" class="max-w-xl space-y-5">
    @csrf @method('PUT')
    <div>
        <label for="base" class="block font-semibold mb-1">Base</label>
        <select id="base" name="base" class="w-full rounded-lg border border-gray-300 px-4 py-3">
            @foreach ($bases as $base)
                <option value="{{ $base->id }}" @selected(optional($cliente->preferencia)->base_id == $base->id)>{{ $base->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="azucar" class="block font-semibold mb-1">Nivel de azúcar</label>
        <select id="azucar" name="azucar" class="w-full rounded-lg border border-gray-300 px-4 py-3">
            @foreach ($endulzantes as $e)
                <option value="{{ $e->id }}" @selected(optional($cliente->preferencia)->endulzante_id == $e->id)>{{ $e->nivel }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="toppings" class="block font-semibold mb-1">Toppings habituales</label>
        <select id="toppings" name="toppings[]" multiple class="w-full rounded-lg border border-gray-300 px-4 py-3 h-40">
            @foreach ($toppings as $t)
                <option value="{{ $t->id }}">{{ $t->nombre }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="w-full rounded-lg bg-primary py-3 text-lg font-semibold text-white">Guardar preferencias</button>
</form>
@endsection
