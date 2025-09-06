<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("CREATE VIEW `vw_asistencia_sede_basica` AS select `u`.`cedula` AS `DOCUMENTO`,concat(`u`.`nombre`,' ',`u`.`apellido`) AS `NOMBRE COMPLETO`,`r`.`tipo_rol` AS `ROL`,`a`.`fecha` AS `FECHA`,`a`.`hora_entrada` AS `HORA INGRESO`,`a`.`hora_salida` AS `HORA SALIDA` from ((`secure_sab`.`asistencia_sede` `a` join `secure_sab`.`usuarios` `u` on(`a`.`id_usuario` = `u`.`id_usuario`)) join `secure_sab`.`rol` `r` on(`u`.`id_rol` = `r`.`id_rol`))");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS `vw_asistencia_sede_basica`");
    }
};
