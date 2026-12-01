<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('contactos_emergencia')) {
            Schema::create('contactos_emergencia', function (Blueprint $table) {
                $table->increments('id_contacto');
                $table->unsignedInteger('id_aprendiz')->nullable();
                $table->string('nombre', 100);
                $table->string('telefono', 20);
                $table->text('descripcion')->nullable();
                $table->enum('estado', ['activo', 'inactivo'])->default('activo');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos_emergencia');
    }
};
