<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('solicitudes_combustible', function (Blueprint $table) {
            $table->id();
            $table->foreignId('area_solicitante_id')->constrained('areas_solicitantes')->onDelete('restrict');
            $table->date('fecha');
            $table->decimal('monto', 10, 2); // Monto en MXN
            $table->foreignId('unidad_id')->constrained('unidades')->onDelete('restrict');
            $table->decimal('distancia_km', 10, 2)->nullable();
            $table->decimal('kilometraje_inicial', 10, 2)->nullable();
            $table->decimal('kilometraje_final', 10, 2)->nullable();

            // Polymorphic relations for "solicita" (can be chofer or directivo)
            $table->enum('solicita_tipo', ['directivo', 'chofer']);
            $table->unsignedBigInteger('solicita_id');

            // Specific relation for "autoriza" (directivo only)
            $table->foreignId('autoriza_id')->constrained('directivos')->onDelete('restrict');

            // Polymorphic relations for "recibe" (can be chofer or directivo)
            $table->enum('recibe_tipo', ['directivo', 'chofer']);
            $table->unsignedBigInteger('recibe_id');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solicitudes_combustible');
    }
};
