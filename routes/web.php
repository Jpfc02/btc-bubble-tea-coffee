<?php
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LoginController;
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
    Route::resource('clientes', ClienteController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('usuarios', UsuarioController::class)->except(['show', 'destroy']);
});
