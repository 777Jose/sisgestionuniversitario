<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = Role::create(['name' => 'Administrador']);
        $administrativo = Role::create(['name' => 'Administrativo']);
        $docente = Role::create(['name' => 'Docente']);
        $estudiante = Role::create(['name' => 'Estudiante']);

        //----------CONFIGURACION-------------
        Permission::create(['name' => 'admin.configuracion.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.configuracion.store'])->syncRoles($admin);

        //----------GESTIONES-------------
        Permission::create(['name' => 'admin.gestiones.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.gestiones.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.gestiones.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.gestiones.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.gestiones.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.gestiones.destroy'])->syncRoles($admin);

        //----------CARRERAS-------------
        Permission::create(['name' => 'admin.carreras.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.carreras.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.carreras.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.carreras.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.carreras.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.carreras.destroy'])->syncRoles($admin);

        //-----------NIVELES-----------------
        Permission::create(['name' => 'admin.niveles.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.niveles.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.niveles.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.niveles.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.niveles.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.niveles.destroy'])->syncRoles($admin);

        //-----------TURNOS-----------------
        Permission::create(['name' => 'admin.turnos.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.turnos.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.turnos.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.turnos.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.turnos.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.turnos.destroy'])->syncRoles($admin);

        //-----------PARALELOS-----------------
        Permission::create(['name' => 'admin.paralelos.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.paralelos.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.paralelos.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.paralelos.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.paralelos.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.paralelos.destroy'])->syncRoles($admin);

        //-----------PERIODOS-----------------
        Permission::create(['name' => 'admin.periodos.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.periodos.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.periodos.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.periodos.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.periodos.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.periodos.destroy'])->syncRoles($admin);

        //-----------MATERIAS-----------------
        Permission::create(['name' => 'admin.materias.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.materias.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.materias.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.materias.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.materias.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.materias.destroy'])->syncRoles($admin);

        //-----------ROLES-----------------
        Permission::create(['name' => 'admin.roles.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.roles.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.roles.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.roles.permisos'])->syncRoles($admin);
        Permission::create(['name' => 'admin.roles.update_permisos'])->syncRoles($admin);
        Permission::create(['name' => 'admin.roles.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.roles.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.roles.destroy'])->syncRoles($admin);

        //-----------ADMINISTRATIVOS-----------------
        Permission::create(['name' => 'admin.administrativos.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.administrativos.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.administrativos.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.administrativos.show'])->syncRoles($admin);
        Permission::create(['name' => 'admin.administrativos.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.administrativos.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.administrativos.destroy'])->syncRoles($admin);

        //-----------DOCENTES-----------------
        Permission::create(['name' => 'admin.docentes.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.docentes.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.docentes.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.docentes.show'])->syncRoles($admin);
        Permission::create(['name' => 'admin.docentes.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.docentes.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.docentes.destroy'])->syncRoles($admin);

        //-----------FORMACION DOCENTE-----------------
        Permission::create(['name' => 'admin.docentesformaciones.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.docentesformaciones.destroy'])->syncRoles($admin);

        //-----------GRUPOS ACADEMICOS-----------------
        Permission::create(['name' => 'admin.grupos_academicos.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.grupos_academicos.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.grupos_academicos.buscar_docente'])->syncRoles($admin);
        Permission::create(['name' => 'admin.grupos_academicos.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.grupos_academicos.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.grupos_academicos.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.grupos_academicos.destroy'])->syncRoles($admin);
        Permission::create(['name' => 'admin.grupos_academicos.materias_por_carrera'])->syncRoles($admin);

        //-----------HORARIOS-----------------
        Permission::create(['name' => 'admin.horarios.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.horarios.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.horarios.buscar_grupo_academico'])->syncRoles($admin);
        Permission::create(['name' => 'admin.horarios.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.horarios.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.horarios.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.horarios.destroy'])->syncRoles($admin);

        //-----------ESTUDIANTES-----------------
        Permission::create(['name' => 'admin.estudiantes.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.estudiantes.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.estudiantes.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.estudiantes.show'])->syncRoles($admin);
        Permission::create(['name' => 'admin.estudiantes.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.estudiantes.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.estudiantes.destroy'])->syncRoles($admin);

        //-----------MATRICULACIONES-----------------
        Permission::create(['name' => 'admin.matriculaciones.index'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.create'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.show'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.pdf_matricula'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.pdf_notas'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.edit'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.update'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.destroy'])->syncRoles($admin);
        Permission::create(['name' => 'admin.matriculaciones.buscar_estudiante'])->syncRoles($admin);

        //-----------ASIGNACION DE MATERIAS-----------------
        Permission::create(['name' => 'admin.asignar_materia.store'])->syncRoles($admin);
        Permission::create(['name' => 'admin.asignar_materia.destroy'])->syncRoles($admin);

        //-----------ASISTENCIAS-----------------
        Permission::create(['name' => 'admin.asistencias.index'])->syncRoles($admin, $docente, $estudiante);
        Permission::create(['name' => 'admin.asistencias.create'])->syncRoles($docente);
        Permission::create(['name' => 'admin.asistencias.store'])->syncRoles($docente);
        Permission::create(['name' => 'admin.asistencias.destroy'])->syncRoles($docente);
        Permission::create(['name' => 'admin.asistencias.show_admin'])->syncRoles($admin);
        Permission::create(['name' => 'admin.asistencias.show_estudiante'])->syncRoles($estudiante);

        //---------CALIFICACIOENES------------------
        Permission::create(['name' => 'admin.calificaciones.index'])->syncRoles($admin, $docente, $estudiante);
        Permission::create(['name' => 'admin.calificaciones.create'])->syncRoles($docente);
        Permission::create(['name' => 'admin.calificaciones.store'])->syncRoles($docente);
        Permission::create(['name' => 'admin.calificaciones.destroy'])->syncRoles($docente);
        Permission::create(['name' => 'admin.calificaciones.show_admin'])->syncRoles($admin);
        Permission::create(['name' => 'admin.calificaciones.show_estudiante'])->syncRoles($estudiante);

        //-----------NOTAS--------------------------
        Permission::create(['name' => 'admin.notas.index'])->syncRoles($admin, $docente, $estudiante);
        Permission::create(['name' => 'admin.notas.create'])->syncRoles($docente);
        Permission::create(['name' => 'admin.notas.update'])->syncRoles($docente);
        Permission::create(['name' => 'admin.notas.destroy'])->syncRoles($docente);
        Permission::create(['name' => 'admin.notas.show_estudiante'])->syncRoles($estudiante);

    }
}
