<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\CategoriaRequest;

class CategoriaController extends Controller{
    public function index(Request $request){
        $padreActual = null;

        if ($request->filled('padre_id')){
            $padreActual = Categoria::padres()->findOrFail($request->integer('padre_id'));
            $categorias = $padreActual->subcategorias()->orderBy('nombre')->get();
        } 
        else {
            $categorias = Categoria::padres()->withCount('subcategorias')->orderBy('nombre')->get();
        }

        return view('admin.categorias.index', compact('categorias', 'padreActual'));
    }

    public function create(Request $request){
        $categoriasPadre = Categoria::padres()->orderBy('nombre')->get();
        $padrePreseleccionado = $request->integer('padre_id') ?: null;

        return view('admin.categorias.create', compact('categoriasPadre', 'padrePreseleccionado'));
    }

    public function store(CategoriaRequest $request){
        $datos = $request->validated();

        Categoria::create([
            'nombre' => $datos['nombre'],
            'categoria_padre_id' => $datos['categoria_padre_id'],
        ]);

        return redirect()
        ->route('admin.categorias.index', $datos['categoria_padre_id'] ? ['padre_id' => $datos['categoria_padre_id']] : [])
        ->with('success', 'Categoría creada correctamente');
    }

    public function edit(Categoria $categoria){
        $categoriasPadre = Categoria::padres()
        ->where('id', '!=', $categoria->id)
        ->orderBy('nombre')
        ->get();

        return view('admin.categorias.edit', compact('categoria', 'categoriasPadre'));
    }

    public function update(CategoriaRequest $request, Categoria $categoria){
        $datos = $request->validated();

        $categoria->update([
            'nombre' => $datos['nombre'],
            'categoria_padre_id' => $datos['categoria_padre_id'],
        ]);

        return redirect()
        ->route('admin.categorias.index', $datos['categoria_padre_id'] ? ['padre_id' => $datos['categoria_padre_id']] : [])
        ->with('success', 'Categoría actualizada correctamente');
    }

    public function toggle(Categoria $categoria){
        $categoria->update(['activo' => ! $categoria->activo]);
        $estado = $categoria->activo ? 'activada' : 'inactivada';
        return back()->with('success', "La categoría <<{$categoria->nombre}>> fue {$estado}");
    }
    
}