@props(['name', 'label', 'options' => [], 'selected' => null, 'placeholder' => null, 'hint' => null, 'required' => false])

{{-- $options: arreglo id => texto --}}
<x-field :name="$name" :label="$label" :hint="$hint" :required="$required">
    <select
        id="{{ $name }}"
        name="{{ $name }}"
        @required($required)
        {{ $attributes->class([
            'min-h-11 w-full rounded-lg border-2 bg-white px-3 py-2 text-cafe',
            'border-cafe/40' => ! $errors->has($name),
            'border-rojo' => $errors->has($name),
        ]) }}
    >
        @if ($placeholder)
            <option value="">{{ $placeholder }}</option>
        @endif
        @foreach ($options as $valor => $texto)
            <option value="{{ $valor }}" @selected((string) old($name, $selected) === (string) $valor)>{{ $texto }}</option>
        @endforeach
    </select>
</x-field>
