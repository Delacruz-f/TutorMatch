<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionSeeder extends Seeder
{
    public function run(): void
    {
        $valores = [
            'comision_porcentaje'   => '20', // % que retiene la plataforma por clase
            'precio_plan_destacado' => '20', // S/ por mes
            'precio_plan_premium'   => '50', // S/ por mes
        ];

        foreach ($valores as $clave => $valor) {
            // insertOrIgnore: si ya existe, conserva el valor que tengas
            DB::table('configuraciones')->insertOrIgnore(['clave' => $clave, 'valor' => $valor]);
        }
    }
}
