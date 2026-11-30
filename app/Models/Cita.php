<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'citas';

    protected $fillable = [
        'cliente_id',
        'mascota_id',
        'mascota_cliente_id',
        'fecha_cita',
        'tipo_servicio',
        'estado',
        'observaciones_clinicas',
        'motivo_cancelacion',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }

    public function mascotaCliente()
    {
        return $this->belongsTo(MascotaCliente::class, 'mascota_cliente_id');
    }
}