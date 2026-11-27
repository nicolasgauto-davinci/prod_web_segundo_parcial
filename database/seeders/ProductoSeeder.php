<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder{
    public function run():void{
        $subcategorias = Categoria::whereNotNull('categoria_padre_id')->pluck('id')->all();
        $marcas = Marca::pluck('id')->all();

        //Creo los productos que tenia al ppio del otro proyecto
        $productosBase = [
            ['Perfume Idôle Edp 100 Ml Lancôme', 'Fragancia floral chipre de larga duración.', 'Idôle 100ml', 19999, 'producto1.jpg', true, true],
            ['Perfume Natura Aura Alba', 'Aroma fresco y envolvente para uso diario.', 'Aura Alba', 19999, 'producto2.jpg', true, true],
            ['Depiladora Ipl Philips Lumea Prestige', 'Depilación por luz pulsada con sensores.', 'Bri947', 45999, 'producto3.jpg', true, true],
            ['Perfume Her Secret Pink Absolu 80ml', 'Eau de parfum femenino intenso.', 'Her Secret 80ml', 24999, 'producto4.jpg', true, true],
            ['Modelador Multifunción Mantra Air Nova', 'Secador y modelador con tecnología iónica.', 'Air Nova Nude', 38500, 'producto5.jpg', true, true],
            ['Set Renergie Triple Serum 50 Ml', 'Tratamiento facial antiedad triple acción.', 'Renergie 50ml', 52000, 'producto6.jpg', true, true]
        ];

        foreach($productosBase as $i => $p){
            Producto::create([
                'nombre' => $p[0],
                'descripcion' => $p[1],
                'modelo' => $p[2],
                'precio' => $p[3],
                'imagen' => $p[4],
                'destacado' => $p[5],
                'activo' => $p[6],
                'categoria_id' => $subcategorias[$i % count($subcategorias)],
                'marca_id' => $marcas[$i % count($marcas)],
            ]);
        }

        //Creo nuevos productos random para llegar a 20
        for($i = 7; $i <= 20; $i++){
            Producto::create([
                'nombre' => "Producto City Farmac #{$i}",
                'descripcion' => "Descripción de prueba para el producto #{$i} del catálogo.",
                'modelo' => "CF-00{$i}",
                'precio' => rand(5000, 60000),
                'imagen' => 'producto7a20.jpg',
                'destacado' => $i <= 4,     //10 destacados
                'activo' => $i <= 17,       // Los ultimos 3 quedan inactivos
                'categoria_id' => $subcategorias[$i % count($subcategorias)],
                'marca_id' => $marcas[$i % count($marcas)]
            ]);
        }

    }
}