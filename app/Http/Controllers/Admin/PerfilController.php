<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PerfilRequest;
use App\Models\Perfil;
use App\Models\Seccion;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    public function index(){
        $perfiles = Perfil::with('secciones')
        ->withCount('usuarios')
        ->orderBy('nombre')
        ->get();

        return view('admin.perfiles.index', compact('perfiles'));
    }

    public function create(){
        $secciones = Seccion::orderBy('nombre')->get();

        return view('admin.perfiles.create', compact('secciones'));
    }

    public function store(PerfilRequest $request){
        $perfil = Perfil::create([
            'nombre' => $request->validated('nombre'),
        ]);

        $perfil->secciones()->sync($request->validated('secciones'));

        return redirect()->route('admin.perfiles.index')->with('success', 'Perfil creado correctamente');
    }

    public function edit(Perfil $perfil){
        $perfil->load('secciones');
        $secciones = Seccion::orderBy('nombre')->get();

        return view('admin.perfiles.edit', compact('perfil', 'secciones'));
    }

    public function update(PerfilRequest $request, Perfil $perfil){
        $perfil->update([
            'nombre' => $request->validated('nombre'),
        ]);

        $perfil->secciones()->sync($request->validated('secciones'));

        return redirect()->route('admin.perfiles.index')->with('success', 'Perfil actualizado correctamente');
    }

    public function toggle(Perfil $perfil){
        if ($perfil->activo && $perfil->id === Auth::user()->perfil_id) {
            return back()->with('error', 'No podés inactivar el perfil con el que estás logueado');
        }

        $perfil->update(['activo' => !$perfil->activo]);
        $estado = $perfil->activo ? 'activado' : 'inactivado';

        return back()->with('success', "El perfil <<{$perfil->nombre}>> fue {$estado}");
    }

}
