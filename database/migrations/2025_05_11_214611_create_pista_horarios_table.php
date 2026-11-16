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
        Schema::create('pista_horarios', function (Blueprint $table) {
            $table->id();
			$table->foreignId('pista_id')->constrained('pistas')->cascadeOnDelete();
			$table->unsignedTinyInteger('dia_semana')->comment('0=Lunes…6=Domingo');
			$table->time('hora_apertura');
			$table->time('hora_cierre');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pista_horarios');
    }
};
