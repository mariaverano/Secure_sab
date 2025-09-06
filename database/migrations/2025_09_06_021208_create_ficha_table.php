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
        Schema::create('ficha', function (Blueprint $table) {
            $table->integer('id_ficha', true);
            $table->string('numeroFicha', 40)->nullable();
            $table->date('fecha')->nullable();
            $table->string('estado', 20)->nullable();
            $table->integer('id_programa')->index('id_programa');
            $table->integer('id_jornada')->index('id_jornada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ficha');
    }
};
