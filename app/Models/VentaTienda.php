<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaTienda extends Model
{
    protected $table = 'ventas_tienda';

    protected $fillable = [
        'codigo_factura',
        'cliente_id',
        'metodo_pago',
        'referencia_pago',
        'subtotal',
        'impuestos',
        'total',
        'items_detalle',
        'estado_entrega',
    ];

    protected $casts = [
        'items_detalle' => 'array',
    ];

    public function cliente()
    {
        return $this->belongsTo(User::class, 'cliente_id');
    }
}