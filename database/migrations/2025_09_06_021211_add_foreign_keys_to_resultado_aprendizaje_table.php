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
        Schema::table('resultado_aprendizaje', function (Blueprint $table) {
            $table->foreign(['id_competencia'], 'resultado_aprendizaje_ibfk_1')->references(['id_competencia'])->on('competencia')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resultado_aprendizaje', function (Blueprint $table) {
            $table->dropForeign('resultado_aprendizaje_ibfk_1');
        });
    }
};
