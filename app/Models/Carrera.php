<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    use HasFactory;

    protected $table = 'carreras';

    protected $fillable = [
        'nombre',
    ];

    // Relacion uno a muchos
    public function materias()
    {
        return $this->hasMany(Materia::class);
    }

    public function matriculaciones()
    {
        return $this->hasMany(Matriculacion::class);
    }
    public function gruposAcademicos()
    {
        return $this->hasMany(Grupos_academico::class);
    }
}
