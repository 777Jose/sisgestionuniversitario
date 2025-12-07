<?php

namespace App\Http\Controllers;

use App\Models\Carrera;
use App\Models\Docente;
use App\Models\Gestion;
use App\Models\Grupos_academico;
use App\Models\Materia;
use App\Models\Nivel;
use App\Models\Paralelo;
use App\Models\Periodo;
use App\Models\Turno;
use Illuminate\Http\Request;

class GruposAcademicoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gruposAcademicos = Grupos_academico::with(['docente.usuario', 'gestion', 'nivel', 'carrera', 'periodo', 'materia', 'turno', 'paralelo'])->get();
        return view('admin.grupos_academicos.index',compact('gruposAcademicos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $docentes = Docente::all();
        $gestiones = Gestion::all();
        $niveles = Nivel::all();
        $carreras = Carrera::all();
        $periodos = Periodo::all();
        $materias = Materia::all();
        $turnos = Turno::all();
        $paralelos = Paralelo::all();
        return view('admin.grupos_academicos.create', compact('docentes', 'gestiones', 'niveles', 'carreras', 'periodos', 'materias', 'turnos', 'paralelos'));
    }
    public function buscar_docente($id)
    {
        $docente = Docente::with('usuario','formacion')->find($id);
        if (!$docente) {
            return response()->json(['error' => 'Docente no encontrado']);
        } 

        $docente->foto_url = url($docente->foto);

        return response()->json($docente);
    }
    public function materiasPorCarrera($carrera_id)
    {
        $materias = Materia::where('carrera_id', $carrera_id)->get();
        return response()->json($materias);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // $datos = request()->all();
        // return response()->json($datos);
        $request->validate([
            'docente_id' => 'required',
            'gestion_id' => 'required',
            'nivel_id' => 'required',
            'carrera_id' => 'required',
            'periodo_id' => 'required',
            'materia_id' => 'required',
            'turno_id' => 'required',
            'paralelo_id' => 'required',
            'cupos_maximos' => 'required',
        ]);

        $existe = Grupos_academico::where([
            ['docente_id', $request->docente_id],
            ['gestion_id', $request->gestion_id],
            ['nivel_id', $request->nivel_id],
            ['carrera_id', $request->carrera_id],
            ['periodo_id', $request->periodo_id],
            ['materia_id', $request->materia_id],
            ['turno_id', $request->turno_id],
            ['paralelo_id', $request->paralelo_id],
            ])->first();
        if ($existe) {
            return redirect()->route('admin.grupos_academicos.index')
                ->withInput()
                ->with('mensaje', 'Ya existe un grupo académico con los mismos datos')
                ->with('icono', 'warning');
        }

        $grupo_academico = new Grupos_academico();
        $grupo_academico->docente_id = $request->docente_id;
        $grupo_academico->gestion_id = $request->gestion_id;
        $grupo_academico->nivel_id = $request->nivel_id;
        $grupo_academico->carrera_id = $request->carrera_id;
        $grupo_academico->periodo_id = $request->periodo_id;
        $grupo_academico->materia_id = $request->materia_id;
        $grupo_academico->turno_id = $request->turno_id;
        $grupo_academico->paralelo_id = $request->paralelo_id;
        $grupo_academico->cupo_maximo = $request->cupos_maximos;
        $grupo_academico->estado = 'activo';
        $grupo_academico->fecha_asignacion = now();
        $grupo_academico->save();

        return redirect()->route('admin.grupos_academicos.index')
        ->with('mensaje', 'Grupo Academico registrado correctamente')
        ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(Grupos_academico $grupos_academico)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $grupoAcademico = Grupos_academico::with(['docente.usuario','docente.formacion', 'gestion', 'nivel', 'carrera', 'periodo', 'materia', 'turno', 'paralelo'])->find($id);
        $docentes = Docente::all();
        $gestiones = Gestion::all();
        $niveles = Nivel::all();
        $carreras = Carrera::all();
        $periodos = Periodo::all();
        $materias = Materia::all();
        $turnos = Turno::all();
        $paralelos = Paralelo::all();
        return view('admin.grupos_academicos.edit', compact('grupoAcademico', 'docentes', 'gestiones', 'niveles', 'carreras', 'periodos', 'materias', 'turnos', 'paralelos'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        // $datos = request()->all();
        // return response()->json($datos);
        $request->validate([
            'docente_id' => 'required',
            'gestion_id' => 'required',
            'nivel_id' => 'required',
            'carrera_id' => 'required',
            'periodo_id' => 'required',
            'materia_id' => 'required',
            'turno_id' => 'required',
            'paralelo_id' => 'required',
            'cupos_maximos' => 'required',
        ]);

        $existe = Grupos_academico::where([
            ['docente_id', $request->docente_id],
            ['gestion_id', $request->gestion_id],
            ['nivel_id', $request->nivel_id],
            ['carrera_id', $request->carrera_id],
            ['periodo_id', $request->periodo_id],
            ['materia_id', $request->materia_id],
            ['turno_id', $request->turno_id],
            ['paralelo_id', $request->paralelo_id],
            ])->first();
        if ($existe) {
            return redirect()->route('admin.grupos_academicos.index')
                ->withInput()
                ->with('mensaje', 'Ya existe un grupo académico con los mismos datos')
                ->with('icono', 'warning');
        }

        $grupo_academico = Grupos_academico::find($id);
        $grupo_academico->docente_id = $request->docente_id;
        $grupo_academico->gestion_id = $request->gestion_id;
        $grupo_academico->nivel_id = $request->nivel_id;
        $grupo_academico->carrera_id = $request->carrera_id;
        $grupo_academico->periodo_id = $request->periodo_id;
        $grupo_academico->materia_id = $request->materia_id;
        $grupo_academico->turno_id = $request->turno_id;
        $grupo_academico->paralelo_id = $request->paralelo_id;
        $grupo_academico->cupo_maximo = $request->cupos_maximos;
        $grupo_academico->estado = 'activo';

        $grupo_academico->fecha_asignacion = now();
        $grupo_academico->save();

        return redirect()->route('admin.grupos_academicos.index')
        ->with('mensaje', 'Grupo Academico actualizado correctamente')
        ->with('icono', 'success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $grupo_academico = Grupos_academico::find($id);
        $grupo_academico->delete();
        return redirect()->route('admin.grupos_academicos.index')
            ->with('mensaje', 'Grupo Academico eliminado correctamente')
            ->with('icono', 'success');
        
    }
}
