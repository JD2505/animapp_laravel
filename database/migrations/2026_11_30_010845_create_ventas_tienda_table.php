<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas_tienda', function (Blueprint $table) {
            $table->id();
            $table->string('codigo_factura', 40)->unique();
            $table->unsignedBigInteger('cliente_id');
            $table->string('metodo_pago', 60);
            $table->string('referencia_pago', 80)->nullable();
            $table->decimal('subtotal', 12, 2);
            $table->decimal('impuestos', 12, 2)->default(0);
            $table->decimal('total', 12, 2);
            $table->json('items_detalle');
            $table->string('estado_entrega', 60)->default('Listo para recoger en tienda');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas_tienda');
    }
};