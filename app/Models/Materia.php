<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Materia extends Model
{
    protected $fillable = [
        'nombre',
        'color',
    ];

    public function tareas()
    {
        return $this->hasMany(Tarea::class);
    }
}
