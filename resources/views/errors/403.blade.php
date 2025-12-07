@extends('adminlte::page')

@section('title','403 - Acceso no autorizado')

@section('content_header')
    <center>
        <h1 class="text-danger"><b>403 - Acceso no autorizado</b></h1>
    </center>
    <hr>
@stop

@section('content')
    <br>
    <div class="text-center">
        <img src="{{ url('/img/403.png') }}" alt="" width="350px">
        <br><br><br>
        <h3>No tiene permiso para acceder a esta pagina</h3>
        <p>Por favor contactese al administrador si cree que esto es un error</p>
        <a href="{{ url()->previous() }}" class="btn btn-primary">Regresar</a>
    </div>
@stop
