<?php

namespace Database\Seeders;

use App\Models\Marca;
use Illuminate\Database\Seeder;

class MarcaSeeder extends Seeder{
    public function run():void{
        $marcas = [
            'Lancôme',
            'Natura',
            'Philips',
            'Antonio Banderas',
            'Mantra Beauty'
        ];

        foreach($marcas as $nombre){
            Marca::create([
                'nombre' => $nombre,
                'activo' => true
            ]);
        }
    }
}