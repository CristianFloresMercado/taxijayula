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
        Schema::create('autos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('marca');
            $table->boolean('disponible')->default(true);
            $table->boolean('parrilla')->default(false);
            $table->boolean('aire_acondicionado')->default(false);
            $table->boolean('gps')->default(false);
            $table->boolean('bluetooth')->default(false);
            $table->boolean('cinturon_seguridad')->default(false);
            $table->boolean('maletero')->default(false);
            $table->string('foto_costado_auto')->nullable();
            $table->string('foto_interior_auto')->nullable();
            $table->string('foto_interior_auto2')->nullable();
            $table->string('foto_tablero_auto')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('autos');
    }
};
