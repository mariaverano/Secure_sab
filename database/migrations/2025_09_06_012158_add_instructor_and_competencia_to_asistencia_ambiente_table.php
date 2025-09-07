<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('asistencia_ambiente', function (Blueprint $table) {
            $table->integer('id_instructor')->nullable()->after('id_usuario');
            $table->integer('id_competencia')->nullable()->after('id_instructor');

            $table->foreign('id_instructor')->references('id_usuario')->on('usuarios');
            $table->foreign('id_competencia')->references('id_competencia')->on('competencia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asistencia_ambiente', function (Blueprint $table) {
            $table->dropForeign(['id_instructor']);
            $table->dropForeign(['id_competencia']);
            $table->dropColumn('id_instructor');
            $table->dropColumn('id_competencia');
        });
    }
};