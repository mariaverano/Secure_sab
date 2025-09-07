<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Competencia extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_competencia';
    protected $table = 'competencia';
    public $timestamps = false;

    /**
     * Define la relación de uno a uno inversa con el modelo Programa.
     * Una Competencia pertenece a un Programa.
     */
    public function programa()
    {
        return $this->belongsTo(Programa::class, 'id_programa');
    }

    /**
     * Define la relación de uno a muchos con el modelo ResultadoAprendizaje.
     * Una Competencia puede tener muchos Resultados de Aprendizaje.
     */
    public function resultadosAprendizaje()
    {
        return $this->hasMany(ResultadoAprendizaje::class, 'id_competencia');
    }
}
