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
        Schema::create('pista_cierres', function (Blueprint $table) {
            $table->id();
			$table->foreignId('pista_id')->constrained('pistas')->cascadeOnDelete();
			$table->date('fecha_cierre');
			$table->string('motivo')->nullable();
			$table->unique(['pista_id','fecha_cierre']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pista_cierres');
    }
};
