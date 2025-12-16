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
        Schema::table('oficios', function (Blueprint $table) {
            $table->integer('horas_solicitadas')->nullable()->after('dias_totales');
            $table->integer('mes_solicitud')->nullable()->after('horas_solicitadas');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('oficios', function (Blueprint $table) {
            $table->dropColumn([
                'horas_solicitadas',
                'mes_solicitud'
            ]);
        });
    }
};
