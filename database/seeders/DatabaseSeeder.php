<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder{
    public function run(): void{
        $this->call([
            CategoriaSeeder::class,
            MarcaSeeder::class,
            ProductoSeeder::class,
            ComentarioSeeder::class,
            SeccionSeeder::class,
            PerfilSeeder::class,
            UsuarioSeeder::class
        ]);
    }
}
