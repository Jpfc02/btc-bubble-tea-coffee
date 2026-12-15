<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $titulo ?? 'Ingresar' }} · BTC Bubble Tea Coffee</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-crema">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center gap-6 p-6">
        <div class="text-center">
            <p class="font-titulo text-3xl font-semibold text-taro">BTC</p>
            <p class="text-cafe">Bubble Tea Coffee</p>
        </div>
        {{ $slot }}
        <p class="text-center text-sm text-cafe/80">Sistema de pedidos, inventario, clientes y facturación</p>
    </main>
</body>
</html>
