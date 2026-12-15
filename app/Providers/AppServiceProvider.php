<?php

namespace App\Providers;

use App\Models\Usuario;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // La autenticación usa la tabla `usuarios` del DN01 (no la tabla `users` de Laravel).
        config(['auth.providers.users.model' => Usuario::class]);
    }

    public function boot(): void
    {
        //
    }
}
