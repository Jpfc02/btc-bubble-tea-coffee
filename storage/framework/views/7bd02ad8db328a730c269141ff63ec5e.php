<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo e($titulo ?? 'Ingresar'); ?> · BTC Bubble Tea Coffee</title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-crema">
    <main class="mx-auto flex min-h-screen max-w-md flex-col justify-center gap-6 p-6">
        <div class="text-center">
            <p class="font-titulo text-3xl font-semibold text-taro">BTC</p>
            <p class="text-cafe">Bubble Tea Coffee</p>
        </div>
        <?php echo e($slot); ?>

        <p class="text-center text-sm text-cafe/80">Sistema de pedidos, inventario, clientes y facturación</p>
    </main>
</body>
</html>
<?php /**PATH C:\Users\franc\Downloads\BTC\btc-bubble-tea-coffee\resources\views/components/layouts/guest.blade.php ENDPATH**/ ?>