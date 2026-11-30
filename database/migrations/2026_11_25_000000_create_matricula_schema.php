<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('Ci')->primary();
            $table->string('Matricula_Numero', 20);
            $table->string('Nombre', 50);
            $table->string('Apellido', 50);
            $table->date('Fecha_Nacimiento');
            $table->string('Genero', 15);
            $table->string('Direccion', 150);
            $table->string('Correo_Electronico', 100);
            $table->integer('CIUDADES_id_Ciudades')->index('fk_ALUMNOS_CIUDADES_idx');
            $table->integer('BECAS_id_Becas')->index('fk_ALUMNOS_BECAS1_idx');
            $table->integer('NACIONALIDADES_id_Nacionalidades')->index('fk_ALUMNOS_NACIONALIDADES1_idx');
        });

        Schema::create('aranceles', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Aranceles', true);
            $table->string('Concepto', 100);
            $table->decimal('Monto_estandar', 10, 3);
            $table->string('Descripcion', 50);
            $table->integer('IVAS_id_Ivas')->index('fk_ARANCELES_IVAS1_idx');
        });

        Schema::create('asignaturas', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Asignaturas', true);
            $table->string('Codigo_Materia', 20);
            $table->string('Nombre_Asignatura', 100);
            $table->integer('Horas_Catedra');
            $table->integer('Creditos');
            $table->string('Programa_Estudio');
            $table->integer('CURSOS_id_Cursos')->index('fk_ASIGNATURAS_CURSOS1_idx');
        });

        Schema::create('asistencias', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Asistencias', true);
            $table->date('Fecha');
            $table->string('Estado_Asistencia', 20);
            $table->integer('DETALLES_MATRICULAS_MATRICULAS_id_Matriculas');
            $table->integer('DETALLES_MATRICULAS_ASIGNATURAS_id_Asignaturas');

            $table->index(['DETALLES_MATRICULAS_MATRICULAS_id_Matriculas', 'DETALLES_MATRICULAS_ASIGNATURAS_id_Asignaturas'], 'fk_ASISTENCIAS_DETALLES_MATRICULAS1_idx');
        });

        Schema::create('becas', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Becas', true);
            $table->string('Nombre_Beca', 50);
            $table->decimal('Porcentaje_Descuento', 5);
            $table->string('Tipo_Beca', 50);
            $table->string('Requisitos', 100);
        });

        Schema::create('calificaciones', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Calificaciones', true);
            $table->decimal('Puntaje_Obtenido', 5);
            $table->string('Tipo_Evaluacion', 50);
            $table->date('Fecha_Evaluacion');
            $table->integer('DETALLES_MATRICULAS_MATRICULAS_id_Matriculas');
            $table->integer('DETALLES_MATRICULAS_ASIGNATURAS_id_Asignaturas');

            $table->index(['DETALLES_MATRICULAS_MATRICULAS_id_Matriculas', 'DETALLES_MATRICULAS_ASIGNATURAS_id_Asignaturas'], 'fk_CALIFICACIONES_DETALLES_MATRICULAS1_idx');
        });

        Schema::create('ciudades', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Ciudades', true);
            $table->string('Nombre_Ciudad', 100);
            $table->string('Departamento', 100);
        });

        Schema::create('clases', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Clases', true);
            $table->string('Codigo_Seccion', 20);
            $table->string('Aula_Laboratorio', 45);
            $table->string('Periodo_Lectivo', 30);
            $table->integer('Cupo_Disponible');
            $table->integer('ASIGNATURAS_id_Asignaturas')->index('fk_CLASES_ASIGNATURAS1_idx');
            $table->integer('PROFESORES_Ci')->index('fk_CLASES_PROFESORES1_idx');
        });

        Schema::create('contratos', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Contrato', true);
            $table->string('Numero_contrato', 45);
            $table->string('Tipo_contrato', 50);
            $table->date('Fecha_inicio');
            $table->date('Fecha_Fin');
            $table->decimal('Salario_base', 10, 3);
            $table->integer('Horas_Semanales');
            $table->integer('PERSONALES_ADMINISTRATIVOS_Ci')->index('fk_CONTRATOS_PERSONALES_ADMINISTRATIVOS1_idx');
        });

        Schema::create('cursos', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Cursos', true);
            $table->string('Nombre_Curso', 100);
            $table->string('Nivel_Anio', 30);
            $table->string('Turno', 30);
            $table->integer('Cupo_Maximo');
        });

        Schema::create('detalles_matriculas', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('MATRICULAS_id_Matriculas')->index('fk_MATRICULAS_has_ASIGNATURAS_MATRICULAS1_idx');
            $table->integer('ASIGNATURAS_id_Asignaturas')->index('fk_MATRICULAS_has_ASIGNATURAS_ASIGNATURAS1_idx');
            $table->string('Estado_Materia', 30);
            $table->decimal('Nota_Final', 4);

            $table->primary(['MATRICULAS_id_Matriculas', 'ASIGNATURAS_id_Asignaturas']);
        });

        Schema::create('detalles_pagos', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('PAGOS_id_Pagos')->index('fk_PAGOS_has_ARANCELES_PAGOS1_idx');
            $table->integer('ARANCELES_id_Aranceles')->index('fk_PAGOS_has_ARANCELES_ARANCELES1_idx');
            $table->integer('Cantidad');
            $table->decimal('Precio_Unitario', 10);
            $table->decimal('Subtotal', 10);

            $table->primary(['PAGOS_id_Pagos', 'ARANCELES_id_Aranceles']);
        });

        Schema::create('horarios', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Horarios', true);
            $table->string('Dia_semana', 20);
            $table->time('Horario_Inicio');
            $table->time('Hora_Fin');
            $table->string('Turno', 20);
            $table->integer('CLASES_id_Clases')->index('fk_HORARIOS_CLASES1_idx');
        });

        Schema::create('ivas', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Ivas', true);
            $table->decimal('Porcentaje', 5);
            $table->string('Descripcion_Iva', 50);
        });

        Schema::create('matriculas', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Matriculas', true);
            $table->string('Numero_Inscripcion', 30);
            $table->date('Fecha_Matricula');
            $table->integer('Anio_Lectivo');
            $table->string('Semestre_Turno', 30);
            $table->decimal('Monto_Total', 10, 3);
            $table->string('Estado_Matricula', 30);
            $table->integer('ALUMNOS_Ci')->index('fk_MATRICULAS_ALUMNOS1_idx');
            $table->integer('CURSOS_id_Cursos')->index('fk_MATRICULAS_CURSOS1_idx');
        });

        Schema::create('nacionalidades', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Nacionalidades', true);
            $table->string('Descripcion', 50);
        });

        Schema::create('pagos', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Pagos', true);
            $table->string('Numero_comprobante', 30);
            $table->date('Fecha_pago');
            $table->decimal('Monto_Total', 10, 3);
            $table->string('Metodo_Pago', 50);
            $table->string('Estado_Pago', 30);
            $table->integer('ALUMNOS_Ci')->index('fk_PAGOS_ALUMNOS1_idx');
        });

        Schema::create('personales_administrativos', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('Ci')->primary();
            $table->string('Nombre', 50);
            $table->string('Apellido', 50);
            $table->string('Cargo_Puesto', 100);
            $table->string('Departamento_Area', 45);
            $table->string('Correo_Electronico', 100);
            $table->string('Estado_Laboral', 45);
            $table->integer('CIUDADES_id_Ciudades')->index('fk_PERSONALES_ADMINISTRATIVOS_CIUDADES1_idx');
            $table->integer('NACIONALIDADES_id_Nacionalidades')->index('fk_PERSONALES_ADMINISTRATIVOS_NACIONALIDADES1_idx');
        });

        Schema::create('profesores', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('Ci')->primary();
            $table->string('Nombre', 50);
            $table->string('Apellido', 50);
            $table->string('Titulo_Academico', 100);
            $table->string('Especialidad', 100);
            $table->string('Correo_Electronico', 100);
            $table->integer('CIUDADES_id_Ciudades')->index('fk_PROFESORES_CIUDADES1_idx');
            $table->integer('NACIONALIDADES_id_Nacionalidades')->index('fk_PROFESORES_NACIONALIDADES1_idx');
        });

        Schema::create('requisitos_asignaturas', function (Blueprint $table) {
            $table->collation = 'utf8mb3_general_ci';
            $table->charset = 'utf8mb3';

            $table->integer('id_Requisitos_Asignaturas', true);
            $table->string('Es_Obligatorio', 20);
            $table->integer('ASIGNATURAS_id_Asignaturas')->index('fk_REQUISITOS_ASIGNATURAS_ASIGNATURAS1_idx');
        });

        DB::statement(<<<'SQL'
            CREATE VIEW valumnos_completo AS
            SELECT a.Ci, a.Matricula_Numero, a.Nombre, a.Apellido, a.Fecha_Nacimiento,
                   a.Genero, a.Direccion, a.Correo_Electronico,
                   c.Nombre_Ciudad AS Ciudad, b.Nombre_Beca AS Beca, n.Descripcion AS Nacionalidad
            FROM alumnos a
            JOIN ciudades c ON a.CIUDADES_id_Ciudades = c.id_Ciudades
            LEFT JOIN becas b ON a.BECAS_id_Becas = b.id_Becas
            JOIN nacionalidades n ON a.NACIONALIDADES_id_Nacionalidades = n.id_Nacionalidades
            SQL);

        DB::statement(<<<'SQL'
            CREATE VIEW vdetalle_pagos_alumno AS
            SELECT p.id_Pagos, p.Numero_comprobante, p.Fecha_pago, a.Nombre AS Alumno_Nombre,
                   a.Apellido AS Alumno_Apellido, ar.Concepto AS Arancel, dp.Cantidad,
                   dp.Precio_Unitario, dp.Subtotal, i.Porcentaje AS Porcentaje_IVA,
                   p.Metodo_Pago, p.Estado_Pago
            FROM pagos p
            JOIN alumnos a ON p.ALUMNOS_Ci = a.Ci
            JOIN detalles_pagos dp ON dp.PAGOS_id_Pagos = p.id_Pagos
            JOIN aranceles ar ON dp.ARANCELES_id_Aranceles = ar.id_Aranceles
            JOIN ivas i ON ar.IVAS_id_Ivas = i.id_Ivas
            SQL);

        DB::statement(<<<'SQL'
            CREATE VIEW vmatriculas_detalle AS
            SELECT m.id_Matriculas, m.Numero_Inscripcion, m.Fecha_Matricula,
                   a.Nombre AS Alumno_Nombre, a.Apellido AS Alumno_Apellido,
                   c.Nombre_Curso, asig.Nombre_Asignatura, dm.Estado_Materia, dm.Nota_Final
            FROM matriculas m
            JOIN alumnos a ON m.ALUMNOS_Ci = a.Ci
            JOIN cursos c ON m.CURSOS_id_Cursos = c.id_Cursos
            JOIN detalles_matriculas dm ON dm.MATRICULAS_id_Matriculas = m.id_Matriculas
            JOIN asignaturas asig ON dm.ASIGNATURAS_id_Asignaturas = asig.id_Asignaturas
            SQL);

        DB::statement(<<<'SQL'
            CREATE VIEW vprofesores_completo AS
            SELECT p.Ci, p.Nombre, p.Apellido, p.Titulo_Academico, p.Especialidad,
                   p.Correo_Electronico, c.Nombre_Ciudad AS Ciudad, n.Descripcion AS Nacionalidad
            FROM profesores p
            JOIN ciudades c ON p.CIUDADES_id_Ciudades = c.id_Ciudades
            JOIN nacionalidades n ON p.NACIONALIDADES_id_Nacionalidades = n.id_Nacionalidades
            SQL);

        Schema::table('alumnos', function (Blueprint $table) {
            $table->foreign(['BECAS_id_Becas'], 'fk_ALUMNOS_BECAS1')->references(['id_Becas'])->on('becas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['CIUDADES_id_Ciudades'], 'fk_ALUMNOS_CIUDADES')->references(['id_Ciudades'])->on('ciudades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['NACIONALIDADES_id_Nacionalidades'], 'fk_ALUMNOS_NACIONALIDADES1')->references(['id_Nacionalidades'])->on('nacionalidades')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('aranceles', function (Blueprint $table) {
            $table->foreign(['IVAS_id_Ivas'], 'fk_ARANCELES_IVAS1')->references(['id_Ivas'])->on('ivas')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('asignaturas', function (Blueprint $table) {
            $table->foreign(['CURSOS_id_Cursos'], 'fk_ASIGNATURAS_CURSOS1')->references(['id_Cursos'])->on('cursos')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('asistencias', function (Blueprint $table) {
            $table->foreign(['DETALLES_MATRICULAS_MATRICULAS_id_Matriculas', 'DETALLES_MATRICULAS_ASIGNATURAS_id_Asignaturas'], 'fk_ASISTENCIAS_DETALLES_MATRICULAS1')->references(['MATRICULAS_id_Matriculas', 'ASIGNATURAS_id_Asignaturas'])->on('detalles_matriculas')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('calificaciones', function (Blueprint $table) {
            $table->foreign(['DETALLES_MATRICULAS_MATRICULAS_id_Matriculas', 'DETALLES_MATRICULAS_ASIGNATURAS_id_Asignaturas'], 'fk_CALIFICACIONES_DETALLES_MATRICULAS1')->references(['MATRICULAS_id_Matriculas', 'ASIGNATURAS_id_Asignaturas'])->on('detalles_matriculas')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('clases', function (Blueprint $table) {
            $table->foreign(['ASIGNATURAS_id_Asignaturas'], 'fk_CLASES_ASIGNATURAS1')->references(['id_Asignaturas'])->on('asignaturas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['PROFESORES_Ci'], 'fk_CLASES_PROFESORES1')->references(['Ci'])->on('profesores')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('contratos', function (Blueprint $table) {
            $table->foreign(['PERSONALES_ADMINISTRATIVOS_Ci'], 'fk_CONTRATOS_PERSONALES_ADMINISTRATIVOS1')->references(['Ci'])->on('personales_administrativos')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('detalles_matriculas', function (Blueprint $table) {
            $table->foreign(['ASIGNATURAS_id_Asignaturas'], 'fk_MATRICULAS_has_ASIGNATURAS_ASIGNATURAS1')->references(['id_Asignaturas'])->on('asignaturas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['MATRICULAS_id_Matriculas'], 'fk_MATRICULAS_has_ASIGNATURAS_MATRICULAS1')->references(['id_Matriculas'])->on('matriculas')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('detalles_pagos', function (Blueprint $table) {
            $table->foreign(['ARANCELES_id_Aranceles'], 'fk_PAGOS_has_ARANCELES_ARANCELES1')->references(['id_Aranceles'])->on('aranceles')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['PAGOS_id_Pagos'], 'fk_PAGOS_has_ARANCELES_PAGOS1')->references(['id_Pagos'])->on('pagos')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('horarios', function (Blueprint $table) {
            $table->foreign(['CLASES_id_Clases'], 'fk_HORARIOS_CLASES1')->references(['id_Clases'])->on('clases')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('matriculas', function (Blueprint $table) {
            $table->foreign(['ALUMNOS_Ci'], 'fk_MATRICULAS_ALUMNOS1')->references(['Ci'])->on('alumnos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['CURSOS_id_Cursos'], 'fk_MATRICULAS_CURSOS1')->references(['id_Cursos'])->on('cursos')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('pagos', function (Blueprint $table) {
            $table->foreign(['ALUMNOS_Ci'], 'fk_PAGOS_ALUMNOS1')->references(['Ci'])->on('alumnos')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('personales_administrativos', function (Blueprint $table) {
            $table->foreign(['CIUDADES_id_Ciudades'], 'fk_PERSONALES_ADMINISTRATIVOS_CIUDADES1')->references(['id_Ciudades'])->on('ciudades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['NACIONALIDADES_id_Nacionalidades'], 'fk_PERSONALES_ADMINISTRATIVOS_NACIONALIDADES1')->references(['id_Nacionalidades'])->on('nacionalidades')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('profesores', function (Blueprint $table) {
            $table->foreign(['CIUDADES_id_Ciudades'], 'fk_PROFESORES_CIUDADES1')->references(['id_Ciudades'])->on('ciudades')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['NACIONALIDADES_id_Nacionalidades'], 'fk_PROFESORES_NACIONALIDADES1')->references(['id_Nacionalidades'])->on('nacionalidades')->onUpdate('no action')->onDelete('no action');
        });

        Schema::table('requisitos_asignaturas', function (Blueprint $table) {
            $table->foreign(['ASIGNATURAS_id_Asignaturas'], 'fk_REQUISITOS_ASIGNATURAS_ASIGNATURAS1')->references(['id_Asignaturas'])->on('asignaturas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('requisitos_asignaturas', function (Blueprint $table) {
            $table->dropForeign('fk_REQUISITOS_ASIGNATURAS_ASIGNATURAS1');
        });

        Schema::table('profesores', function (Blueprint $table) {
            $table->dropForeign('fk_PROFESORES_CIUDADES1');
            $table->dropForeign('fk_PROFESORES_NACIONALIDADES1');
        });

        Schema::table('personales_administrativos', function (Blueprint $table) {
            $table->dropForeign('fk_PERSONALES_ADMINISTRATIVOS_CIUDADES1');
            $table->dropForeign('fk_PERSONALES_ADMINISTRATIVOS_NACIONALIDADES1');
        });

        Schema::table('pagos', function (Blueprint $table) {
            $table->dropForeign('fk_PAGOS_ALUMNOS1');
        });

        Schema::table('matriculas', function (Blueprint $table) {
            $table->dropForeign('fk_MATRICULAS_ALUMNOS1');
            $table->dropForeign('fk_MATRICULAS_CURSOS1');
        });

        Schema::table('horarios', function (Blueprint $table) {
            $table->dropForeign('fk_HORARIOS_CLASES1');
        });

        Schema::table('detalles_pagos', function (Blueprint $table) {
            $table->dropForeign('fk_PAGOS_has_ARANCELES_ARANCELES1');
            $table->dropForeign('fk_PAGOS_has_ARANCELES_PAGOS1');
        });

        Schema::table('detalles_matriculas', function (Blueprint $table) {
            $table->dropForeign('fk_MATRICULAS_has_ASIGNATURAS_ASIGNATURAS1');
            $table->dropForeign('fk_MATRICULAS_has_ASIGNATURAS_MATRICULAS1');
        });

        Schema::table('contratos', function (Blueprint $table) {
            $table->dropForeign('fk_CONTRATOS_PERSONALES_ADMINISTRATIVOS1');
        });

        Schema::table('clases', function (Blueprint $table) {
            $table->dropForeign('fk_CLASES_ASIGNATURAS1');
            $table->dropForeign('fk_CLASES_PROFESORES1');
        });

        Schema::table('calificaciones', function (Blueprint $table) {
            $table->dropForeign('fk_CALIFICACIONES_DETALLES_MATRICULAS1');
        });

        Schema::table('asistencias', function (Blueprint $table) {
            $table->dropForeign('fk_ASISTENCIAS_DETALLES_MATRICULAS1');
        });

        Schema::table('asignaturas', function (Blueprint $table) {
            $table->dropForeign('fk_ASIGNATURAS_CURSOS1');
        });

        Schema::table('aranceles', function (Blueprint $table) {
            $table->dropForeign('fk_ARANCELES_IVAS1');
        });

        Schema::table('alumnos', function (Blueprint $table) {
            $table->dropForeign('fk_ALUMNOS_BECAS1');
            $table->dropForeign('fk_ALUMNOS_CIUDADES');
            $table->dropForeign('fk_ALUMNOS_NACIONALIDADES1');
        });

        DB::statement("DROP VIEW IF EXISTS `vprofesores_completo`");

        DB::statement("DROP VIEW IF EXISTS `vmatriculas_detalle`");

        DB::statement("DROP VIEW IF EXISTS `vdetalle_pagos_alumno`");

        DB::statement("DROP VIEW IF EXISTS `valumnos_completo`");

        Schema::dropIfExists('requisitos_asignaturas');

        Schema::dropIfExists('profesores');

        Schema::dropIfExists('personales_administrativos');

        Schema::dropIfExists('pagos');

        Schema::dropIfExists('nacionalidades');

        Schema::dropIfExists('matriculas');

        Schema::dropIfExists('ivas');

        Schema::dropIfExists('horarios');

        Schema::dropIfExists('detalles_pagos');

        Schema::dropIfExists('detalles_matriculas');

        Schema::dropIfExists('cursos');

        Schema::dropIfExists('contratos');

        Schema::dropIfExists('clases');

        Schema::dropIfExists('ciudades');

        Schema::dropIfExists('calificaciones');

        Schema::dropIfExists('becas');

        Schema::dropIfExists('asistencias');

        Schema::dropIfExists('asignaturas');

        Schema::dropIfExists('aranceles');

        Schema::dropIfExists('alumnos');
    }
};
