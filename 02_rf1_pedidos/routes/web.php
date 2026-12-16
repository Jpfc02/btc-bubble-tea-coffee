<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\FacturaController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/', 'inicio')->name('inicio');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // RF1: Pedidos
    Route::get('/pedidos', [PedidoController::class, 'index'])->name('pedidos.index');
    Route::middleware('rol:admin,caja')->group(function () {
        Route::get('/pedidos/nuevo', [PedidoController::class, 'create'])->name('pedidos.create');
        Route::post('/pedidos', [PedidoController::class, 'store'])->name('pedidos.store');
        Route::get('/pedidos/{pedido}/editar', [PedidoController::class, 'edit'])->whereNumber('pedido')->name('pedidos.edit');
        Route::put('/pedidos/{pedido}', [PedidoController::class, 'update'])->whereNumber('pedido')->name('pedidos.update');
        Route::post('/pedidos/{pedido}/cancelar', [PedidoController::class, 'cancelar'])->whereNumber('pedido')->name('pedidos.cancelar');
    });
    Route::post('/pedidos/{pedido}/avanzar', [PedidoController::class, 'avanzar'])
        ->middleware('rol:admin,preparacion')->whereNumber('pedido')->name('pedidos.avanzar');
    Route::get('/pedidos/{pedido}', [PedidoController::class, 'show'])->whereNumber('pedido')->name('pedidos.show');

    // RF2: Inventario
    Route::get('inventario', [InventarioController::class, 'index'])->name('inventario.index');
    Route::post('inventario/insumos', [InventarioController::class, 'store'])->middleware('rol:admin');
    Route::post('inventario/entradas', [InventarioController::class, 'entrada'])->middleware('rol:admin,preparacion');
    Route::post('inventario/ajustes', [InventarioController::class, 'ajuste'])->middleware('rol:admin');

    // RF3: Clientes
    Route::resource('clientes', ClienteController::class)->only(['index', 'create', 'store', 'show']);

    // RF4: Facturación
    Route::middleware('rol:admin,caja')->group(function () {
        Route::get('facturas', [FacturaController::class, 'index'])->name('facturas.index');
        Route::get('pedidos/{pedido}/facturar', [FacturaController::class, 'create']);
        Route::post('pedidos/{pedido}/facturar', [FacturaController::class, 'store']);
        Route::get('facturas/{id}', [FacturaController::class, 'show'])->whereNumber('id')->name('facturas.show');
        Route::get('cierre', [FacturaController::class, 'cierre']);
        Route::post('cierre', [FacturaController::class, 'cerrar']);
    });
    Route::post('facturas/{id}/anular', [FacturaController::class, 'anular'])->middleware('rol:admin');

    // RF5: Usuarios
    Route::resource('usuarios', UsuarioController::class)->except(['show', 'destroy']);
});