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
        Schema::create('resultado_aprendizaje', function (Blueprint $table) {
            $table->integer('id_Resultado_Aprendizaje', true);
            $table->string('Resultado_Aprendizaje', 45)->nullable();
            $table->integer('id_competencia')->index('id_competencia');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultado_aprendizaje');
    }
};
