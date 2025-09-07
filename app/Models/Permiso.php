<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Permiso extends Model
{
    use HasFactory;

    // Indicamos a Eloquent que la clave primaria es 'id_permiso'
    protected $primaryKey = 'id_permiso';
    protected $table = 'permisos';

    // Desactivamos los timestamps si tu tabla no los tiene
    public $timestamps = false;

    /**
     * Define la relación inversa de muchos a muchos con el modelo Rol.
     * Un Permiso puede pertenecer a muchos Roles.
     */
    public function roles()
    {
        return $this->belongsToMany(
            Rol::class,
            'rol_permisos',  // Nombre de la tabla intermedia (pivot)
            'id_permiso',    // Clave foránea en la tabla intermedia que apunta a Permiso
            'id_rol'         // Clave foránea en la tabla intermedia que apunta a Rol
        );
    }
}
