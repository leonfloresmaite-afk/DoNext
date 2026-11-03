<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use App\Models\Materia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TareaController extends Controller
{
    public function index()
    {
         // Tareas del usuario autenticado, agrupadas por id de materia
    $tareas = Tarea::with('materia')
        ->where('user_id', Auth::id())
        ->orderBy('fecha_entrega')
        ->get()
        ->groupBy('materia_id');

    // Todas las materias disponibles (las crea el admin)
    $materias = Materia::orderBy('nombre')->get();

    return view('user.user_home', compact('tareas', 'materias'));
    }

    public function create()
    {
        $materias = Materia::all();
        return view('tareas.create', compact('materias'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
    'materia_id' => 'required|exists:materias,id',
    'titulo' => 'required|string|max:255',
    'descripcion' => 'nullable|string',
    'fecha_entrega' => 'required|date|after_or_equal:today',
]);
        

        Tarea::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha_entrega' => $request->fecha_entrega,
            'materia_id' => $request->materia_id,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('tareas.index')->with('exito', 'Recordatorio agregado.');
    }

    public function update(Request $request, Tarea $tarea)
    {
        // Solo marcar como completada, por ejemplo
        $tarea->update(['completada' => !$tarea->completada]);
        return back()->with('exito', 'Actualizado.');
    }

    public function destroy(Tarea $tarea)
    {
        $tarea->delete();
        return back()->with('exito', 'Recordatorio eliminado.');
    }
}
