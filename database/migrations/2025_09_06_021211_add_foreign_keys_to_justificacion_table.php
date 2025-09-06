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
        Schema::table('justificacion', function (Blueprint $table) {
            $table->foreign(['id_asistencia_ambiente'], 'justificacion_ibfk_1')->references(['id_asistencia_ambiente'])->on('asistencia_ambiente')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('justificacion', function (Blueprint $table) {
            $table->dropForeign('justificacion_ibfk_1');
        });
    }
};
