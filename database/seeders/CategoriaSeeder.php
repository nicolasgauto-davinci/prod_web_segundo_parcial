<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder{
    public function run():void{
        $estructura = [
            'Farmacia' => ['Venta Libre', 'Recetados'],
            'Perfumería' => ['Fragancias Nacionales', 'Fragancias Importadas'],
            'Cuidado Personal' => ['Capilar', 'Skin Care']
        ];

        foreach($estructura as $nombrePadre => $hijas){
            $padre = Categoria::create([
                'nombre' => $nombrePadre,
                'categoria_padre_id' => null,
                'activo' => true
            ]);

            foreach ($hijas as $nombreHija){
                Categoria::create([
                    'nombre' => $nombreHija,
                    'categoria_padre_id' => $padre->id,
                    'activo' => true
                ]);
            }
        }
    }
}