{{-- Tabla reutilizable. Uso: <x-table><x-slot:head><th>..</th></x-slot:head> filas </x-table> --}}
<div class="overflow-x-auto rounded-xl border border-cafe/15 bg-white shadow-sm">
    <table {{ $attributes->class('min-w-full text-left') }}>
        <thead class="bg-taro text-white">
            <tr class="[&>th]:px-4 [&>th]:py-3 [&>th]:font-semibold">{{ $head }}</tr>
        </thead>
        <tbody class="divide-y divide-cafe/10 [&>tr:hover]:bg-leche/50 [&>tr>td]:px-4 [&>tr>td]:py-3">
            {{ $slot }}
        </tbody>
    </table>
</div>
