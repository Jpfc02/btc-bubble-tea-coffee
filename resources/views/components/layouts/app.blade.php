@php
    $usuario = auth()->user();
    $menu = \App\Support\Menu::para($usuario);
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $titulo ?? 'Inicio' }} · BTC Bubble Tea Coffee</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col">
    <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:left-2 focus:top-2 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Saltar al contenido</a>

    {{-- Encabezado --}}
    <header class="bg-taro text-white">
        <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3">
            <a href="{{ url('/') }}" class="flex items-baseline gap-2 text-white no-underline">
                <span class="font-titulo text-2xl font-semibold">BTC</span>
                <span class="hidden sm:inline">Bubble Tea Coffee</span>
            </a>
            @if ($usuario)
                <div class="flex items-center gap-3">
                    <p class="text-right text-sm leading-tight">
                        <span class="block font-semibold">{{ $usuario->nombre_completo }}</span>
                        <span class="block">{{ $usuario->rol->nombre }}</span>
                    </p>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center gap-2 rounded-lg border-2 border-white px-4 font-semibold text-white hover:bg-white hover:text-taro">
                            <x-icon.arrow-right-on-rectangle />
                            <span class="hidden sm:inline">Salir</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </header>

    <div class="mx-auto flex w-full max-w-7xl flex-1 flex-col gap-4 px-4 py-4 md:flex-row md:gap-6">
        {{-- Menú: barra horizontal en celular, lateral en pantallas grandes --}}
        @if ($usuario)
            <nav aria-label="Menú principal" class="md:w-56 md:shrink-0">
                <ul class="flex gap-2 overflow-x-auto pb-1 md:flex-col md:overflow-visible">
                    @foreach ($menu as $item)
                        <li class="shrink-0">
                            @if ($item['activo'])
                                <a href="{{ route($item['ruta']) }}"
                                   @if ($item['actual']) aria-current="page" @endif
                                   class="flex min-h-11 items-center gap-3 rounded-lg px-4 py-2 font-semibold no-underline {{ $item['actual'] ? 'bg-taro text-white' : 'bg-white text-taro hover:bg-leche' }}">
                                    <x-dynamic-component :component="'icon.'.$item['icono']" class="size-6" />
                                    {{ $item['texto'] }}
                                </a>
                            @else
                                <span class="flex min-h-11 items-center gap-3 rounded-lg px-4 py-2 text-cafe/60" title="Módulo en desarrollo">
                                    <x-dynamic-component :component="'icon.'.$item['icono']" class="size-6" />
                                    {{ $item['texto'] }}
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </nav>
        @endif

        <main id="contenido" class="min-w-0 flex-1">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h1>{{ $titulo ?? 'Inicio' }}</h1>
                @isset($acciones)
                    <div class="flex flex-wrap gap-2">{{ $acciones }}</div>
                @endisset
            </div>

            @if (session('exito'))
                <x-alert type="success" class="mb-4">{{ session('exito') }}</x-alert>
            @endif
            @if (session('error'))
                <x-alert type="error" class="mb-4">{{ session('error') }}</x-alert>
            @endif
            <x-errors class="mb-4" />

            {{ $slot }}
        </main>
    </div>

    {{-- Pie de página --}}
    <footer class="border-t border-cafe/15 bg-white py-3 text-center text-sm text-cafe/80">
        BTC Bubble Tea Coffee · Cartago, Costa Rica · Universidad Fidélitas, SC603, Grupo 7
    </footer>
</body>
</html>
