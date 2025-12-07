@extends('adminlte::page')

@section('content_header')
    <h1>Listado de Horarios creados</h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Horarios registrados</h3>

                    <div class="card-tools">
                        <a href="{{url('/admin/horarios/create')}}" class="btn btn-primary"> Crear nuevo</a>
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
                                    <th style="text-align: center">Docente</th>
                                    <th style="text-align: center">Gestion</th>
                                    <th style="text-align: center">Nivel</th>
                                    <th style="text-align: center">Periodo</th>
                                    <th style="text-align: center">Carrera</th>
                                    <th style="text-align: center">Materia</th>
                                    <th style="text-align: center">Turno</th>
                                    <th style="text-align: center">Paralelo</th>
                                    <th style="text-align: center">Cupos</th>
                                    <th style="text-align: center">Dias</th>
                                    <th style="text-align: center">Hora Inicio</th>
                                    <th style="text-align: center">Hora Fin</th>
                                    <th style="text-align: center">Aula</th>
                                    <th style="text-align: center">Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $contador = 1;
                                @endphp
                                @foreach($horarios as $horario)
                                    <tr>
                                        <td style="text-align: center">{{$contador++}}</td>
                                        <td >{{ $horario->grupoAcademico->docente->nombres.' '.$horario->grupoAcademico->docente->paterno.' '.$horario->grupoAcademico->docente->materno }}</td>
                                        <td>{{ $horario->grupoAcademico->gestion->nombre }}</td>
                                        <td>{{ $horario->grupoAcademico->nivel->nombre }}</td>
                                        <td>{{ $horario->grupoAcademico->periodo->nombre }}</td>
                                        <td>{{ $horario->grupoAcademico->carrera->nombre }}</td>
                                        <td>{{ $horario->grupoAcademico->materia->nombre }}</td>
                                        <td>{{ $horario->grupoAcademico->turno->nombre }}</td>
                                        <td>{{ $horario->grupoAcademico->paralelo->nombre }}</td>
                                        <td>{{ $horario->grupoAcademico->cupo_maximo }}</td>
                                        <td>{{ $horario->dia }}</td>
                                        <td>{{ $horario->hora_inicio }}</td>
                                        <td>{{ $horario->hora_fin }}</td>
                                        <td>{{ $horario->aula }}</td>
                                        <td style="text-align: center">
                                            <div class="btn-group" role="group" aria-label="Basic example">
                                                <a href="{{url('/admin/horarios/'.$horario->id.'/edit')}}" class="btn btn-success btn-sm"><i class="fas fa-pencil-alt"></i></a>
                                                <form action="{{url('/admin/horarios',$horario->id)}}" method="post"
                                                    onclick="preguntar{{$horario->id}}(event)" id="miFormulario{{$horario->id}}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                                </form>
                                                <script>
                                                    function preguntar{{$horario->id}}(event) {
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
                                                                var form = $('#miFormulario{{$horario->id}}');
                                                                form.submit();
                                                            }
                                                        });
                                                    }
                                                </script>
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
            justify-content: center; /* Centrar los botones */
            gap: 10px; /* Espectrado entre botones */
            margin-bottom: 15px; /* Separar botones de la tabla */
        }

        /* Estilo personalizado para las botones */
        #example1_wrapper .btn {
            color: #fff; /* Color del texto en blanco */
            border-radius: 4px; /* Bordes redondeados */
            padding: 5px 15px; /* Espaciado interno */
            font-size: 14px; /* Tamaño de fuente */
        }

        /* Colores por tipo de botón */
        .btn-danger { background-color: #dc3545; border: none; }
        .btn-success { background-color: #28a745; border: none; }
        .btn-info { background-color: #17a2b8; border: none; }
        .btn-warning { background-color: #ffc107; color: #212529; border: none; }
        .btn-default { background-color: #6e7176; color: #212529; border: none; }
    </style>
@stop

@section('js')
    <script>
        $(function () {
            $("#example1").DataTable({
                "pageLength": 5,
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Horarios",
                    "infoEmpty": "Mostrando 0 a 0 de 0 Horarios",
                    "infoFiltered": "(Filtrado de _MAX_ total Horarios)",
                    "lengthMenu": "Mostrar _MENU_ Horarios",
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
                buttons: [
                    { text: '<i class="fas fa-copy"></i> COPIAR', extend: 'copy', className: 'btn btn-default' },
                    { text: '<i class="fas fa-file-pdf"></i> PDF', extend: 'pdf', className: 'btn btn-danger' },
                    { text: '<i class="fas fa-file-csv"></i> CSV', extend: 'csv', className: 'btn btn-info' },
                    { text: '<i class="fas fa-file-excel"></i> EXCEL', extend: 'excel', className: 'btn btn-success' },
                    { text: '<i class="fas fa-print"></i> IMPRIMIR', extend: 'print', className: 'btn btn-warning' }
                ]
            }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
        });
    </script>
@stop
