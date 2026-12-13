<?php

namespace App\Services;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Database\Eloquent\Collection;

class CatalogoService
{
    public function productosDestacadosHome(int $limite = 6): Collection
    {
        $topRanqueadosIds = Producto::visibles()
            ->withAvg(['comentarios' => fn ($q) => $q->where('aprobado', true)], 'ranking')
            ->orderByDesc('comentarios_avg_ranking')
            ->limit(10)
            ->pluck('id');

        return Producto::visibles()
            ->with('marca')
            ->withAvg(['comentarios' => fn ($q) => $q->where('aprobado', true)], 'ranking')
            ->where(function ($q) use ($topRanqueadosIds) {
                $q->whereIn('id', $topRanqueadosIds)->orWhere('destacado', true);
            })
            ->inRandomOrder()
            ->limit($limite)
            ->get();
    }

    public function categoriasActivas(): Collection
    {
        return Categoria::padres()
            ->where('activo', true)
            ->with(['subcategorias' => fn ($q) => $q->where('activo', true)])
            ->orderBy('nombre')
            ->get();
    }

    public function marcasActivas(): Collection
    {
        return Marca::where('activo', true)->orderBy('nombre')->get();
    }

    public function listarProductos(?int $categoriaId, ?int $marcaId, ?string $orden): Collection
    {
        $query = Producto::visibles()
            ->with(['marca', 'categoria.padre'])
            ->withAvg(['comentarios' => fn ($q) => $q->where('aprobado', true)], 'ranking');

        if ($categoriaId) {
            $query->where(function ($q) use ($categoriaId) {
                $q->where('categoria_id', $categoriaId)
                    ->orWhereHas('categoria', fn ($c) => $c->where('categoria_padre_id', $categoriaId));
            });
        }

        if ($marcaId) {
            $query->where('marca_id', $marcaId);
        }

        match ($orden) {
            'ranking_desc' => $query->orderByDesc('comentarios_avg_ranking')->orderByDesc('id'),
            'alfabetico_asc' => $query->orderBy('nombre', 'asc'),
            'alfabetico_desc' => $query->orderBy('nombre', 'desc'),
            default => $query->orderByDesc('destacado')->orderByDesc('id'),
        };

        return $query->get();
    }

    public function buscarProductoVisible(int $id): ?Producto
    {
        return Producto::visibles()
            ->with([
                'marca',
                'categoria.padre',
                'comentarios' => fn ($q) => $q->where('aprobado', true)->orderByDesc('fecha_creacion'),
            ])
            ->withAvg(['comentarios' => fn ($q) => $q->where('aprobado', true)], 'ranking')
            ->find($id);
    }

    public function esVisible(Producto $producto): bool
    {
        return Producto::visibles()->whereKey($producto->id)->exists();
    }
}