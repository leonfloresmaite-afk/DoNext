<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\InvalidStateException;

class SocialiteController extends Controller
{
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        if (!config('services.google.client_id') ||
            !config('services.google.client_secret') ||
            !config('services.google.redirect')) {
            return $this->googleError('El inicio de sesión con Google aún no está configurado.');
        }

        $request->session()->put('google_link_user', Auth::id());

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $linkUserId = $request->session()->pull('google_link_user');
        if ($linkUserId !== Auth::id()) {
            return $this->googleError('Tu sesión cambió. Vuelve a iniciar el proceso con Google.');
        }

        if ($request->filled('error') || !$request->filled('code')) {
            return $this->googleError('No se completó el inicio de sesión con Google.');
        }

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (InvalidStateException | GuzzleException $exception) {
            return $this->googleError('No se pudo validar el inicio de sesión con Google. Intenta de nuevo.');
        }

        $googleId = (string) $googleUser->getId();
        $email = Str::lower(trim((string) $googleUser->getEmail()));
        $profile = $googleUser->getRaw();

        if ($googleId === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || ($profile['email_verified'] ?? false) !== true) {
            return $this->googleError('Google debe proporcionar un correo verificado para iniciar sesión.');
        }

        $googleManagesEmail = Str::endsWith($email, '@gmail.com') || !empty($profile['hd']);

        try {
            $user = DB::transaction(function () use ($googleId, $email, $googleUser, $googleManagesEmail, $linkUserId) {
                $linkedUser = User::where('google_id', $googleId)->first();

                if ($linkedUser !== null) {
                    return $linkUserId === null || $linkedUser->getKey() === $linkUserId
                        ? $linkedUser
                        : null;
                }

                $user = User::where('email', $email)->lockForUpdate()->first();

                if ($user !== null) {
                    if ($linkUserId !== $user->getKey()
                        || Str::lower($user->email) !== $email
                        || ($user->google_id !== null && $user->google_id !== $googleId)) {
                        return null;
                    }
                } elseif ($linkUserId !== null) {
                    return null;
                } else {
                    $user = new User([
                        'name' => $googleUser->getName() ?: $email,
                        'email' => $email,
                        'password' => Str::random(48),
                        'rol' => 'normal',
                    ]);
                }

                $user->google_id = $googleId;
                if ($googleManagesEmail) {
                    $user->email_verified_at ??= now();
                }
                $user->save();

                return $user;
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            return $this->googleError('La cuenta cambió durante el inicio de sesión. Intenta de nuevo.');
        }

        if ($user === null) {
            return $this->googleError(
                $linkUserId === null
                    ? 'Ya existe una cuenta con ese correo. Entra con tu contraseña y selecciona Vincular Google.'
                    : 'Usa una cuenta de Google con el mismo correo que tu cuenta de DoNext y que no esté vinculada a otro usuario.'
            );
        }

        if ($linkUserId === null) {
            Auth::login($user);
            $request->session()->regenerate();
        }

        return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'tareas.index');
    }

    private function googleError(string $message): RedirectResponse
    {
        $user = Auth::user();
        $route = $user === null ? 'login' : ($user->isAdmin() ? 'admin.dashboard' : 'tareas.index');

        return redirect()->route($route)->withErrors(['google' => $message]);
    }
}
