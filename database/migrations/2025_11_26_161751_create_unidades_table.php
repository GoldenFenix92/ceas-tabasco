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
        Schema::create('unidades', function (Blueprint $table) {
            $table->id();
            $table->string('inventario', 100)->unique(); // Número de inventario
            $table->string('placa', 50)->nullable();
            $table->string('marca', 100);
            $table->string('modelo', 100);
            $table->string('serie', 100)->nullable();
            $table->foreignId('chofer_id')->nullable()->constrained('choferes')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unidades');
    }
};
