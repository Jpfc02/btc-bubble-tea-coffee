@props(['titulo' => null])

<section {{ $attributes->class('rounded-xl border border-cafe/15 bg-white p-5 shadow-sm') }}>
    @if ($titulo)
        <h3 class="mb-3">{{ $titulo }}</h3>
    @endif
    {{ $slot }}
</section>
