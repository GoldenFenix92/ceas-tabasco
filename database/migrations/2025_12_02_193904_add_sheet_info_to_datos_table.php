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
            $table->string('nombre_hoja')->default('Sheet1')->after('id');
            $table->string('archivo_origen')->nullable()->after('nombre_hoja');
            $table->integer('orden_hoja')->default(1)->after('archivo_origen');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datos', function (Blueprint $table) {
            $table->dropColumn(['nombre_hoja', 'archivo_origen', 'orden_hoja']);
        });
    }
};
