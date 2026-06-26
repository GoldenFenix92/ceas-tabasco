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
        Schema::table('solicitudes_combustible', function (Blueprint $table) {
            $table->string('solicita_tipo', 50)->change();
            $table->string('recibe_tipo', 50)->change();
        });
    }

    public function down(): void
    {
        // No se puede revertir a ENUM sin reconstruir toda la tabla.
        // En MySQL se podría hacer con DB::statement, pero SQLite no soporta ENUM.
    }
};
