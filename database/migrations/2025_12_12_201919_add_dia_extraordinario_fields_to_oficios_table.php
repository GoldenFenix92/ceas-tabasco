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
        Schema::table('oficios', function (Blueprint $table) {
            $table->integer('numero_oficio')->nullable()->after('tipo_oficio');
            $table->integer('dia_solicitado')->nullable()->after('numero_oficio');
            $table->integer('dia_fin')->nullable()->after('dia_solicitado');
            $table->boolean('es_rango')->default(false)->after('dia_fin');
            $table->string('nombres')->nullable()->after('es_rango');
            $table->string('apellidos')->nullable()->after('nombres');
            $table->string('area_adscripcion')->nullable()->after('apellidos');
            $table->integer('dias_totales')->nullable()->after('area_adscripcion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('oficios', function (Blueprint $table) {
            $table->dropColumn([
                'numero_oficio',
                'dia_solicitado',
                'dia_fin',
                'es_rango',
                'nombres',
                'apellidos',
                'area_adscripcion',
                'dias_totales'
            ]);
        });
    }
};
