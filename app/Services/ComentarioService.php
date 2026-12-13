<?php

namespace App\Services;

use App\Mail\ComentarioPendienteMail;
use App\Models\Comentario;
use App\Models\Producto;
use DomainException;
use Illuminate\Support\Facades\Mail;

class ComentarioService
{
    public function yaComentoHoy(string $ip): bool{
        return Comentario::where('ip', $ip)
            ->whereDate('fecha_creacion', today())
            ->exists();
    }

    public function registrar(Producto $producto, array $datos, string $ip): Comentario{
        if ($this->yaComentoHoy($ip)) {
            throw new DomainException('Ya enviaste un comentario hoy. Podés volver a comentar mañana.');
        }

        $comentario = Comentario::create([
            'producto_id' => $producto->id,
            'email' => $datos['email'],
            'comentario' => $datos['comentario'],
            'ranking' => $datos['ranking'],
            'ip' => $ip,
            'fecha_creacion' => now()
        ]);

        $comentario->load('producto');

        Mail::to($comentario->email)->send(new ComentarioPendienteMail($comentario));

        return $comentario;
    }
}