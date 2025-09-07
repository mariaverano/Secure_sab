<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AsistenciaSede extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_asistencia';
    protected $table = 'asistencia_sede';
    public $timestamps = false;

    /**
     * Define la relación de uno a uno inversa con el modelo Usuario.
     * Una Asistencia de Sede pertenece a un Usuario (puede ser nula).
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    /**
     * Define la relación de uno a uno inversa con el modelo Visitante.
     * Una Asistencia de Sede pertenece a un Visitante (puede ser nula).
     */
    public function visitante()
    {
        return $this->belongsTo(Visitante::class, 'id_visitante');
    }
}
