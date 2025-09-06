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
        Schema::table('ficha', function (Blueprint $table) {
            $table->foreign(['id_programa'], 'ficha_ibfk_1')->references(['id_programa'])->on('programa')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['id_jornada'], 'ficha_ibfk_2')->references(['id_jornada'])->on('jornada')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ficha', function (Blueprint $table) {
            $table->dropForeign('ficha_ibfk_1');
            $table->dropForeign('ficha_ibfk_2');
        });
    }
};
