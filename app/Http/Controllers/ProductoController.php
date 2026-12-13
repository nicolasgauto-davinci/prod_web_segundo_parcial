<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreComentarioRequest;
use App\Models\Producto;
use App\Services\CatalogoService;
use App\Services\ComentarioService;
use DomainException;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function index(Request $request, CatalogoService $catalogoService)
    {
        $categoriasMenu = $catalogoService->categoriasActivas();
        $marcasMenu = $catalogoService->marcasActivas();
        $productos = $catalogoService->listarProductos(
            $request->filled('categoria') ? $request->integer('categoria') : null,
            $request->filled('marca') ? $request->integer('marca') : null,
            $request->get('orden')
        );

        return view('public.productos.index', compact('productos', 'categoriasMenu', 'marcasMenu'));
    }

    public function show($id, CatalogoService $catalogoService)
    {
        $producto = $catalogoService->buscarProductoVisible((int) $id);

        if (! $producto) {
            abort(404);
        }

        return view('public.productos.show', compact('producto'));
    }

    public function storeComentario(
        StoreComentarioRequest $request,
        Producto $producto,
        ComentarioService $comentarioService,
        CatalogoService $catalogoService
    ) {
        if (! $catalogoService->esVisible($producto)) {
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