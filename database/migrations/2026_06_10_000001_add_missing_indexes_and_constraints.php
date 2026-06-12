<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('oficios', function (Blueprint $table) {
            $table->index('tipo_oficio');
            $table->index('dia_solicitado');
            $table->index('mes_solicitud');
            $table->index('created_at');
        });

        Schema::table('solicitudes_combustible', function (Blueprint $table) {
            $table->index('solicita_id');
            $table->index('recibe_id');
        });

        Schema::table('folder_shares', function (Blueprint $table) {
            $table->unique(['folder_id', 'user_id'], 'folder_shares_unique');
        });

        Schema::table('correspondencias_recepcionadas', function (Blueprint $table) {
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::table('oficios', function (Blueprint $table) {
            $table->dropIndex(['tipo_oficio']);
            $table->dropIndex(['dia_solicitado']);
            $table->dropIndex(['mes_solicitud']);
            $table->dropIndex(['created_at']);
        });

        Schema::table('solicitudes_combustible', function (Blueprint $table) {
            $table->dropIndex(['solicita_id']);
            $table->dropIndex(['recibe_id']);
        });

        Schema::table('folder_shares', function (Blueprint $table) {
            $table->dropIndex('folder_shares_unique');
        });

        Schema::table('correspondencias_recepcionadas', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
    }
};
