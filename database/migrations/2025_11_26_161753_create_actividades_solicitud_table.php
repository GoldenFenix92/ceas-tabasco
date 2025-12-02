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
        Schema::create('actividades_solicitud', function (Blueprint $table) {
            $table->id();
            $table->foreignId('solicitud_combustible_id')->constrained('solicitudes_combustible')->onDelete('cascade');
            $table->text('descripcion');
            $table->integer('orden')->default(0); // Para mantener el orden de las actividades
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actividades_solicitud');
    }
};
