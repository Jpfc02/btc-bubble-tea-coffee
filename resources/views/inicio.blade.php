@php($menu = \App\Support\Menu::para(auth()->user()))
<x-layouts.app titulo="Inicio">
    <p class="mb-4 text-lg">Bienvenido, {{ auth()->user()->nombre_completo }}. Elija un módulo para empezar.</p>

    <ul class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($menu as $item)
            <li>
                @if ($item['activo'])
                    <a href="{{ route($item['ruta']) }}" class="flex min-h-24 items-center gap-4 rounded-xl border border-cafe/15 bg-white p-5 font-semibold text-taro shadow-sm hover:bg-leche">
                        <x-dynamic-component :component="'icon.'.$item['icono']" class="size-8" />
                        <span class="font-titulo text-xl">{{ $item['texto'] }}</span>
                    </a>
                @else
                    <div class="flex min-h-24 items-center gap-4 rounded-xl border border-dashed border-cafe/30 p-5 text-cafe/70">
                        <x-dynamic-component :component="'icon.'.$item['icono']" class="size-8" />
                        <span><span class="font-titulo text-xl">{{ $item['texto'] }}</span><br><span class="text-sm">Módulo en desarrollo</span></span>
                    </div>
                @endif
            </li>
        @endforeach
    </ul>
</x-layouts.app>
