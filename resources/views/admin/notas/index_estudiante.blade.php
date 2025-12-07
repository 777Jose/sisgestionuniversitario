@extends('adminlte::page')

@section('content_header')
    <h1><b>Notas finales del estudiante : {{ $estudiante->nombres." ".$estudiante->paterno." ".$estudiante->materno }}</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="acccordion" id="accordionExample">
                @foreach ($matriculas as $matricula )
                    <div class="card">
                        <div class="card-header" style="background-color: orange" id="heading{{ $matricula->id }}">
                            <h2 class="mb-0">
                                <button class="btn btn-link btn btn-block text-left" type="button" data-toggle="collapse" 
                                data-target="#collapse{{ $matricula->id }}" aria-expanded="true" 
                                aria-controls="collapse{{ $matricula->id }}">
                                    <b style="color: black">
                                        {{ 'Matricula| '.$matricula->gestion->nombre. ' | '.$matricula->nivel->nombre. ' | '.$matricula->periodo->nombre. ' | '.$matricula->carrera->nombre }}
                                    </b>
                                </button>
                            </h2>
                        </div>
                        <div id="collapse{{ $matricula->id }}" class="collapse show" aria-labelledby="heading{{ $matricula->id }}">
                            <div class="card-body">
                                <b>Materias asiganadas:</b>
                                <hr>
                                <table class="table table-bordered table-striped table-over table-sm" id="">
                                    <thead>
                                        <tr>
                                            <th>Nro</th>
                                            <th>Docente</th>
                                            <th>Materia</th>
                                            <th>Nota Final</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $contador = 1;
                                        @endphp
                                        @foreach ($matricula->asignacionMaterias as $asignacion )
                                            <tr>
                                                <td>{{ $contador++ }}</td>
                                                <td>{{ $asignacion->grupo_academico->docente->nombres." ".$asignacion->grupo_academico->docente->paterno." ".$asignacion->grupo_academico->docente->materno }}</td>
                                                <td>{{ $asignacion->grupo_academico->materia->nombre }}</td>
                                                <td style="text-align: center">
                                                    @if($asignacion->nota_final == null)
                                                        <span>---</span>
                                                    @else
                                                        {{ $asignacion->nota_final }}
                                                    @endif
                                                </td>
                                                <td style="text-align: center">
                                                    @if ($asignacion->estado == 'aprobo')
                                                        <span class="badge badge-success">APROBADO</span>
                                                    @elseif ($asignacion->estado == 'reprobo')
                                                        <span class="badge badge-danger">REPROBADO</span>
                                                    @else
                                                        <span class="badge badge-warning">Sin nota</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@stop

@section('css')

@stop

@section('js')

@stop