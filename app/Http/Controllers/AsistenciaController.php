<?php

namespace App\Http\Controllers;

use App\Models\AsignacionMateria;
use App\Models\Asistencia;
use App\Models\AsistenciaEstudiante;
use App\Models\Grupos_academico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsistenciaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rol = Auth::user()->roles->pluck('name')->implode(', ');
        if($rol == 'Administrador') {
            $grupos = Grupos_academico::all();
            return view('admin.asistencias.index_administrador', compact('grupos'));
        } elseif($rol == 'Docente') {
            $docente = Auth::user()->docente;
            $grupos = Grupos_academico::where('docente_id', $docente->id)->get();
            return view('admin.asistencias.index_docente', compact('grupos'));
        } elseif($rol == 'Estudiante') {
            $estudiante = Auth::user()->estudiante;
            $matriculas = $estudiante->matriculaciones()->with(['asignacionMaterias.grupo_academico.materia','asignacionMaterias.grupo_academico.docente.usuario'])->get();
            return view('admin.asistencias.index_estudiante', compact('estudiante', 'matriculas'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($id)
    {
        $grupo = Grupos_academico::find($id);
        $asistencias = Asistencia::with('grupoAcademico','detalleAsistencias.estudiante')->where('grupo_academico_id', $id)->get();
        $asignaciones = AsignacionMateria::with('matriculacion.estudiante')
            ->where('grupo_academico_id', $id)
            ->get();
        return view('admin.asistencias.create', compact('asistencias', 'asignaciones', 'id', 'grupo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'grupo_academico_id' => 'required',
            'fecha' => 'required',
            'criterio' => 'required',
        ]);

        $asitencia = new Asistencia();
        $asitencia->grupo_academico_id = $request->grupo_academico_id;
        $asitencia->fecha = $request->fecha;
        $asitencia->observacion = $request->observacion;
        $asitencia->save();

        $criterio = $request->criterio;
        foreach ($criterio as $estudianteId => $estado) {
            AsistenciaEstudiante::create([
                'asistencia_id' => $asitencia->id,
                'estudiante_id' => $estudianteId,
                'estado' => $estado,
            ]);
        }

        return redirect()->back()
        ->with('success', 'Asistencia registrada correctamente.')
        ->with('icon', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Asistencia $asistencia)
    {
        //
    }
    public function show_admin($id)
    {
        $asistencias = Asistencia::with('grupoAcademico','detalleAsistencias.estudiante')->where('grupo_academico_id', $id)->get();
        $asignaciones = AsignacionMateria::with('matriculacion.estudiante')
            ->where('grupo_academico_id', $id)
            ->get();
        return view('admin.asistencias.show_admin', compact('asistencias', 'asignaciones','id'));
    }

    public function show_estudiante($id,$grupoAcademicoId)
    {
        // $estudiante = Auth::user()->estudiante;
        $asistencias = AsistenciaEstudiante::with(['asistencia.grupoAcademico.materia','estudiante', 'asistencia.grupoAcademico.docente.usuario'])
            ->where('estudiante_id', $id)
            ->whereHas('asistencia', function($query) use ($grupoAcademicoId) {
                $query->where('grupo_academico_id', $grupoAcademicoId);
            })->get();

        return view('admin.asistencias.show_estudiante', compact('asistencias','id'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Asistencia $asistencia)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Asistencia $asistencia)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //  echo "El ID que llegó es: " . $id;
        $asistencia = Asistencia::find($id);
        $asistencia->delete(); // Eliminar la asistencia principal

        return redirect()->back()
            ->with('mensaje', 'Asistencia eliminada correctamente.')
            ->with('icono', 'success');
    }
}
