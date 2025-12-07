@extends('adminlte::page')

@section('content_header')
    <h3><b>Listado de Calificaciones del grupo academico : <br> </b></h3>
    <h4>Calificaciones registradas de:
        Gestión: {{ $grupo->gestion->nombre }} - Nivel: {{ $grupo->nivel->nombre }} - Periodo: {{ $grupo->periodo->nombre }}
        -
        Carrera: {{ $grupo->carrera->nombre }} - Materia: {{ $grupo->materia->nombre }} - Turno: {{ $grupo->turno->nombre }}
        - Paralelo: {{ $grupo->paralelo->nombre }}
    </h4>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card card-olive ">
                <div class="card-header">
                    <h3 class="card-title">Estudiantes del grupo académico</h3>
                </div>
                <!-- /<card-header -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm">
                            <thead>
                                <tr style="background-color: #136ed669; text-align: center;">
                                    <th>Nro</th>
                                    <th>Estudiante</th>
                                    <th>C.I.</th>
                                    @foreach ($calificaciones as $calificacion)
                                        <th>{{ $calificacion->tipo }} <br><small>{{ $calificacion->fecha }}</small></th>
                                    @endforeach
                                    <th>Promedio</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $nro = 1;
                                @endphp
                                @foreach ($asignaciones as $asignacion )
                                    @php
                                        $est = $asignacion->matriculacion->estudiante;
                                        $notas = [];
                                    @endphp
                                    <tr>
                                        <td>{{ $nro++ }}</td>
                                        <td>{{ $est->nombres }} {{ $est->paterno }} {{ $est->materno }}</td>
                                        <td>{{ $est->ci }}</td>
                                        @foreach ($calificaciones as $calificacion)
                                            @php
                                                $detalle = $calificacion->detalleCalificaciones->firstWhere('estudiante_id', $est->id);
                                                $nota = $detalle ? $detalle->nota : "-";
                                                $notas[] = is_numeric($nota) ? floatval($nota) : null;
                                            @endphp
                                            <td style="text-align: center;">{{ $nota }}</td>
                                        @endforeach
                                        @php
                                            $promedio = collect($notas)->filter()->avg();
                                        @endphp
                                        <td style="text-align: center; background-color: #13bfd669;"><b>{{ $promedio ? number_format($promedio, 2) : '-' }}</b></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /<conf-body -->
            </div>
            <!-- /...card -->
        </div>
        <div class="col-md-6">
            <div class="card card-olive ">
                <div class="card-header">
                    <h3 class="card-title">Calificaciones registradas</h3>
                    <div class="card-tools">
                        <!-- Button trigger modal -->
                        <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
                            Crear calificación
                            <i class="fas fa-plus"></i>
                        </button>

                        <!-- Modal -->
                        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                            style="color: black" aria-hidden="true">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header" style="background-color: #2084ee;">
                                        <h5 class="modal-title" id="exampleModalLabel">Estudiantes del grupo académico
                                        </h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true">&times;</span>
                                        </button>
                                    </div>
                                    <div class="modal-body">
                                        <form action="{{ url('/admin/calificaciones/create') }}" method="POST">
                                            @csrf
                                            <input type="text" name="grupo_academico_id" value="{{ $id }}"
                                                hidden>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Tipo de calificacion</label>
                                                        <input type="text" name="tipo" class="form-control"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="">Fecha de calificacion</label>
                                                        <input type="date" name="fecha" class="form-control"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="form-group">
                                                        <label for="">Descripcion(opcional)</label>
                                                        <input type="text" name="descripcion" class="form-control">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-12">
                                                    <label for="">ESTUDIANTES</label>
                                                    <table
                                                        class="table table-bordered table-hover table-striped table-sm text-center">
                                                        <thead>
                                                            <tr>
                                                                <th style="text-align: center">Nro</th>
                                                                <th style="text-align: center">Nombres</th>
                                                                <th style="text-align: center">Ap. paterno</th>
                                                                <th style="text-align: center">Ap. materno</th>
                                                                <th style="text-align: center">C.I.</th>
                                                                <th style="text-align: center">Nota</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach ($asignaciones as $asignacion)
                                                                <tr>
                                                                    <td>{{ $loop->iteration }}</td>
                                                                    <td>{{ $asignacion->matriculacion->estudiante->nombres }}
                                                                    </td>
                                                                    <td>{{ $asignacion->matriculacion->estudiante->paterno }}
                                                                    </td>
                                                                    <td>{{ $asignacion->matriculacion->estudiante->materno }}
                                                                    </td>
                                                                    <td>{{ $asignacion->matriculacion->estudiante->ci }}
                                                                    </td>
                                                                    <td>
                                                                        <center>
                                                                            <input type="number" max="100" min="0"
                                                                                style="width: 100px; text-align: center"
                                                                                name="nota[]" class="form-control"
                                                                                required>
                                                                        </center>
                                                                        <input type="text" name="estudiante_id[]"
                                                                            value="{{ $asignacion->matriculacion->estudiante->id }}"
                                                                            hidden>
                                                                    </td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                            <hr>
                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Cancelar </button>
                                            <button type="submit" class="btn btn-primary">Registrar</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /<card-tools -->
                </div>
                <!-- /<card-header -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example1" class="table table-bordered table-hover table-striped table-sm">
                            <thead>
                                <tr>
                                    <th style="text-align: center">Nro</th>
                                    <th style="text-align: center">Grupo Académico</th>
                                    <th style="text-align: center">Tipo de calificacion</th>
                                    <th style="text-align: center">Descripcion</th>
                                    <th style="text-align: center">Fecha</th>
                                    <th style="text-align: center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $contador = 1;
                                @endphp
                                @foreach ($calificaciones as $calificacion)
                                    <tr>
                                        <td>{{ $contador++ }}</td>
                                        <td>{{ $calificacion->grupoAcademico->materia->nombre }}</td>
                                        <td>{{ $calificacion->tipo }}</td>
                                        <td>{{ $calificacion->descripcion }}</td>
                                        <td>{{ $calificacion->fecha }}</td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <button type="button" class="btn btn-primary" data-toggle="modal"
                                                    data-target="#modal-calificacion{{ $calificacion->id }}">
                                                    <i class="fas fa-list"></i> Ver calificación
                                                </button>
                                                <form action="{{ url('/admin/calificaciones', $calificacion->id) }}"
                                                    method="post" onclick="preguntar1{{ $calificacion->id }}(event)"
                                                    id="miFormulario1{{ $calificacion->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger"><i
                                                            class="fas fa-trash"></i> Eliminar calificacion</button>
                                                </form>
                                                <script>
                                                    function preguntar1{{ $calificacion->id }}(event) {
                                                        event.preventDefault();
                                                        Swal.fire({
                                                            title: '¿Desea eliminar este registro?',
                                                            text: '',
                                                            icon: 'question',
                                                            showDenyButton: true,
                                                            confirmButtonText: 'Eliminar',
                                                            confirmButtonColor: '#a5161d',
                                                            denyButtonColor: '#270a0a',
                                                            denyButtonText: 'Cancelar',
                                                        }).then((result) => {
                                                            if (result.isConfirmed) {
                                                                var form = $('#miFormulario1{{ $calificacion->id }}');
                                                                form.submit();
                                                            }
                                                        });
                                                    }
                                                </script>
                                            </div>
                                            <!-- Modal -->
                                            <div class="modal fade" id="modal-calificacion{{ $calificacion->id }}"
                                                tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header" style="background-color: #2084ee">
                                                            <h5 class="modal-title" id="exampleModalLabel">Calificaciones
                                                                Registrada</h5>
                                                            <button type="button" class="close" data-dismiss="modal"
                                                                aria-label="Close">
                                                                <span aria-hidden="true">&times;</span>
                                                            </button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="row">
                                                                <div class="col-md-3">
                                                                    <div class="form-group">
                                                                        <label for="">Fecha de calificacion</label>
                                                                        <p>{{ $calificacion->fecha }}</p>
                                                                    </div>
                                                                </div>
                                                                @if (!($calificacion->descripcion == null))
                                                                    <div class="col-md-9">
                                                                        <div class="form-group">
                                                                            <label for="">Descripción</label>
                                                                            <p>{{ $calificacion->descripcion }}</p>
                                                                        </div>
                                                                    </div>
                                                                @endif
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-12">
                                                                    <label for="">ESTUDIANTES</label>
                                                                    <table
                                                                        class="table table-bordered table-hover table-striped table-sm text-center">
                                                                        <thead>
                                                                            <tr>
                                                                                <th style="text-align: center">Nro</th>
                                                                                <th style="text-align: center">Nombres</th>
                                                                                <th style="text-align: center">Ap. paterno</th>
                                                                                <th style="text-align: center">Ap. materno</th>
                                                                                <th style="text-align: center">C.I.</th>
                                                                                <th style="text-align: center">Calificación
                                                                                </th>
                                                                            </tr>
                                                                        </thead>
                                                                        <tbody>
                                                                            @php
                                                                                $contador = 1;
                                                                            @endphp
                                                                            @foreach ($calificacion->detalleCalificaciones as $detalle)
                                                                                <tr>
                                                                                    <td>{{ $contador++ }}</td>
                                                                                    <td>{{ $detalle->estudiante->nombres }}
                                                                                    </td>
                                                                                    <td>{{ $detalle->estudiante->paterno }}
                                                                                    </td>
                                                                                    <td>{{ $detalle->estudiante->materno }}
                                                                                    </td>
                                                                                    <td>{{ $detalle->estudiante->ci }}</td>
                                                                                    <td style="text-align: center">
                                                                                        {{ $detalle->nota }}</td>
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
