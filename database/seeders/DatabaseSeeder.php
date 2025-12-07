<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\AsignacionMateria;
use App\Models\Asistencia;
use App\Models\AsistenciaEstudiante;
use App\Models\Carrera;
use App\Models\Configuracion;
use App\Models\Estudiante;
use App\Models\Gestion;
use App\Models\Grupos_academico;
use App\Models\Horario;
use App\Models\Materia;
use App\Models\Matriculacion;
use App\Models\Nivel;
use App\Models\Paralelo;
use App\Models\Periodo;
use App\Models\Turno;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        $this->call([RoleSeeder::class]);
        $this->call(DocenteSeeder::class);
        $this->call(EstudianteSeeder::class);

        Configuracion::create([

            'nombre' => 'INSTITUTO TECNICO SUPERIOR CEETII EL ALTO',
            'descripcion' => 'Formacion Tecnico Superior',
            'direccion' => 'Av 6 de marzo calle 4',
            'telefono' => '66567797',
            'email' => 'ceetii@gmail.com',
            'web' => 'https://www.ceti.com',
            'logo' => 'img/logo.png',
        ]);

        User::create([
            'name' => 'Julio Ticona',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
        ])->assignRole('Administrador');

        Gestion::create(['nombre' => 'I-2025']);
        Gestion::create(['nombre' => 'II-2025']);

        Carrera::create(['nombre' => 'Informartica']);
        Carrera::create(['nombre' => 'Ingenieria de Sistemas']);
        Carrera::create(['nombre' => 'Administracion de Empresas']);

        Nivel::create(['nombre' => 'Licenciatura']);
        Nivel::create(['nombre' => 'Postgrado']);
        Nivel::create(['nombre' => 'Tecnico Superior']);

        Turno::create(['nombre' => 'Mañana']);
        Turno::create(['nombre' => 'Tarde']);
        Turno::create(['nombre' => 'Noche']);

        Paralelo::create(['nombre' => 'A']);
        Paralelo::create(['nombre' => 'B']);
        Paralelo::create(['nombre' => 'C']);
        Paralelo::create(['nombre' => 'D']);
        Paralelo::create(['nombre' => 'E']);

        Periodo::create(['nombre' => 'Primer semestre']);
        Periodo::create(['nombre' => 'Segundo semestre']);
        Periodo::create(['nombre' => 'Tercer semestre']);
        Periodo::create(['nombre' => 'Cuarto semestre']);
        Periodo::create(['nombre' => 'Quinto semestre']);
        Periodo::create(['nombre' => 'Sexto semestre']);

        Materia::create(['carrera_id' => '1', 'nombre' => 'Programacion I', 'codigo' => 'INF101']);
        Materia::create(['carrera_id' => '1', 'nombre' => 'Base da datos I', 'codigo' => 'BD101']);
        Materia::create(['carrera_id' => '1', 'nombre' => 'Diseño web I', 'codigo' => 'DWB101']);

        Grupos_academico::create(['docente_id' => '1','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','materia_id' => '1',
        'turno_id' => '1','paralelo_id' => '1','estado' => 'activo','fecha_asignacion' => '2025-02-01','cupo_maximo' => '20']);
        Grupos_academico::create(['docente_id' => '2','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','materia_id' => '2',
        'turno_id' => '1','paralelo_id' => '1','estado' => 'activo','fecha_asignacion' => '2025-02-01','cupo_maximo' => '25']);
        Grupos_academico::create(['docente_id' => '3','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','materia_id' => '3',
        'turno_id' => '1','paralelo_id' => '1','estado' => 'activo','fecha_asignacion' => '2025-02-01','cupo_maximo' => '30']);

        Horario::create(['grupo_academico_id' => '1','dia' => 'Lunes','hora_inicio' => '08:00','hora_fin' => '10:00','aula' => 'A101','estado' => 'activo']);
        Horario::create(['grupo_academico_id' => '1','dia' => 'Martes','hora_inicio' => '08:00','hora_fin' => '10:00','aula' => 'A101','estado' => 'activo']);
        Horario::create(['grupo_academico_id' => '2','dia' => 'Miercoles','hora_inicio' => '10:00','hora_fin' => '12:00','aula' => 'A101','estado' => 'activo']);
        Horario::create(['grupo_academico_id' => '2','dia' => 'Jueves','hora_inicio' => '07:30','hora_fin' => '09:30','aula' => 'A101','estado' => 'activo']);

        Matriculacion::create(['estudiante_id' => '1','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','fecha_matriculacion' => '2025-04-01']);
        Matriculacion::create(['estudiante_id' => '2','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','fecha_matriculacion' => '2025-04-01']);
        Matriculacion::create(['estudiante_id' => '3','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','fecha_matriculacion' => '2025-04-01']);
        Matriculacion::create(['estudiante_id' => '4','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','fecha_matriculacion' => '2025-04-01']);
        Matriculacion::create(['estudiante_id' => '5','gestion_id' => '1','nivel_id' => '1','periodo_id' => '1','carrera_id' => '1','fecha_matriculacion' => '2025-04-01']);

        AsignacionMateria::create(['grupo_academico_id' => '1','matriculacion_id' => '1','estado' => 'activo','fecha_asignacion' => '2025-04-11']);
        AsignacionMateria::create(['grupo_academico_id' => '1','matriculacion_id' => '2','estado' => 'activo','fecha_asignacion' => '2025-04-11']);
        AsignacionMateria::create(['grupo_academico_id' => '1','matriculacion_id' => '3','estado' => 'activo','fecha_asignacion' => '2025-04-11']);
        AsignacionMateria::create(['grupo_academico_id' => '1','matriculacion_id' => '4','estado' => 'activo','fecha_asignacion' => '2025-04-11']);
        AsignacionMateria::create(['grupo_academico_id' => '1','matriculacion_id' => '5','estado' => 'activo','fecha_asignacion' => '2025-04-11']);

        Asistencia::create(['grupo_academico_id' => '1','fecha' => '2025-04-11']);
        Asistencia::create(['grupo_academico_id' => '1','fecha' => '2025-04-12']);

        AsistenciaEstudiante::create(['asistencia_id' => '1','estudiante_id' => '1','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '1','estudiante_id' => '2','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '1','estudiante_id' => '3','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '1','estudiante_id' => '4','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '1','estudiante_id' => '5','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '2','estudiante_id' => '1','estado' => 'falta']);
        AsistenciaEstudiante::create(['asistencia_id' => '2','estudiante_id' => '2','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '2','estudiante_id' => '3','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '2','estudiante_id' => '4','estado' => 'presente']);
        AsistenciaEstudiante::create(['asistencia_id' => '2','estudiante_id' => '5','estado' => 'presente']);
    }
}
