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
            $table->json('estructura_encabezados')->nullable()->after('encabezados');
            $table->integer('filas_encabezado')->default(1)->after('estructura_encabezados');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datos', function (Blueprint $table) {
            $table->dropColumn(['estructura_encabezados', 'filas_encabezado']);
        });
    }
};
