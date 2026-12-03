<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller{
    public function index(){
        return view('public.contacto');
    }

    public function store(Request $request){
        $request->validate([
            'nombre' => 'required|string|max:120',
            'email' => 'required|email|max:120',
            'telefono' => 'required|string|max:40',
            'area' => 'required|string|max:80',
            'comentario' => 'required|string',
        ]);

        //Simulacion de envio del mensaje
        return back()->with('success', '¡Gracias por escribirnos! Tu consulta fue enviada correctamente.');
    }

}