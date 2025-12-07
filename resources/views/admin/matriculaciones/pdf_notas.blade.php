<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Certificado de notas</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }
        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #212529;
            border-collapse: collapse;
        }
        .table-bordered {
            border: 1px solid #000000;
        }
        .table-bordered th,
        .table-bordered td {
            border: 1px solid #000000;
        }
        .table-bordered thead th {
            border-bottom-width: 2px;
        }
    </style>
</head>
<body>
    <table border="0" style="font-size: 8pt; width: 100%;">
        <tr>
            <td style="text-align: center;">
                <img src="{{ url($configuracion->logo) }}" alt="Logo" width="100"> <br>
                <b>{{$configuracion->nombre}}</b><br>
                Direccion: {{$configuracion->direccion}} <br>
                Teléfono: {{$configuracion->telefono}} <br>
                Email: {{$configuracion->email}} <br>
            </td>
            <td style="width: 300px"></td>
            <td style="text-align: center;">
                <img src="{{$barcodePNG}}" style="width: 200px; height: 50px; display: block; margin: 0 auto; "/>
                <div style="text-align: center; font-family: monospace; margin-top: 5px;">
                    C.I. : {{ $matricula->estudiante->ci }}
                </div>
            </td>
        </tr>
    </table>
    <h3 style="text-align: center"><b><u>CERTIFICADO DE NOTAS</u></b></h3>
    <table  border="0" cellpadding="3" style="width: 100%;">
        <tr>
            <td><b>Gestión:</b> </td>
            <td>{{$matricula->gestion->nombre}}</td>
            <td style="width: 340px"></td>
            <td rowspan="4" >
                <img src="{{ url($matricula->estudiante->foto) }}" alt="Logo" width="90">
            </td>
        </tr>
        <tr>
            <td><b>Nivel:</b> </td>
            <td>{{$matricula->nivel->nombre}}</td>
        </tr>
        <tr>
            <td><b>Periodo:</b> </td>
            <td>{{$matricula->periodo->nombre}}</td>
        </tr>
        <tr>
            <td><b>Carrera:</b> </td>
            <td>{{$matricula->carrera->nombre}}</td>
        </tr>
    </table>

    <table border="0" style="width: 100%; text-align: center;">
        <tr>
            <td><b>{{$matricula->estudiante->paterno}}</b> <br>------------------------<br> Ap. Paterno</td>
            <td><b>{{$matricula->estudiante->materno}}</b> <br>-----------------------<br> Ap. Materno</td>
            <td><b>{{$matricula->estudiante->nombres}}</b> <br>------------------------<br> Nombres</td>
            <td><b>{{$matricula->estudiante->ci}}</b> <br>------------------------------<br> Carnet</td>
        </tr>
    </table>
    <br>
    <p style="text-align: center"><b>Materias Asignadas</b></p>
    <table class="table table-bordered" cellpadding="4" style="width: 100%; font-size: 8pt;" >
        <tr style="text-align: center; background-color: #f2f2f2;">
            <th>N°</th>
            <th>Materias</th>
            <th>Código</th>
            <th>Turno</th>
            <th>Paralelo</th>
            <th>Nota Final</th>
            <th>Observacion</th>
        </tr>
        @php
            $contador = 1;
        @endphp
        @foreach ($asignacionMaterias as $datos)
            <tr>
                <td style="text-align: center">{{ $contador++}}</td>
                <td>{{$datos->grupo_academico->materia->nombre}}</td>
                <td>{{$datos->grupo_academico->materia->codigo}}</td>
                <td style="text-align: center">{{$datos->grupo_academico->turno->nombre}}</td>
                <td style="text-align: center">{{$datos->grupo_academico->paralelo->nombre}}</td>
                <td style="text-align: center">{{$datos->nota_final}}</td>
                <td style="text-align: center">
                    @if ($datos->nota_final < 60)
                        <span style="color: red">REPROBADO</span>
                    @else
                        <span style="color: green">APROBADO</span>
                    @endif

                </td>

            </tr>
        @endforeach
    </table>
    {{-- <span style="font-size: 9pt">La Paz, @php echo now()->translatedFormat('j \d\e F \d\e\l Y'); @endphp, impreso por: {{Auth::user()->name}}, hora: @php echo now()->format('H:i:s'); @endphp  </span> --}}
    <table style="width: 100%;">
        <tr>
            <td style="font-size: 9pt; text-align: left;">
                La Paz, @php echo now()->translatedFormat('j \d\e F \d\e\l Y'); @endphp,

            </td>
            <td style="font-size: 9pt; text-align: right;">
                impreso por: {{ Auth::user()->name }} : @php echo now()->format('H:i:s'); @endphp
            </td>
        </tr>
    </table>
    <br><br><br><br><br>
    <table border="0" style="width: 100%; text-align:center">
        <tr>
            <td>
                _______________________ <br> Directora/or Acedemico
            </td>
            <td>
                _______________________ <br> Directora/or General
            </td>
        </tr>
    </table>
</body>
</html>
