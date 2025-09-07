<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ResultadoAprendizaje extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_resultado_aprendizaje';
    protected $table = 'resultado_aprendizaje';
    public $timestamps = false;

    /**
     * Define la relación de uno a uno inversa con el modelo Competencia.
     * Un Resultado de Aprendizaje pertenece a una Competencia.
     */
    public function competencia()
    {
        return $this->belongsTo(Competencia::class, 'id_competencia');
    }
}
