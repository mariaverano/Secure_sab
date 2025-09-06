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
        Schema::table('competencia', function (Blueprint $table) {
            $table->foreign(['id_programa'], 'competencia_ibfk_1')->references(['id_programa'])->on('programa')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('competencia', function (Blueprint $table) {
            $table->dropForeign('competencia_ibfk_1');
        });
    }
};
