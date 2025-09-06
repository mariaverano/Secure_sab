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
        Schema::create('justificacion', function (Blueprint $table) {
            $table->integer('id_justificacion', true);
            $table->integer('id_asistencia_ambiente')->index('id_asistencia_ambiente');
            $table->text('motivo')->nullable();
            $table->text('soporte')->nullable();
            $table->date('fecha')->nullable();
            $table->string('estado', 40)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('justificacion');
    }
};
