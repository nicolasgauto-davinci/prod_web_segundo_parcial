<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UsuarioRequest;
use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Support\Facades\Auth;

class UsuarioController extends Controller
{
    public function index(){
        $usuarios = Usuario::with('perfil')->orderBy('nombre')->get();

        return view('admin.usuarios.index', compact('usuarios'));
    }

    public function create(){
        $perfiles = Perfil::orderBy('nombre')->get();

        return view('admin.usuarios.create', compact('perfiles'));
    }

    public function store(UsuarioRequest $request){
        $datos = $request->validated();
        $datos['perfil_id'] = $datos['perfil_id'] ?: null;

        Usuario::create($datos);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario creado correctamente');
    }

    public function edit(Usuario $usuario){
        $perfiles = Perfil::orderBy('nombre')->get();

        return view('admin.usuarios.edit', compact('usuario', 'perfiles'));
    }

    public function update(UsuarioRequest $request, Usuario $usuario){
        $datos = $request->validated();
        $datos['perfil_id'] = $datos['perfil_id'] ?: null;

        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        $usuario->update($datos);

        return redirect()->route('admin.usuarios.index')->with('success', 'Usuario actualizado correctamente');
    }

    public function toggle(Usuario $usuario){
        if ($usuario->activo && $usuario->id === Auth::id()) {
            return back()->with('error', 'No podés inactivar tu propio usuario');
        }

        $usuario->update(['activo' => !$usuario->activo]);
        $estado = $usuario->activo ? 'activado' : 'inactivado';

        return back()->with('success', "El usuario <<{$usuario->nombre}>> fue {$estado}");
    }
}
