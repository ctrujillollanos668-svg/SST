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
        if (! Schema::hasTable('respuesta_eventos')) {
            Schema::create('respuesta_eventos', function (Blueprint $table) {
                $table->id('id_respuesta');
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('id_tipo_evento')->nullable();
                $table->unsignedBigInteger('lugar_id')->nullable();
                $table->string('nombre', 100);
                $table->text('descripcion')->nullable();
                $table->enum('estado', ['activo', 'inactivo'])->default('activo');
                $table->timestamps();

                $table->foreign('user_id', 'fk_respuesta_eventos_user_id')
                    ->references('id')->on('users')
                    ->nullOnDelete();
                $table->foreign('id_tipo_evento', 'fk_respuesta_eventos_tipo_evento')
                    ->references('id_tipo_evento')->on('tipos_eventos')
                    ->nullOnDelete();
                $table->foreign('lugar_id', 'fk_respuesta_eventos_lugar_id')
                    ->references('id')->on('environments')
                    ->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('respuesta_eventos');
    }
};
