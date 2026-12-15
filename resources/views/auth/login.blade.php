<x-layouts.guest titulo="Ingresar">
    <x-card>
        <h1 class="mb-4 text-center">Ingresar</h1>

        <form method="POST" action="{{ route('login.store') }}" class="flex flex-col gap-4" novalidate>
            @csrf

            <x-input name="usuario" label="Usuario" autocomplete="username" autofocus required />
            <x-input name="password" label="Contraseña" type="password" autocomplete="current-password" required />

            <x-button type="submit" class="w-full">Ingresar</x-button>
        </form>
    </x-card>
</x-layouts.guest>
