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
        Schema::create('asistencia_ambiente', function (Blueprint $table) {
            $table->integer('id_asistencia_ambiente', true);
            $table->integer('id_usuario')->index('id_usuario');
            $table->date('fecha')->nullable();
            $table->enum('estado', ['Asistio', 'Retardo', 'Inasistencia'])->nullable()->default('Asistio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencia_ambiente');
    }
};
