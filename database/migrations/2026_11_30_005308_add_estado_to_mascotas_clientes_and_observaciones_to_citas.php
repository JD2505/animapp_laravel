<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mascotas_clientes', function (Blueprint $table) {
            if (!Schema::hasColumn('mascotas_clientes', 'estado')) {
                $table->string('estado', 30)->default('Activa')->after('origen');
            }
            if (!Schema::hasColumn('mascotas_clientes', 'motivo_inactivacion')) {
                $table->string('motivo_inactivacion', 180)->nullable()->after('estado');
            }
        });

        Schema::table('citas', function (Blueprint $table) {
            if (!Schema::hasColumn('citas', 'observaciones_clinicas')) {
                $table->text('observaciones_clinicas')->nullable()->after('estado');
            }
            if (!Schema::hasColumn('citas', 'motivo_cancelacion')) {
                $table->string('motivo_cancelacion', 200)->nullable()->after('observaciones_clinicas');
            }
        });
    }

    public function down(): void
    {
        //
    }
};