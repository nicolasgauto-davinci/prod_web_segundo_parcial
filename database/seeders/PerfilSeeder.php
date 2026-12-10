<?php

namespace Database\Seeders;

use App\Models\Perfil;
use App\Models\Seccion;
use Illuminate\Database\Seeder;

class PerfilSeeder extends Seeder
{
    public function run(): void
    {
        $admin = Perfil::create([
            'nombre' => 'Administrador'
        ]);
        $admin->secciones()->sync(Seccion::pluck('id'));

        $moderadorComentarios = Perfil::create([
            'nombre' => 'Moderador comentarios'
        ]);
        $moderadorComentarios->secciones()->sync(
            Seccion::where('clave', 'comentarios')->pluck('id')
        );

        $moderadorProductos = Perfil::create([
            'nombre' => 'Moderador productos'
        ]);
        $moderadorProductos->secciones()->sync(
            Seccion::where('clave', 'productos')->pluck('id')
        );
    }
}
