<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Huella extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_huella';
    protected $table = 'huella';
    public $timestamps = false;

    /**
     * Define la relación de uno a uno inversa con el modelo Usuario.
     * Una Huella pertenece a un Usuario.
     */
    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'id_usuario');
    }
}