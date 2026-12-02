<?php

namespace App\Http\Controllers;

use App\Models\Producto;

class HomeController extends Controller{
    public function index(){
        $topRanqueadosIds = Producto::visibles()
        ->withAvg(['comentarios' => fn($q) => $q->where('aprobado', true)], 'ranking')
        ->orderByDesc('comentarios_avg_ranking')
        ->limit(10)
        ->pluck('id');

        $productos = Producto::visibles()
        ->with('marca')
        ->withAvg(['comentarios' => fn($q) => $q->where('aprobado', true)], 'ranking')
        ->where(function($q) use ($topRanqueadosIds){
            $q->whereIn('id', $topRanqueadosIds)->orWhere('destacado', true);
        })
        ->inRandomOrder()
        ->limit(6)
        ->get();

        return view('public.home', compact('productos'));
    }
}