<?php

use App\Http\Controllers\LoginController;
use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas web
|--------------------------------------------------------------------------
| Toda ruta de un módulo declara los roles que pueden usarla (middleware `rol:`).
| Roles: admin (dueño/administrador), caja y preparacion. Matriz de permisos: DN01, sección Seguridad.
| Cada módulo agrega sus rutas aquí, con el nombre `modulo.accion` (ej. pedidos.index);
| el menú de la plantilla se activa solo cuando existe la ruta `modulo.index`.
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/', 'inicio')->name('inicio');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    // RF1: pedidos y personalización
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
});
