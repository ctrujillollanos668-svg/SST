<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('contactos_emergencia')) {
            DB::statement('ALTER TABLE contactos_emergencia MODIFY nombre VARCHAR(100) NOT NULL, MODIFY telefono VARCHAR(20) NOT NULL');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('contactos_emergencia')) {
            DB::statement('ALTER TABLE contactos_emergencia MODIFY nombre VARCHAR(50) NOT NULL, MODIFY telefono VARCHAR(15) NOT NULL');
        }
    }
};
