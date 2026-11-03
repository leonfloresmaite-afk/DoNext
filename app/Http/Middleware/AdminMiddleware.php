<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Si el usuario está autenticado y es admin, permite el acceso
        if (auth()->check() && auth()->user()->rol === 'admin') {
            return $next($request);
        }

        // 2. Si está autenticado pero NO es admin, redirige a las tareas en vez de bloquear con 403
        if (auth()->check()) {
            return redirect('/preview-tareas')->with('error', 'No tienes permisos de administrador.');
        }

        // 3. Si ni siquiera está logueado, lo manda al login
        return redirect()->route('login');
    }
}