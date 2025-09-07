<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Ficha extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_ficha';
    protected $table = 'ficha';
    public $timestamps = false;

    /**
     * Define la relación de uno a muchos con el modelo Usuario.
     * Una Ficha puede tener muchos Usuarios.
     */
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_ficha');
    }

    /**
     * Define la relación de uno a uno inversa con el modelo Programa.
     * Una Ficha pertenece a un Programa.
     */
    public function programa()
    {
        return $this->belongsTo(Programa::class, 'id_programa');
    }

    /**
     * Define la relación de uno a uno inversa con el modelo Jornada.
     * Una Ficha pertenece a una Jornada.
     */
    public function jornada()
    {
        return $this->belongsTo(Jornada::class, 'id_jornada');
    }
}
