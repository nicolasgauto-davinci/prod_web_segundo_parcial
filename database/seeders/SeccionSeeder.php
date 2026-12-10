<?php

namespace Database\Seeders;

use App\Models\Seccion;
use Illuminate\Database\Seeder;

class SeccionSeeder extends Seeder
{
    public function run(): void
    {
        $secciones = [
            ['nombre' => 'Productos', 'clave' => 'productos'],
            ['nombre' => 'Categorías', 'clave' => 'categorias'],
            ['nombre' => 'Marcas', 'clave' => 'marcas'],
            ['nombre' => 'Comentarios', 'clave' => 'comentarios'],
            ['nombre' => 'Usuarios', 'clave' => 'usuarios'],
            ['nombre' => 'Perfiles', 'clave' => 'perfiles']
        ];

        foreach($secciones as $seccion){
            Seccion::create($seccion);
        }
    }
}
