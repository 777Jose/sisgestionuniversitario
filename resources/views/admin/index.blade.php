@extends('adminlte::page')

@section('content_header')
    <h1><b>BIENVENIDO!!!! {{ Auth::user()->roles->pluck('name')->implode(', ') }}: {{ Auth::user()->name }}</b></h1>
    <hr>
@stop

@section('content')
    <div class="row">
        @if (Auth::user()->roles->pluck('name')->implode(', ') == 'Estudiante')
        <div class="card col-md-6 col-sm-6 col-12">
            <div class="card-header">
                <b>Datos de usuario</b>
            </div>
            <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm">
                            <thead>
                                <tr>
                                    <td style="background-color: orange; width: 200px;"><b>Nombres:</b></td>
                                    <td><b>{{ Auth::user()->estudiante->nombres }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: orange"><b>Apellido paterno:</b></td>
                                    <td><b>{{ Auth::user()->estudiante->paterno }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: orange"><b>Apellido materno:</b></td>
                                    <td><b>{{ Auth::user()->estudiante->materno }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: orange"><b>Carnet de identidad:</b></td>
                                    <td><b>{{ Auth::user()->estudiante->ci }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: orange"><b>Fecha de nacimiento:</b></td>
                                    <td><b>{{ Auth::user()->estudiante->fecha_nacimiento }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: orange"><b>Tel/Cel:</b></td>
                                    <td><b>{{ Auth::user()->estudiante->telefono }}</b></td>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        @endif
        @if (Auth::user()->roles->pluck('name')->implode(', ') == 'Docente')
        <div class="card col-md-6 col-sm-6 col-12">
            <div class="card-header">
                <b>Datos de usuario</b>
            </div>
            <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover table-sm">
                            <thead>
                                <tr>
                                    <td style="background-color: lightblue; width: 200px;"><b>Nombres:</b></td>
                                    <td><b>{{ Auth::user()->docente->nombres }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: lightblue"><b>Apellido paterno:</b></td>
                                    <td><b>{{ Auth::user()->docente->paterno }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: lightblue"><b>Apellido materno:</b></td>
                                    <td><b>{{ Auth::user()->docente->materno }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: lightblue"><b>Carnet de identidad:</b></td>
                                    <td><b>{{ Auth::user()->docente->ci }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: lightblue"><b>Fecha de nacimiento:</b></td>
                                    <td><b>{{ Auth::user()->docente->fecha_nacimiento }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: lightblue"><b>Tel/Cel:</b></td>
                                    <td><b>{{ Auth::user()->docente->telefono }}</b></td>
                                </tr>
                                <tr>
                                    <td style="background-color: lightblue"><b>Profesion:</b></td>
                                    <td><b>{{ Auth::user()->docente->profesion }}</b></td>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        @endif




        @can('admin.gestiones.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/calendario2.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Gestiones registradas</b></span>
                        <span class="info-box-number">{{ $total_gestiones }} gestiones</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.carreras.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/certificado.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Carreras registradas</b></span>
                        <span class="info-box-number">{{ $total_carreras }} carreras</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.niveles.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/nivel.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Niveles registrados</b></span>
                        <span class="info-box-number">{{ $total_niveles }} niveles</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.turnos.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/cronografo.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Turnos registrados</b></span>
                        <span class="info-box-number">{{ $total_turnos }} turnos</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.paralelos.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/estante.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Paralelos registrados</b></span>
                        <span class="info-box-number">{{ $total_paralelos }} paralelos</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.periodos.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/calendario3.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Periodos registrados</b></span>
                        <span class="info-box-number">{{ $total_periodos }} periodos</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.materias.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/libro-cerrado.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Materias registradas</b></span>
                        <span class="info-box-number">{{ $total_materias }} materias</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.roles.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/lider.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Roles registrados</b></span>
                        <span class="info-box-number">{{ $total_roles }} roles</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.administrativos.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/personal.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Administrativos registrados</b></span>
                        <span class="info-box-number">{{ $total_administrativos }} administrativos</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.docentes.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/maestro.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Docentes registrados</b></span>
                        <span class="info-box-number">{{ $total_docentes }} docentes</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
        @can('admin.estudiantes.index')
            <div class="col-md-3 col-sm-6 col-12">
                <div class="info-box zoomP">
                    <img src="{{ url('/img/estudiantes.gif') }}" width="70px" alt="">
                    <div class="info-box-content">
                        <span class="info-box-text" style="color: blue"><b>Estudiantes registrados</b></span>
                        <span class="info-box-number">{{ $total_estudiantes }} estudiantes</span>
                    </div>
                    <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
            </div>
        @endcan
    </div>
@stop

@section('css')
    <style>
        /* Para el header (como ya tienes) */
        .main-header.navbar {
            background-image: url('{{ asset('img/banner9.jpg') }}') !important;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* Para el sidebar - misma imagen pero ajustada para orientación vertical */
        .main-sidebar {
            background-image: url('{{ asset('img/banner3.jpg') }}') !important;
            background-size: auto 100%; /* Ajusta la altura al 100% y mantiene proporción */
            background-position: left center; /* Enfoca en la parte izquierda de la imagen */
            background-repeat: no-repeat;
            background-attachment: fixed;
        }

        /* Opcional: mejora la legibilidad del texto en el sidebar */
        .sidebar-dark-primary .nav-sidebar > .nav-item > .nav-link,
        .sidebar-dark-primary .nav-sidebar .nav-header {
            color: rgba(255, 255, 255, 0.9);
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.7);
        }
    </style>
@stop

@section('js')
    <script>
        console.log("Hi, I'm using the Laravel-AdminLTE package!");
    </script>
@stop
