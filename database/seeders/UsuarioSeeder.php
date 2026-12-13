<?php

namespace Database\Seeders;

use App\Models\Perfil;
use App\Models\Usuario;
use Illuminate\Database\Seeder;

class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        $perfilAdmin = Perfil::where('nombre', 'Administrador')->first();
        $perfilModComentarios = Perfil::where('nombre', 'Moderador comentarios')->first();
        $perfilModProductos = Perfil::where('nombre', 'Moderador productos')->first();

        Usuario::create([
            'nombre' => 'Administrador City Farmac',
            'email' => 'admin@cityfarmac.com',
            'password' => 'admin1234',
            'perfil_id' => $perfilAdmin->id
        ]);

        Usuario::create([
            'nombre' => 'Moderador Comentarios City Farmac',
            'email' => 'moderador1@cityfarmac.com',
            'password' => 'moder1234',
            'perfil_id' => $perfilModComentarios->id
        ]);

        Usuario::create([
            'nombre' => 'Moderador Productos City Farmac',
            'email' => 'moderador2@cityfarmac.com',
            'password' => 'moder1234',
            'perfil_id' => $perfilModProductos->id
        ]);
    }
}
