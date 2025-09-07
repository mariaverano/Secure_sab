<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Justificacion extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_justificacion';
    protected $table = 'justificacion';
    public $timestamps = false;

    // ✅ AÑADE ESTO - Campos que se pueden llenar masivamente
    protected $fillable = [
        'id_asistencia_ambiente',
        'motivo', 
        'soporte', 
        'fecha', 
        'estado'
    ];

    /**
     * Define la relación de uno a uno inversa con el modelo AsistenciaAmbiente.
     * Una Justificación pertenece a una Asistencia de Ambiente.
     */
    public function asistenciaAmbiente()
    {
        return $this->belongsTo(AsistenciaAmbiente::class, 'id_asistencia_ambiente');
    }
}