<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Materia;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $usuarios = User::orderBy('created_at', 'desc')->get();

        $materias = Materia::withCount('tareas')
            ->orderBy('nombre')
            ->get();

        return view(
            'admin.dashboard',
            compact('usuarios', 'materias')
        );
    }


    // =========================================
    // ELIMINAR USUARIO
    // =========================================

    public function destroyUser(User $usuario)
    {
        // Evitar eliminar administradores
        if ($usuario->rol === 'admin') {

            return redirect()
                ->route('admin.dashboard', ['tab' => 'usuarios'])
                ->with(
                    'error',
                    'No puedes eliminar una cuenta de administrador.'
                );
        }


        // Evitar que el administrador se elimine a sí mismo
        if (auth()->id() === $usuario->id) {

            return redirect()
                ->route('admin.dashboard', ['tab' => 'usuarios'])
                ->with(
                    'error',
                    'No puedes eliminar tu propia cuenta.'
                );
        }


        // Eliminar de la base de datos
        $usuario->delete();


        return redirect()
            ->route('admin.dashboard', ['tab' => 'usuarios'])
            ->with(
                'exito_usuario',
                'Usuario eliminado correctamente.'
            );
    }
}