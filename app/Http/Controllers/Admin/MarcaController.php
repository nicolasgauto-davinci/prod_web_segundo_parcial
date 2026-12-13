<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Http\Requests\Admin\MarcaRequest;

class MarcaController extends Controller{
    public function index(){
        $marcas = Marca::orderBy('nombre')->get();
        return view('admin.marcas.index', compact('marcas'));
    }
    public function create(){
        return view('admin.marcas.create');
    }

    public function store(MarcaRequest $request){
        Marca::create($request->validated());

        return redirect()->route('admin.marcas.index')
        ->with('success', 'Marca creada correctamente');
    }

    public function edit(Marca $marca){
        return view('admin.marcas.edit', compact('marca'));
    }

    public function update(MarcaRequest $request, Marca $marca){
        $marca->update($request->validated());

        return redirect()->route('admin.marcas.index')
        ->with('success', 'Marca actualizada correctamente');
    }

    public function toggle(Marca $marca){
        $marca->update(['activo' => !$marca->activo]);
        $estado = $marca->activo ? 'activada' : 'inactivada';
        return back()->with('success', "La marca <<{$marca->nombre}>> fue {$estado}");
    }

}