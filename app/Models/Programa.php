<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Programa extends Model
{
    protected $table = 'programa'; // ← Tabla CORRECTA: 'programa'
    protected $primaryKey = 'id_programa'; // ← Primary key CORRECTA
    public $timestamps = false;

    protected $fillable = [
        'nombre_programa', 'tipo_programa', 'id_coordinacion' // ← Campos CORRECTOS
    ];

    // ✅ Relación: Un Programa tiene muchas Competencias
    public function competencias()
    {
        return $this->hasMany(Competencia::class, 'id_programa', 'id_programa');
    }

    // ✅ Relación: Un Programa tiene muchas Fichas
    public function fichas()
    {
        return $this->hasMany(Ficha::class, 'id_programa', 'id_programa');
    }

    // ✅ Relación: Un Programa pertenece a una Coordinación
    public function coordinacion()
    {
        return $this->belongsTo(Coordinacion::class, 'id_coordinacion', 'id_coordinacion');
    }
}