<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $col = DB::selectOne("SHOW COLUMNS FROM `usuarios` WHERE Field = 'id'");
        $esBigInt = $col && str_contains(strtolower($col->Type), 'bigint');
        $esUnsigned = $col && str_contains(strtolower($col->Type), 'unsigned');

        if (!Schema::hasTable('mascotas_clientes')) {
            Schema::create('mascotas_clientes', function (Blueprint $table) use ($esBigInt, $esUnsigned) {
                $table->id();
                if ($esBigInt) {
                    $esUnsigned ? $table->unsignedBigInteger('cliente_id') : $table->bigInteger('cliente_id');
                } else {
                    $esUnsigned ? $table->unsignedInteger('cliente_id') : $table->integer('cliente_id');
                }
                $table->string('nombre_mascota', 100);
                $table->string('especie', 50);
                $table->string('raza', 80)->nullable();
                $table->string('edad_aproximada', 60)->nullable();
                $table->string('sexo', 20)->nullable();
                $table->decimal('peso_kg', 5, 2)->nullable();
                $table->string('origen', 40)->default('Propia');
                $table->string('imagen', 255)->nullable();
                $table->text('observaciones')->nullable();
                $table->timestamps();

                $table->foreign('cliente_id')->references('id')->on('usuarios')->onDelete('cascade');
            });
        }

        if (!Schema::hasColumn('citas', 'mascota_cliente_id')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->unsignedBigInteger('mascota_cliente_id')->nullable()->after('mascota_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('citas', 'mascota_cliente_id')) {
            Schema::table('citas', function (Blueprint $table) {
                $table->dropColumn('mascota_cliente_id');
            });
        }
        Schema::dropIfExists('mascotas_clientes');
    }
};