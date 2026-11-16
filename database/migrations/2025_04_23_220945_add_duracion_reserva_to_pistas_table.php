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
        Schema::table('pistas', function (Blueprint $table) {
            $table->unsignedInteger('duracion_reserva')->default(60)->after('coste')
              ->comment('Duración fija de cada reserva en minutos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pistas', function (Blueprint $table) {
            $table->dropColumn('duracion_reserva');
        });
    }
};
