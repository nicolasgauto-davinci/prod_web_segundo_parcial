<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function store(Request $request){
        $padreId = $request->input('categoria_padre_id') ?: null;

        $datos = $request->validate([
            'categoria_padre_id' => [
                'nullable',
                Rule::exists('categorias', 'id')->whereNull('categoria_padre_id'),
            ],
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')->where(function ($q) use ($padreId) {
                    return $padreId === null
                        ? $q->whereNull('categoria_padre_id')
                        : $q->where('categoria_padre_id', $padreId);
                }),
            ],
        ]);

        Categoria::create([
            'nombre' => $datos['nombre'],
            'categoria_padre_id' => $padreId,
        ]);

        return redirect()->route('admin.categorias.index', $padreId ? ['padre_id' => $padreId] : [])
            ->with('success', 'Categoría creada correctamente.');
    }

    public function edit(Categoria $categoria){
        $categoriasPadre = Categoria::padres()
        ->where('id', '!=', $categoria->id)
        ->orderBy('nombre')
        ->get();

        return view('admin.categorias.edit', compact('categoria', 'categoriasPadre'));
    }

    public function update(Request $request, Categoria $categoria){
        $padreId = $request->input('categoria_padre_id') ?: null;

        $datos = $request->validate([
            'categoria_padre_id' => [
                'nullable',
                Rule::exists('categorias', 'id')->whereNull('categoria_padre_id'),
                Rule::notIn([$categoria->id]),
            ],
            'nombre' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nombre')
                    ->ignore($categoria->id)
                    ->where(function ($q) use ($padreId) {
                        return $padreId === null
                            ? $q->whereNull('categoria_padre_id')
                            : $q->where('categoria_padre_id', $padreId);
                    }),
            ],
        ]);

        $categoria->update([
            'nombre' => $datos['nombre'],
            'categoria_padre_id' => $padreId,
        ]);

        return redirect()->route('admin.categorias.index', $padreId ? ['padre_id' => $padreId] : [])
            ->with('success', 'Categoria actualizada correctamente');
    }

    public function toggle(Categoria $categoria){
        $categoria->update(['activo' => ! $categoria->activo]);
        $estado = $categoria->activo ? 'activada' : 'inactivada';
        return back()->with('success', "La categoría <<{$categoria->nombre}>> fue {$estado}");
    }
    
}