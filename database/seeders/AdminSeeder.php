<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = config('admin.email');
        $password = config('admin.password');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)
            || !is_string($password)
            || strlen($password) < 12) {
            throw new RuntimeException(
                'Configura ADMIN_EMAIL y ADMIN_PASSWORD con al menos 12 caracteres de contraseña.'
            );
        }

        $admin = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrador',
                'password' => Hash::make($password),
                'rol' => 'admin',
            ]
        );

        if ($admin->rol !== 'admin') {
            throw new RuntimeException(
                'Ese correo ya pertenece a un usuario normal. Usa un correo reservado para el administrador.'
            );
        }
    }
}