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
        Schema::create('destinos', function (Blueprint $table) {
            $table->id();
            $table->string('lugar_salida');
            $table->string('lugar_llegada');
            $table->time('tiempoestimado')->nullable();
            $table->decimal('preciodiurno', 8, 2)->nullable();
            $table->decimal('precionocturno', 8, 2)->nullable();
            $table->decimal('preciodelivery', 8, 2)->nullable();
            $table->text('mapa')->nullable();
            $table->string('foto_salida')->nullable();
            $table->string('foto_llegada')->nullable();
             $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('destinos');
    }
};
