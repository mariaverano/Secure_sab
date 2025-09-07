<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Coordinacion extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_coordinacion';
    protected $table = 'coordinacion';
    public $timestamps = false;

    /**
     * Define la relación de uno a muchos con el modelo Programa.
     * Una Coordinación puede tener muchos Programas.
     */
    public function programas()
    {
        return $this->hasMany(Programa::class, 'id_coordinacion');
    }
}
