<?php

namespace App\Services;

use App\Mail\ContactoConsultaMail;
use Illuminate\Support\Facades\Mail;

class ContactoService
{
    public function enviarConsulta(array $datos):void{
        $area = config("contacto.areas.{$datos['area']}");

        Mail::to($area['email'])->send(
            new ContactoConsultaMail($datos, $area['nombre'])
        );
    }
}