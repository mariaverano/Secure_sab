<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsistenciaAmbiente extends Model
{
    use HasFactory;

    protected $table = 'asistencia_ambiente';
    protected $primaryKey = 'id_asistencia_ambiente';
    
    // ✅ AGREGAR ESTA PROPIEDAD FILLABLE
    protected $fillable = [
        'id_usuario',
        'id_instructor',
        'id_competencia', 
        'fecha',
        'estado_asistencia'
    ];

    public $timestamps = false; // ✅ Agregar si no tiene timestamps

    /**
     * Define la relación con la tabla 'usuarios'
     * donde la asistencia pertenece a un usuario (aprendiz).
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }

    /**
     * Define la relación con la tabla 'usuarios'
     * para el instructor que tomó la asistencia.
     */
    public function instructor()
    {
        return $this->belongsTo(Usuario::class, 'id_instructor');
    }

    /**
     * Define la relación con la tabla 'competencia'
     * para la competencia de la asistencia.
     */
    public function competencia()
    {
        return $this->belongsTo(Competencia::class, 'id_competencia');
    }
}