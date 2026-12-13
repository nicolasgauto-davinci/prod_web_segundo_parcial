<?php

namespace App\Http\Controllers;

use App\Services\CatalogoService;

class HomeController extends Controller
{
    public function index(CatalogoService $catalogoService)
    {
        $productos = $catalogoService->productosDestacadosHome();

        return view('public.home', compact('productos'));
    }
}