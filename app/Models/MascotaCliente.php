<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MascotaCliente extends Model
{
    protected $table = 'mascotas_clientes';

    protected $fillable = [
        'cliente_id',
        'nombre_mascota',
        'especie',
        'raza',
        'edad_aproximada',
        'sexo',
        'peso_kg',
        'origen',
        'estado',
        'motivo_inactivacion',
        'imagen',
        'observaciones',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }
}