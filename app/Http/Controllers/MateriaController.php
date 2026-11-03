<?php

namespace App\Http\Controllers;

use App\Models\Materia;
use Illuminate\Http\Request;

class MateriaController extends Controller
{

    public function create()
    {
        return view('materias.create');
    }

   public function store(Request $request)
{
    $request->validate([
        'nombre' => 'required|string|max:255',
        'color' => 'nullable|string|max:20',
    ]);

    Materia::create([
        'nombre' => $request->nombre,
        'color' => $request->color,
    ]);

    return redirect()
        ->route('admin.dashboard', [ 'tab' => 'materias' ])
        ->with('exito', 'Materia creada correctamente.');
}
    public function edit(Materia $materia)
    {
        return view('materias.edit', compact('materia'));
    }

    public function update(Request $request, Materia $materia)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'color' => 'nullable|string|max:20',
        ]);

        $materia->update($request->all());

        return redirect()
            ->route('admin.dashboard')
            ->with('exito', 'Materia actualizada.');
    }

    public function destroy(Materia $materia)
    {
        $materia->delete();
        return redirect()
    ->route('admin.dashboard', [ 'tab' => 'materias' ])
    ->with('exito', 'Materia eliminada correctamente.');
    }
}
