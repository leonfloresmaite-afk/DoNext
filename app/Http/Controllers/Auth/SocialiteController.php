<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    // Redirigir al usuario a Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // Recibir la respuesta de Google
    public function handleGoogleCallback()
{
    $googleUser = Socialite::driver('google')->user();

    // Correo predeterminado del administrador
    $adminEmail = 'admin@donext.com';

    // Buscar usuario existente
    $user = User::firstOrCreate(
        ['email' => $googleUser->getEmail()],
        [
            'name' => $googleUser->getName(),
            'password' => bcrypt(Str::random(16)),
            'email_verified_at' => now(),
            'google_id' => $googleUser->getId(),
            'rol' => $googleUser->getEmail() === $adminEmail
                ? 'admin'
                : 'normal',
        ]
    );

    // Asegurar el rol del administrador
    if ($user->email === $adminEmail && $user->rol !== 'admin') {
        $user->rol = 'admin';
        $user->save();
    }

    Auth::login($user);

    // Administrador
    if ($user->rol === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // Usuario normal
    return redirect('/preview-tareas');
}
}