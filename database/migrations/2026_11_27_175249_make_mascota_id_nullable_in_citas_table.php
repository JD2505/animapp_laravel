<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('citas', 'mascota_id')) {
            $col = DB::selectOne("SHOW COLUMNS FROM `citas` WHERE Field = 'mascota_id'");
            if ($col) {
                DB::statement("ALTER TABLE `citas` MODIFY `mascota_id` {$col->Type} NULL DEFAULT NULL");
            }
        }
    }

    public function down(): void
    {
        //
    }
};