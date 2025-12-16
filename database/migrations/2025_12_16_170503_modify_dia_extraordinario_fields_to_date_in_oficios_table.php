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
            $table->dropColumn(['dia_solicitado', 'dia_fin']);
        });
        
        Schema::table('oficios', function (Blueprint $table) {
            $table->date('dia_solicitado')->nullable()->after('numero_oficio');
            $table->date('dia_fin')->nullable()->after('dia_solicitado');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('oficios', function (Blueprint $table) {
            $table->dropColumn(['dia_solicitado', 'dia_fin']);
        });

        Schema::table('oficios', function (Blueprint $table) {
            $table->integer('dia_solicitado')->nullable()->after('numero_oficio');
            $table->integer('dia_fin')->nullable()->after('dia_solicitado');
        });
    }
};
