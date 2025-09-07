<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Rol extends Model
{
    use HasFactory;

    // Indicamos a Eloquent que la clave primaria es 'id_rol'
    protected $primaryKey = 'id_rol';
    protected $table = 'rol';

    // Desactivamos los timestamps si tu tabla no los tiene
    public $timestamps = false;

    /**
     * Define la relación de uno a muchos con el modelo Usuario.
     * Un Rol puede tener muchos Usuarios.
     */
    public function usuarios()
    {
        return $this->hasMany(Usuario::class, 'id_rol', 'id_rol');
    }

    /**
     * Define la relación de muchos a muchos con el modelo Permiso.
     * Un Rol puede tener muchos Permisos a través de la tabla 'rol_permisos'.
     */
    public function permisos()
    {
        return $this->belongsToMany(
            Permiso::class,
            'rol_permisos', // Nombre de la tabla intermedia (pivot)
            'id_rol',       // Clave foránea en la tabla intermedia que apunta a Rol
            'id_permiso'    // Clave foránea en la tabla intermedia que apunta a Permiso
        );
    }
}
