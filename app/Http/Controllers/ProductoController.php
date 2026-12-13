<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Http\Request;
use App\Http\Requests\StoreComentarioRequest;
use App\Services\ComentarioService;
use DomainException;

class ProductoController extends Controller{
    public function index(Request $request){

        //Menu de categorias
        $categoriasMenu = Categoria::padres()
        ->where('activo', true)
        ->with(['subcategorias' => fn($q) => $q->where('activo', true)])
        ->orderBy('nombre')
        ->get();

        $marcasMenu = Marca::where('activo', true)->orderBy('nombre')->get();

        $query = Producto::visibles()
            ->with(['marca', 'categoria.padre'])
            ->withAvg(['comentarios' => fn($q) => $q->where('aprobado', true)], 'ranking');
        
        //Filtro de categorias
        if($request->filled('categoria')){
            $catId = $request->integer('categoria');
            $query->where(function($q) use ($catId){
                $q->where('categoria_id', $catId)
                ->orWhereHas('categoria', fn($c) => $c->where('categoria_padre_id', $catId));
            });
        }

        //Filtro de marcas
        if($request->filled('marca')){
            $query->where('marca_id', $request->integer('marca'));
        }

        match ($request->get('orden')) {
            'ranking_desc' => $query->orderByDesc('comentarios_avg_ranking')->orderByDesc('id'),
            'alfabetico_asc' => $query->orderBy('nombre', 'asc'),
            'alfabetico_desc' => $query->orderBy('nombre', 'desc'),
            default => $query->orderByDesc('destacado')->orderByDesc('id'),
        };

        $productos = $query->get();

        return view('public.productos.index', compact('productos', 'categoriasMenu', 'marcasMenu'));
    }

    public function show($id){
        $producto = Producto::visibles()->with([
            'marca', 'categoria.padre',
            'comentarios' => fn($q) => $q->where('aprobado', true)->orderByDesc('fecha_creacion')
        ])
        ->withAvg(['comentarios' => fn ($q) => $q->where('aprobado', true)], 'ranking')
        ->find($id);

        if(!$producto){
            abort(404);
        }
        return view('public.productos.show', compact('producto'));
    }

    public function storeComentario(StoreComentarioRequest $request, Producto $producto, ComentarioService $comentarioService){
        if (!Producto::visibles()->whereKey($producto->id)->exists()) {
            abort(404);
        }

        try {
            $comentarioService->registrar($producto, $request->validated(), $request->ip());
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return back()->with('success', '¡Gracias! Tu comentario fue recibido y quedó pendiente de moderación');
    }

}