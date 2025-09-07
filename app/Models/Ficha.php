<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ficha extends Model
{
    protected $table = 'ficha';
    protected $primaryKey = 'id_ficha';
    public $timestamps = false;

    protected $fillable = [
        'numeroFicha', 'fecha', 'estado', 'id_programa', 'id_jornada'
    ];

    // Relación con Programa
    public function programa()
    {
        return $this->belongsTo(Programa::class, 'id_programa', 'id_programa');
    }

    // Relación con Jornada
    public function jornada()
    {
        return $this->belongsTo(Jornada::class, 'id_jornada', 'id_jornada');
    }

    // Relación con Usuarios (aprendices)
    public function aprendices()
    {
        return $this->hasMany(Usuario::class, 'id_ficha', 'id_ficha')
                    ->where('id_rol', 3); // Solo aprendices (rol 3)
    }
}