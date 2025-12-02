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
        Schema::table('datos', function (Blueprint $table) {
            // Remove old fixed columns
            $table->dropColumn(['columna_a', 'columna_b', 'columna_c', 'columna_d', 'columna_e']);

            // Add dynamic columns
            $table->json('encabezados')->after('id'); // Store column headers
            $table->json('datos')->after('encabezados'); // Store row data
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datos', function (Blueprint $table) {
            // Remove dynamic columns
            $table->dropColumn(['encabezados', 'datos']);

            // Restore old fixed columns
            $table->string('columna_a')->nullable();
            $table->string('columna_b')->nullable();
            $table->string('columna_c')->nullable();
            $table->string('columna_d')->nullable();
            $table->string('columna_e')->nullable();
        });
    }
};
