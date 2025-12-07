@extends('adminlte::page')

@section('content_header')
    <h1><b>Horarios/Editar horario</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        <div class="col-md-8">
            <div class="row">
                <div class="col-md-12">


                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Datos del grupo academico </h3>
                            <div class="card-tools">
                                <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#exampleModal">
                                    Buscar grupo academico
                                </button>
                            </div>
                            <!-- /.cont-tools -->
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <h3>Datos del docente</h3>
                                        <hr>
                                        <div id="datos_docente" style="display: block">
                                            <div class="row">
                                                <div class="col-md-8">
                                                    <!-- Nombres -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Nombres</label>
                                                                <p id="nombres" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->nombres }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Ap
                                                                    Paterno</label>
                                                                <p id="paterno" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->paterno }}</p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Ap
                                                                    Materno</label>
                                                                <p id="materno" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->materno }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Datos personales -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">CI</label>
                                                                <p id="ci" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->ci }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Fecha de
                                                                    nacimiento</label>
                                                                <p id="fecha_nacimiento" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->fecha_nacimiento }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Teléfono</label>
                                                                <p id="telefono" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->telefono }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Profesión y email -->
                                                    <div class="row mb-3">
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Profesión</label>
                                                                <p id="profesion" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->profesion }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-8">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Email</label>
                                                                <p id="email" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->usuario->email }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- Dirección -->
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <div class="form-group">
                                                                <label class="font-weight-bold text-muted">Dirección</label>
                                                                <p id="direccion" class="h6 text-dark border-bottom pb-1">{{ $horario->grupoAcademico->docente->direccion }}
                                                                </p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- Foto del docente -->
                                                <div class="col-md-4 text-center">
                                                    <div class="card-body p-2">
                                                        <img src="{{ url($horario->grupoAcademico->docente->foto) }}" id="foto_docente" style="width: 200px;" alt="imagen del docente">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">


                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Datos del grupo academico
                            </h3>
                            <!-- /.cont-tools -->
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Gestion Academica</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-book"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->gestion->nombre }}" name="" id="gestion_id" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Nivele Academico</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->nivel->nombre }}"  name="" id="nivel_id" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Periodo Acedemico</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->periodo->nombre }}"  name="" id="periodo_id" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="">Carrera</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i
                                                        class="fas fa-graduation-cap"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->carrera->nombre }}"  name="" id="carrera_id" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Materias</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-book"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->materia->nombre }}"  name="" id="materia_id" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Turnos</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->turno->nombre }}"  name="" id="turno_id" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Paralelos</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text"><i class="fas fa-clone"></i></span>
                                            </div>
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->paralelo->nombre }}"  name="" id="paralelo_id" readonly>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="">Nro Cupos</label><b> (*)</b>
                                        <div class="input-group mb-3">
                                            <input type="text" class="form-control" value="{{ $horario->grupoAcademico->cupo_maximo }}"  name="cupos_maximos" id="cupos_maximos" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-success">
                        <div class="card-header">
                            <h3 class="card-title">Datos del horario </h3>
                        </div>
                        <div class="card-body">
                            <form action="{{url('/admin/horarios/'.$horario->id)}}" method="post">
                                @csrf
                                @method("PUT")
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <input type="text" name="grupo_academico_id" value="{{ $horario->grupoAcademico->id }}"  id="grupo_academico" hidden>
                                            <label for="">Dia</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i
                                                            class="fas fa-calendar-day"></i></span>
                                                </div>
                                                <select name="dia" id="" class="form-control" required>
                                                    <option value="" >Seleccione un dia</option>
                                                    <option value="Lunes" {{ "Lunes" == $horario->dia ? 'selected' : '' }}>Lunes</option>
                                                    <option value="Martes" {{ "Martes" == $horario->dia ? 'selected' : '' }}>Martes</option>
                                                    <option value="Miercoles" {{ "Miercoles" == $horario->dia ? 'selected' : '' }}>Miercoles</option>
                                                    <option value="Jueves" {{ "Jueves" == $horario->dia ? 'selected' : '' }}>Jueves</option>
                                                    <option value="Viernes" {{ "Viernes" == $horario->dia ? 'selected' : '' }}>Viernes</option>
                                                    <option value="Sabado" {{ "Sabado" == $horario->dia ? 'selected' : '' }}>Sabado</option>
                                                </select>
                                            </div>
                                            @error('dia')
                                            <small style="color: red">{{ $mensaje }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Aula</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-door-open"></i></span>
                                                </div>
                                                <input type="text" name="aula" class="form-control" value="{{ $horario->aula }}" placeholder="Ej A-101" required>
                                            </div>
                                            @error('aula')
                                            <small style="color: red">{{ $mensaje }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Hora de inicio</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                </div>
                                                <input type="time" name="hora_inicio" value="{{ $horario->hora_inicio }}" class="form-control" required>
                                            </div>
                                            @error('hora_inicio')
                                            <small style="color: red">{{ $mensaje }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="">Hora de finalizacion</label><b> (*)</b>
                                            <div class="input-group mb-3">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text"><i class="fas fa-clock"></i></span>
                                                </div>
                                                <input type="time" name="hora_fin" class="form-control" value="{{ $horario->hora_fin }}"  required>
                                            </div>
                                            @error('hora_fin')
                                            <small style="color: red">{{ $mensaje }}</small>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <a href="{{url('/admin/horarios')}}" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-success">Actualizar</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Grupos acdemicos</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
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
                            <th style="text-align: center">Acción</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $contador = 1;
                        @endphp
                        @foreach ($grupoAcademicos as $grupos)
                            <tr>
                                <td style="text-align: center">{{ $contador++ }}</td>
                                <td>{{ $grupos->docente->nombres . ' ' . $grupos->docente->paterno . ' ' . $grupos->docente->materno }}
                                </td>
                                <td>{{ $grupos->gestion->nombre }}</td>
                                <td>{{ $grupos->nivel->nombre }}</td>
                                <td>{{ $grupos->periodo->nombre }}</td>
                                <td>{{ $grupos->carrera->nombre }}</td>
                                <td>{{ $grupos->materia->nombre }}</td>
                                <td>{{ $grupos->turno->nombre }}</td>
                                <td>{{ $grupos->paralelo->nombre }}</td>
                                <td>{{ $grupos->cupo_maximo }}</td>
                                <td style="text-align: center">
                                    <div class="btn-group" role="group" aria-label="Basic example">
                                        <button class="btn btn-info btn_seleccionar" data-id="{{ $grupos->id }}"
                                                data-dismiss="modal">Seleccionar</button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success">Save changes</button>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .select2-container--default .select2-selection--single {
            height: 40px;
        }
    </style>
@stop

@section('js')
    <script>
        $('.btn_seleccionar').click(function() {
            var id = $(this).data('id');
            if (id) {
                $.ajax({
                    url: "{{ url('/admin/horarios/buscar_grupo_academico/') }}" + "/" + id,
                    type: 'GET',
                    success: function(grupoAcademico) {
                        $('#nombres').html(grupoAcademico.docente.nombres);
                        $('#paterno').html(grupoAcademico.docente.paterno);
                        $('#materno').html(grupoAcademico.docente.materno);
                        $('#ci').html(grupoAcademico.docente.ci);
                        $('#fecha_nacimiento').html(grupoAcademico.docente.fecha_nacimiento);
                        $('#telefono').html(grupoAcademico.docente.telefono);
                        $('#profesion').html(grupoAcademico.docente.profesion);
                        $('#direccion').html(grupoAcademico.docente.direccion);
                        $('#email').html(grupoAcademico.docente.usuario.email);
                        $('#grupo_academico').val(grupoAcademico.id);
                        $('#foto_docente').attr('src', grupoAcademico.foto_url).show();

                        $('#gestion_id').val(grupoAcademico.gestion.nombre);
                        $('#nivel_id').val(grupoAcademico.nivel.nombre);
                        $('#carrera_id').val(grupoAcademico.carrera.nombre);
                        $('#periodo_id').val(grupoAcademico.periodo.nombre);
                        $('#materia_id').val(grupoAcademico.materia.nombre);
                        $('#turno_id').val(grupoAcademico.turno.nombre);
                        $('#paralelo_id').val(grupoAcademico.paralelo.nombre);
                        $('#cupos_maximos').val(grupoAcademico.cupo_maximo);

                    },
                    error: function() {
                        alert("No se pudo obtener la informacion del docente");
                    }
                });
            }
        })
    </script>
    <script>
        $(function() {
            $("#example1").DataTable({
                "pageLength": 5,
                "language": {
                    "emptyTable": "No hay información",
                    "info": "Mostrando _START_ a _END_ de _TOTAL_ Grupos Academicos",
                    "infoEmpty": "Mostrando 0 a 0 de 0 Grupos Academicos",
                    "infoFiltered": "(Filtrado de _MAX_ total Grupos Academicos)",
                    "lengthMenu": "Mostrar _MENU_ Grupos Academicos",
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
            }).buttons().container().appendTo('#example1_wrapper .row:eq(0)');
        });
    </script>
    <script>
        $('.select2').select2({});
        $('#buscar_docente').on('change', function() {
            var id = $(this).val();
            if (id) {
                $.ajax({
                    url: "{{ url('/admin/grupos_academicos/buscar_docente/') }}" + "/" + id,
                    type: 'GET',
                    success: function(docente) {
                        $('#nombres').html(docente.nombres);
                        $('#paterno').html(docente.paterno);
                        $('#materno').html(docente.materno);
                        $('#ci').html(docente.ci);
                        $('#fecha_nacimiento').html(docente.fecha_nacimiento);
                        $('#telefono').html(docente.telefono);
                        $('#profesion').html(docente.profesion);
                        $('#direccion').html(docente.direccion);
                        $('#email').html(docente.usuario.email);
                        $('#foto_docente').attr('src', docente.foto_url).show();
                        $('#datos_docente').css('display', 'block');
                        $('#historial_academico').css('display', 'block');
                        $('#docente_id').val(docente.id);

                        if (docente.formacion && docente.formacion.length > 0) {
                            var tabla = '<table class="table table-bordered">';
                            tabla +=
                                '<thead><tr><th>Titulo</th><th>Institucion</th><th>Nivel</th><th>Año de graduacion</th></tr></thead>';
                            tabla += '<tbody>';
                            docente.formacion.forEach(function(item) {
                                tabla += '<tr>';
                                tabla += '<td>' + item.titulo + '</td>';
                                tabla += '<td>' + item.institucion + '</td>';
                                tabla += '<td>' + item.nivel + '</td>';
                                tabla += '<td>' + item.ano_graduacion + '</td>';
                                tabla += '</tr>';
                            });
                            tabla += '</table>';
                            $('#tabla_historial').html(tabla).show();
                        } else {
                            $('#tabla_historial').html(
                                '<p>No hay foramcion Academica registrado del docente</p>');
                        }

                    },
                    error: function() {
                        alert("No se pudo obtener la informacion del docente");
                    }
                });
            }
        });
    </script>
@stop
