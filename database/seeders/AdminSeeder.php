<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@donext.com'], // <-- cambia este correo por el que quieras usar
            [
                'name' => 'Administrador',
                'password' => Hash::make('Admin1234'), // <-- cambia esta contraseña
                'rol' => 'admin',
                'email_verified_at' => now(), // para que no le pida verificar correo
            ]
        );
    }
}