<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    /**
     * Crea el primer administrador.
     * Define en el .env:  SEED_ADMIN_EMAIL  y  SEED_ADMIN_PASSWORD
     * Si no defines la contraseña, se genera una y se muestra en pantalla UNA vez.
     */
    public function run(): void
    {
        $email = env('SEED_ADMIN_EMAIL', 'admin@tutormatch.com');

        if (User::where('email', $email)->exists()) {
            $this->command?->info("El administrador {$email} ya existe. No se modifica.");
            return;
        }

        $password = env('SEED_ADMIN_PASSWORD') ?: Str::random(16);

        // El modelo User aplica el hash a 'password' (cast "hashed")
        $admin = new User([
            'nombre'   => 'Administrador',
            'apellido' => 'TutorMatch',
            'email'    => $email,
            'password' => $password,
            'rol'      => 'administrador',
            'estado'   => 'activo',
        ]);
        $admin->email_verified_at = now();
        $admin->save();

        $this->command?->warn("Administrador creado: {$email}");
        if (! env('SEED_ADMIN_PASSWORD')) {
            $this->command?->warn("Contraseña generada (guárdala, no se vuelve a mostrar): {$password}");
        }
    }
}
