<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactoRequest;
use App\Services\ContactoService;

class ContactoController extends Controller{
    public function index(){
        $areas = config('contacto.areas', []);

        return view('public.contacto', compact('areas'));
    }

    public function store(StoreContactoRequest $request, ContactoService $contactoService){
        $contactoService->enviarConsulta($request->validated());

        return back()->with('success', '¡Gracias por escribirnos! Tu consulta fue enviada correctamente.');
    }

}