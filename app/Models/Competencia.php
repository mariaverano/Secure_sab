<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Competencia extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_competencia';
    protected $table = 'competencia'; // ← Tabla CORRECTA: 'competencia'
    public $timestamps = false;

    protected $fillable = [
        'nombre_competencia', 'descripcion', 'id_programa' // ← Campos CORRECTOS de competencia
    ];

    /**
     * Relación: Una Competencia pertenece a un Programa
     */
    public function programa()
    {
        return $this->belongsTo(Programa::class, 'id_programa', 'id_programa');
    }

    /**
     * Relación: Una Competencia tiene muchos Resultados de Aprendizaje
     */
    public function resultadosAprendizaje()
    {
        return $this->hasMany(ResultadoAprendizaje::class, 'id_competencia', 'id_competencia');
    }

    /**
     * Relación: Una Competencia tiene muchas Asistencias
     */
    public function asistencias()
    {
        return $this->hasMany(AsistenciaAmbiente::class, 'id_competencia', 'id_competencia');
    }
}