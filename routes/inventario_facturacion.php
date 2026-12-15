<?php
use App\Http\Controllers\{FacturaController as F, InventarioController as I};
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::get('inventario', [I::class, 'index'])->name('inventario');
    Route::post('inventario/insumos', [I::class, 'store'])->middleware('rol:dueno');
    Route::post('inventario/entradas', [I::class, 'entrada'])->middleware('rol:dueno,preparacion');
    Route::post('inventario/ajustes', [I::class, 'ajuste'])->middleware('rol:dueno');
    Route::middleware('rol:dueno,caja')->group(function () {
        Route::get('facturas', [F::class, 'index'])->name('facturas');
        Route::get('pedidos/{pedido}/facturar', [F::class, 'create']);
        Route::post('pedidos/{pedido}/facturar', [F::class, 'store']);
        Route::get('facturas/{id}', [F::class, 'show'])->whereNumber('id')->name('facturas.show');
        Route::get('cierre', [F::class, 'cierre']);
        Route::post('cierre', [F::class, 'cerrar']);
    });
    Route::post('facturas/{id}/anular', [F::class, 'anular'])->middleware('rol:dueno');
});
