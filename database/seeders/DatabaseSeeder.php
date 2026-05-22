<?php

namespace Database\Seeders;

use App\Models\Partida;
use App\Models\Progreso_prueba;
use App\Models\User;
use App\Models\Usuario;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {



        $this->call(PruebaSeeder::class);
        $this->call(PistaSeeder::class);

        Usuario::factory(10)->create();

    }
}
