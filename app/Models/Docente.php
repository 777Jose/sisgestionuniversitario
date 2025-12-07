<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Docente extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'nombres',
        'paterno',
        'materno',
        'ci',
        'fecha_nacimiento',
        'telefono',
        'direccion',
        'profesion',
        'foto',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function formacion()
    {
        return $this->hasMany(DocenteFormacion::class, 'docente_id');
    }
    public function gruposAcademicos()
    {
        return $this->hasMany(Grupos_academico::class);
    }
}
