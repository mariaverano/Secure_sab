<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jornada extends Model
{
    protected $table = 'jornada';
    protected $primaryKey = 'id_jornada';
    public $timestamps = false;

    protected $fillable = [
        'nombre_jornada', 'hora_inicio', 'hora_fin'
    ];
}