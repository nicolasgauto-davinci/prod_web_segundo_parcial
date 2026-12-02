<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Producto;
use Illuminate\Http\Request;

class ComentarioController extends Controller{
    public function index(Request $request){
        $query = Comentario::with('producto')->orderByDesc('fecha_creacion');
        $productoFiltrado = null;

        if ($request->filled('producto_id')) {
            $productoFiltrado = Producto::find($request->integer('producto_id'));
            if ($productoFiltrado) {
                $query->where('producto_id', $productoFiltrado->id);
            }
        }

        if ($request->get('estado') === 'activos') {
            $query->where('aprobado', true);
        }
        elseif ($request->get('estado') === 'inactivos') {
            $query->where('aprobado', false);
        }

        $comentarios = $query->get();

        return view('admin.comentarios.index', compact('comentarios', 'productoFiltrado'));
    }

    public function toggle(Comentario $comentario){
        $comentario->update(['aprobado' => ! $comentario->aprobado]);
        $estado = $comentario->aprobado ? 'aprobado' : 'desaprobado';

        return back()->with('success', "El comentario fue {$estado} correctamente.");
    }
}