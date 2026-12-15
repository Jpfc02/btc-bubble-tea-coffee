<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index()
    {
        $usuarios = Usuario::with('rol')->orderBy('nombre_completo')->get();
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        return view('usuarios.create', ['roles' => Rol::all()]);
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre_completo' => ['required', 'string', 'max:120'],
            'usuario' => ['required', 'string', 'max:50', 'unique:usuarios,usuario'],
            'password' => ['required', 'string', 'min:8'],
            'rol_id' => ['required', 'exists:roles,id'],
        ]);

        $datos['password'] = Hash::make($datos['password']);
        $datos['activo'] = true;

        Usuario::create($datos);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario creado');
    }

    public function edit(Usuario $usuario)
    {
        return view('usuarios.edit', [
            'usuario' => $usuario,
            'roles' => Rol::all(),
        ]);
    }

    public function update(Request $request, Usuario $usuario)
    {
        $datos = $request->validate([
            'rol_id' => ['required', 'exists:roles,id'],
        ]);

        $datos['activo'] = $request->boolean('activo');
        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('ok', 'Usuario actualizado');
    }
}