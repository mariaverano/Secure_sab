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
        Schema::create('usuarios', function (Blueprint $table) {
            $table->integer('id_usuario', true);
            $table->string('cedula', 20)->nullable();
            $table->string('correo', 40)->nullable();
            $table->string('password', 25);
            $table->string('nombre', 50)->nullable();
            $table->string('apellido', 40)->nullable();
            $table->integer('id_rol')->index('id_rol');
            $table->integer('id_ficha')->nullable()->index('id_ficha');
            $table->string('telefono', 20)->nullable();
            $table->string('estado', 20)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
