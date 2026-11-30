<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            if (!Schema::hasColumn('usuarios', 'tipo_documento')) {
                $table->string('tipo_documento', 20)->nullable()->after('nombre');
            }
            if (!Schema::hasColumn('usuarios', 'numero_documento')) {
                $table->string('numero_documento', 30)->nullable()->after('tipo_documento');
            }
            if (!Schema::hasColumn('usuarios', 'telefono')) {
                $table->string('telefono', 25)->nullable()->after('numero_documento');
            }
            if (!Schema::hasColumn('usuarios', 'fecha_nacimiento')) {
                $table->date('fecha_nacimiento')->nullable()->after('telefono');
            }
        });
    }

    public function down(): void
    {
        //
    }
};