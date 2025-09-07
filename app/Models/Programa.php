<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    protected $table = 'programa';
    protected $primaryKey = 'id_programa';
    public $timestamps = false;

    protected $fillable = [
        'nombre_programa', 'tipo_programa', 'id_coordinacion'
    ];
}