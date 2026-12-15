<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'usuario' => ['required', 'string', 'max:50'],
            'password' => ['required', 'string'],
        ], [
            'usuario.required' => 'Escriba su usuario.',
            'password.required' => 'Escriba su contraseña.',
        ]);

        $llave = Str::lower($datos['usuario']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($llave, 5)) {
            $segundos = RateLimiter::availableIn($llave);
            throw ValidationException::withMessages([
                'usuario' => "Demasiados intentos. Intente de nuevo en {$segundos} segundos.",
            ]);
        }

        // Solo inician sesión las cuentas activas. El mensaje es genérico: no revela
        // si falló el usuario, la contraseña o si la cuenta está desactivada.
        $ingreso = Auth::attempt([
            'usuario' => $datos['usuario'],
            'password' => $datos['password'],
            'activo' => true,
        ]);

        if (! $ingreso) {
            RateLimiter::hit($llave, 60);

            throw ValidationException::withMessages([
                'usuario' => 'Usuario o contraseña incorrectos.',
            ]);
        }

        RateLimiter::clear($llave);
        $request->session()->regenerate();

        return redirect()->intended(url('/'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
