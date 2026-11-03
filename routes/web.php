<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\TareaController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


// =====================================================
// RUTA PRINCIPAL
// =====================================================

Route::get('/', function () {

    if (Auth::check()) {

        if (Auth::user()->rol === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('tareas.index');
    }

    return redirect()->route('login');
});



// =====================================================
// RUTAS PÚBLICAS Y AUTENTICACIÓN
// =====================================================

Route::middleware('guest')->group(function () {

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');


    Route::post(
        '/login',
        [AuthController::class, 'login']
    );

});



// =====================================================
// REGISTRO
// =====================================================

Route::post(
    '/register',
    [AuthController::class, 'register']
)->name('register');



// =====================================================
// AVISO DE PRIVACIDAD
// =====================================================

Route::get('/aviso-privacidad', function () {

    return view('privacidad');

})->name('privacidad');



// =====================================================
// LOGIN CON GOOGLE
// =====================================================

Route::get(
    '/auth/google',
    [SocialiteController::class, 'redirectToGoogle']
)->name('auth.google');


Route::get(
    '/auth/google/callback',
    [SocialiteController::class, 'handleGoogleCallback']
);



// =====================================================
// CERRAR SESIÓN
// =====================================================

Route::get('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();

    request()->session()->regenerateToken();

    return redirect()->route('login');

})->name('logout');



// =====================================================
// RUTAS DE USUARIO - TAREAS
// =====================================================

Route::middleware('auth')->group(function () {


    // -------------------------------------------------
    // PÁGINA PRINCIPAL DEL USUARIO
    // -------------------------------------------------

    Route::get(
        '/user-home',
        [TareaController::class, 'index']
    )->name('tareas.index');



    // -------------------------------------------------
    // CREAR NUEVA TAREA
    // -------------------------------------------------

    Route::post(
        '/tareas',
        [TareaController::class, 'store']
    )->name('tareas.store');



    // -------------------------------------------------
    // ACTUALIZAR / COMPLETAR TAREA
    // -------------------------------------------------

    Route::put(
        '/tareas/{tarea}',
        [TareaController::class, 'update']
    )->name('tareas.update');



    // -------------------------------------------------
    // ELIMINAR TAREA
    // -------------------------------------------------

    Route::delete(
        '/tareas/{tarea}',
        [TareaController::class, 'destroy']
    )->name('tareas.destroy');


});



// =====================================================
// RUTAS DEL ADMINISTRADOR
// =====================================================

Route::middleware(['auth', 'admin'])->group(function () {


    // -------------------------------------------------
    // PANEL ADMINISTRADOR
    // -------------------------------------------------

    Route::get(
        '/admin',
        [AdminController::class, 'dashboard']
    )->name('admin.dashboard');



    // -------------------------------------------------
    // ELIMINAR USUARIOS
    // -------------------------------------------------

    Route::delete(
        '/admin/usuarios/{usuario}',
        [AdminController::class, 'destroyUser']
    )->name('admin.usuarios.destroy');



    // -------------------------------------------------
    // MATERIAS
    // -------------------------------------------------

    Route::resource(
        'materias',
        MateriaController::class
    )->only([
        'store',
        'destroy'
    ]);


});