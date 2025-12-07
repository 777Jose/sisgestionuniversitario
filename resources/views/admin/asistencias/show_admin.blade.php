@extends('adminlte::page')

@section('content_header')
    <h1>Listado de Asistencia del grupo academico</h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Asistencias registradas</h3>
                </div>
                <!-- /<card-header -->
                <div class="card-body">
                        <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                            <thead>
                                <tr>
                                    <th style="text-align: center">Nro</th>
                                    <th style="text-align: center">Grupo Académico</th>
                                    <th style="text-align: center">Fecha</th>
                                    <th style="text-align: center">Observacion</th>
                                    <th style="text-align: center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $contador = 1;
                                @endphp
                                @foreach ($asistencias as $asistencia)
                                    <tr>
                                        <td>{{ $contador++ }}</td>
                                        <td>{{ $asistencia->grupoAcademico->materia->nombre }}</td>
                                        <td>{{ $asistencia->fecha }}</td>
                                        <td>{{ $asistencia->observacion }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal-asistencia{{ $asistencia->id }}">
                                                    <i class="fas fa-list"></i> Ver asistencia
                                                </button>                                                
                                            </div>
                                            <!-- Modal -->
                                            <div class="modal fade" id="modal-asistencia{{ $asistencia->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header" style="background-color: #2084ee">
                                                            <h5 class="modal-title" id="exampleModalLabel">Asistencia Registrada</h5>
                                                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                            <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="">Fecha de la asistencia</label>
                                                                        <p>{{$asistencia->fecha}}</p>                                           
                                                                    </div>                                              
                                                                </div> 
                                                                @if (!($asistencia->observacion == null))
                                                                    <div class="col-md-9">
                                                                        <div class="form-group">
                                                                            <label for="">Observacion(opcional)</label>              
                                                                            <p>{{$asistencia->observacion}}</p>                             
                                                                        </div>  
                                                                    </div> 
                                                                @endif                                                        
                                                            </div>   
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <label for="">ESTUDIANTES</label>
                                                                    <table class="table table-bordered table-hover table-striped table-sm text-center">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align: center">Nro</th>
                                                                                <th style="text-align: center">Nombres</th>
                                                                                <th style="text-align: center">Ap. paterno</th>
                                                                                <th style="text-align: center">Ap. materno</th>
                                                                                <th style="text-align: center">C.I.</th>
                                                                                <th style="text-align: center">Asistencia</th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @php
                                                                                $contador = 1;
                                                                            @endphp
                                                                            @foreach ($asistencia->detalleAsistencias as $detalle)
                                                                                <tr>
                                                                                    <td>{{ $contador++ }}</td>
                                                                                    <td>{{ $detalle->estudiante->nombres }}</td>
                                                                                    <td>{{ $detalle->estudiante->paterno }}</td>
                                                                                    <td>{{ $detalle->estudiante->materno }}</td>
                                                                                    <td>{{ $detalle->estudiante->ci }}</td>
                                                                                    <td style="text-align: center">
                                                                                        @if ($detalle->estado == 'presente')
                                                                                            <span class="badge badge-success">Presente</span>       
                                                                                        @elseif ($detalle->estado == 'licencia')
                                                                                            <span class="badge badge-warning">Licencia</span>   
                                                                                        @elseif ($detalle->estado == 'falta')
                                                                                            <span class="badge badge-danger">Falta</span>                                                                                    
                                                                                        @endif
                                                                                        
                                                                                    </td>
                                                                                </tr>
                                                                            @endforeach
                                                                        </tbody>
                                                                    </table>
                                                                </div>                                                
                                                            </div>                                                                               
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>
                <!-- /<conf-body -->
            </div>
            <!-- /...card -->
        </div>
    </div>
@stop

@section('css')
    <style>
        /* FOndo transparente y sin bordes en el contenedor */
        #example1_wrapper .dt-buttons {
            background-color: transparent;
            box-shadow: none;
            border: none;
            display: flex;
            justify-content: center;
            /* Centrar los botones */
            gap: 10px;
            /* Espectrado entre botones */
            margin-bottom: 15px;
            /* Separar botones de la tabla */
        }

        /* Estilo personalizado para las botones */
        #example1_wrapper .btn {
            color: #fff;
            /* Color del texto en blanco */
            border-radius: 4px;
            /* Bordes redondeados */
            padding: 5px 15px;
            /* Espaciado interno */
            font-size: 14px;
            /* Tamaño de fuente */
        }

        /* Colores por tipo de botón */
        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-success {
            background-color: #28a745;
            border: none;
        }

        .btn-info {
            background-color: #17a2b8;
            border: none;
        }

        .btn-warning {
            background-color: #ffc107;
            color: #212529;
            border: none;
        }

        .btn-default {
            background-color: #6e7176;
            color: #212529;
            border: none;
        }
    </style>
@stop

@section('js')
    <script>
        $(function() {
            $("#example1").DataTable({
                "pageLength": 5,
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Asistencias",
                    "infoEmpty": "Mostrando 0 a 0 de 0 Asistencias",
                    "infoFiltered": "(Filtrado de _MAX_ total Asistencias)",
                    "lengthMenu": "Mostrar _MENU_ Asistencias",
                    "loadingRecords": "Cargando...",
                    "processing": "Procesando...",
                    "search": "Buscador:",
                    "zeroRecords": "Sin resultados encontrados",
                    "paginate": {
                        "first": "Primero",
                        "last": "Último",
                        "next": "Siguiente",
                        "previous": "Anterior"
                    }
                },
                "responsive": true,
                "lengthChange": true,
                "autoWidth": false,
                buttons: [{
                        text: '<i class="fas fa-copy"></i> COPIAR',
                        extend: 'copy',
                        className: 'btn btn-default'
                    },
                    {
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        extend: 'pdf',
                        className: 'btn btn-danger'
                    },
                    {
                        text: '<i class="fas fa-file-csv"></i> CSV',
                        extend: 'csv',
                        className: 'btn btn-info'
                    },
                    {
                        text: '<i class="fas fa-file-excel"></i> EXCEL',
                        extend: 'excel',
                        className: 'btn btn-success'
                    },
                    {
                        text: '<i class="fas fa-print"></i> IMPRIMIR',
                        extend: 'print',
                        className: 'btn btn-warning'
                    }
                ]
            }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
        });
    </script>
@stop
