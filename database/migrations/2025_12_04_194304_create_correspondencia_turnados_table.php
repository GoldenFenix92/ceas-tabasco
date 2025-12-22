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
        Schema::create('correspondencia_turnados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('correspondencia_id')->constrained('correspondencias_recepcionadas')->onDelete('cascade');
            $table->string('turnado_nombre'); // Nombre de la subdirección/departamento
            $table->boolean('atender')->default(false);
            $table->boolean('comentar')->default(false);
            $table->boolean('conocimiento')->default(false);
            $table->boolean('archivar')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correspondencia_turnados');
    }
};
