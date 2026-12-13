<?php

namespace Database\Seeders;

use App\Models\Comentario;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ComentarioSeeder extends Seeder{
    public function run():void{
        
        $productosIds = Producto::pluck('id')->all();

        //Creo los comentarios que tenia antes
        $textos=[
            'Excelente producto, llegó rápido y bien embalado.',
            'Muy buena relación precio-calidad.',
            'Cumple con lo que promete, lo volvería a comprar.',
            'El aroma dura todo el día, súper recomendable.',
            'Regular, esperaba un poco más por el precio.'
        ];

        //Creo nuevos comentarios para llegar a 30
        for($i = 1; $i <= 30; $i++){
            Comentario::create([
                'producto_id' => $productosIds[($i - 1) % count($productosIds)],
                'email' => "cliente{$i}@ejemplo.com",
                'comentario' => $textos[$i % count($textos)],
                'ranking' => rand(1, 5),
                'ip' => "127.0.0.{$i}",
                'aprobado' => $i <= 20, // 20 aprobados y 10 pendientes
                'fecha_creacion' => now()->subDays(2) // se restan dos dias a la fecha de creacion para probar la creacion de nuevos comentarios por ip
            ]);
        }
    }
}