<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos mínimos para que la aplicación funcione en una base nueva.
     * Es seguro ejecutarlo varias veces (no duplica registros).
     */
    public function run(): void
    {
        $this->call([
            ConfiguracionSeeder::class,
            MateriaSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
