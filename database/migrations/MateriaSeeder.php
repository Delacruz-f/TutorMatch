<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MateriaSeeder extends Seeder
{
    public function run(): void
    {
        $materias = [
            'Matemáticas', 'Cálculo', 'Álgebra Lineal', 'Estadística', 'Física',
            'Química', 'Programación', 'Bases de Datos', 'Inglés', 'Contabilidad',
        ];

        foreach ($materias as $nombre) {
            DB::table('materias')->insertOrIgnore([
                'nombre'     => $nombre,
                'slug'       => Str::slug($nombre),
                'activo'     => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
