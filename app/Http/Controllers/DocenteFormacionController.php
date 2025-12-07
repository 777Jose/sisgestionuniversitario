<?php

namespace App\Http\Controllers;

use App\Models\DocenteFormacion;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DocenteFormacionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,$id)
    {
        // $datos = request()->all();
        // return response()->json($datos);
        $request->validate([
            'titulo' => 'required',
            'institucion' => 'required',
            'nivel' => 'required',
            'ano_graduacion' => 'required',
            'archivo' => 'required'
        ]);

        $formacion = new DocenteFormacion();
        $formacion->docente_id = $id;
        $formacion->titulo = $request->titulo;
        $formacion->institucion = $request->institucion;
        $formacion->nivel = $request->nivel;
        $formacion->ano_graduacion = $request->ano_graduacion;
        
        
        $archivo = $request->file('archivo');
        $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
        $rutadestino = public_path('uploads/archivos_docente');
        $archivo->move($rutadestino, $nombreArchivo);
        $archivoPath = 'uploads/archivos_docente/' . $nombreArchivo;
        
        $formacion->archivo = $archivoPath;
        $formacion->save();

        return redirect()->back()
        ->with('mensaje', 'Se registro exitosamente.')
        ->with('icono', 'success');
    }

    /**
     * Display the specified resource.
     */
    public function show(DocenteFormacion $docenteFormacion)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(DocenteFormacion $docenteFormacion)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, DocenteFormacion $docenteFormacion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $formacion = DocenteFormacion::find($id);

        if (file_exists(public_path($formacion->archivo))) {
            unlink(public_path($formacion->archivo));
        }
        $formacion->delete();

        return redirect()->back()
        ->with('mensaje', 'Se elimino la formacion del docente correctamente.')
        ->with('icono', 'success');
    }
}
