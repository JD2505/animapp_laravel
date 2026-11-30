<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'usuarios';
    public $timestamps = false;

    protected $fillable = [
    'nombre',
    'tipo_documento',
    'numero_documento',
    'telefono',
    'fecha_nacimiento',
    'correo',
    'password',
    'rol',
    'archivo_soporte',
    'estado_cuenta',
];

    protected $hidden = [
        'password',
    ];

    public function mascotas()
    {
        return $this->hasMany(MascotaCliente::class, 'cliente_id');
    }
}