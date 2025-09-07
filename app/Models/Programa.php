<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Programa extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_programa';
    protected $table = 'programa';
    public $timestamps = false;

    /**
     * Define la relación de uno a muchos con el modelo Ficha.
     * Un Programa puede tener muchas Fichas.
     */
    public function fichas()
    {
        return $this->hasMany(Ficha::class, 'id_programa');
    }

    /**
     * Define la relación de uno a muchos con el modelo Competencia.
     * Un Programa puede tener muchas Competencias.
     */
    public function competencias()
    {
        return $this->hasMany(Competencia::class, 'id_programa');
    }

    /**
     * Define la relación de uno a uno inversa con el modelo Coordinacion.
     * Un Programa pertenece a una Coordinación.
     */
    public function coordinacion()
    {
        return $this->belongsTo(Coordinacion::class, 'id_coordinacion');
    }
}
