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
        Schema::create('torneo_partidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('torneo_id')
                  ->constrained('torneos')
                  ->cascadeOnDelete();
			$table->unsignedTinyInteger('ronda')->default(1);
            $table->foreignId('reserva_id')
                  ->nullable()
                  ->constrained('reservas')
                  ->nullOnDelete();
			$table->foreignId('participante_a_id')
                  ->nullable()
                  ->constrained('torneo_jugador')
                  ->cascadeOnDelete();
			$table->foreignId('participante_b_id')
				  ->nullable()
				  ->constrained('torneo_jugador')
				  ->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('torneo_partidos');
    }
};
