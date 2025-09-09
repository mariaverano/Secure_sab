<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios'; 
    protected $primaryKey = 'id_usuario'; 
    public $timestamps = false;

    // Campos que pueden ser asignados masivamente
    protected $fillable = [
        'cedula',
        'correo', 
        'nombre',
        'apellido',
        'id_rol',
        'id_ficha', 
        'telefono',
        'estado',
        'password' // Asegúrate de que este campo existe en tu tabla
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the name of the unique identifier for the user.
     */
    public function getAuthIdentifierName()
    {
        return 'id_usuario';
    }

    /**
     * Get the unique identifier for the user.
     */
    public function getAuthIdentifier()
    {
        return $this->getKey();
    }

    /**
     * Get the password for the user.
     */
    public function getAuthPassword()
    {
        return $this->password;
    }

    /**
     * Get the column name for the "remember me" token.
     */
    public function getRememberTokenName()
    {
        return 'remember_token';
    }

    public function rol()
    {
        return $this->belongsTo(Rol::class, 'id_rol', 'id_rol');
    }

    public function ficha()
    {
        return $this->belongsTo(Ficha::class, 'id_ficha', 'id_ficha');
    }

    /**
     * Relación con las asistencias del usuario
     */
    public function asistencias()
    {
        return $this->hasMany(AsistenciaAmbiente::class, 'id_usuario', 'id_usuario');
    }
}