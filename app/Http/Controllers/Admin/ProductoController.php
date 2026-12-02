<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductoController extends Controller{
    public function index(Request $request){
        $categoriasPadre = Categoria::padres()->with('subcategorias')->orderBy('nombre')->get();
        $query = Producto::with(['marca', 'categoria.padre'])->orderByDesc('id');

        if($request->filled('subcategoria_id')){
            $query->where('categoria_id', $request->integer('subcategoria_id'));
        }
        elseif($request->filled('categoria_id')){
            $padreId = $request->integer('categoria_id');
            $query->whereHas('categoria', fn($q) => $q->where('categoria_padre_id', $padreId));
        }

        $productos = $query->get();

        return view('admin.productos.index', compact('productos', 'categoriasPadre'));
    }

    public function create(){
        $categoriasPadre = Categoria::padres()->with('subcategorias')->orderBy('nombre')->get();
        $marcas = Marca::orderBy('nombre')->get();

        return view('admin.productos.create', compact('categoriasPadre', 'marcas'));
    }

    public function store(Request $request){
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'required|string',
            'modelo' => 'required|string|max:100',
            'precio' => 'required|numeric|gt:0',
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->whereNotNull('categoria_padre_id')],
            'marca_id' => 'required|exists:marcas,id',
            'imagen' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'destacado' => 'nullable|boolean',
        ]);

        $datos['imagen'] = $request->file('imagen')->store('productos', 'public');
        $datos['destacado'] = $request->boolean('destacado');

        Producto::create($datos);

        return redirect()->route('admin.productos.index')
        ->with('success', 'Producto creado correctamente');
    }

    public function edit(Producto $producto){
        $categoriasPadre = Categoria::padres()->with('subcategorias')->orderBy('nombre')->get();
        $marcas = Marca::orderBy('nombre')->get();

        return view('admin.productos.edit', compact('producto', 'categoriasPadre', 'marcas'));
    }

    public function update(Request $request, Producto $producto){
        $datos = $request->validate([
            'nombre' => 'required|string|max:150',
            'descripcion' => 'required|string',
            'modelo' => 'required|string|max:100',
            'precio' => 'required|numeric|gt:0',
            'categoria_id' => ['required', Rule::exists('categorias', 'id')->whereNotNull('categoria_padre_id')],
            'marca_id' => 'required|exists:marcas,id',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'destacado' => 'nullable|boolean',
        ]);

        if($request->hasFile('imagen')){
            $datos['imagen'] = $request->file('imagen')->store('productos', 'public');
        }
        else{
            unset($datos['imagen']);
        }

        $datos['destacado'] = $request->boolean('destacado');
        $producto->update($datos);

        return redirect()->route('admin.productos.index')
        ->with('success', 'Producto actualizado correctamente');
    }

    public function toggle(Producto $producto){
        $producto->update(['activo' => !$producto->activo]);
        $estado = $producto->activo ? 'activado' : 'inactivado';

        return back()->with('success', "El producto <<{$producto->nombre}>> fue {$estado}");
    }

}