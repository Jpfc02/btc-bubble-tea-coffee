@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'required' => false])

<x-field :name="$name" :label="$label" :hint="$hint" :required="$required">
    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
        @required($required)
        {{ $attributes->class([
            'min-h-11 w-full rounded-lg border-2 bg-white px-3 py-2 text-cafe',
            'border-cafe/40' => ! $errors->has($name),
            'border-rojo' => $errors->has($name),
        ]) }}
    >
</x-field>
