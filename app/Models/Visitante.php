<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Visitante extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_visitante';
    protected $table = 'visitante';
    public $timestamps = false;

    /**
     * Define la relación de uno a muchos con el modelo AsistenciaSede.
     * Un Visitante puede tener muchas asistencias a la sede.
     */
    public function asistenciasSede()
    {
        return $this->hasMany(AsistenciaSede::class, 'id_visitante');
    }
}
