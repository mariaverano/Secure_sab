<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Jornada extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_jornada';
    protected $table = 'jornada';
    public $timestamps = false;

    /**
     * Define la relación de uno a muchos con el modelo Ficha.
     * Una Jornada puede tener muchas Fichas.
     */
    public function fichas()
    {
        return $this->hasMany(Ficha::class, 'id_jornada');
    }
}
