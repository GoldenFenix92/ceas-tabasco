<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('correspondencia_turnados', function (Blueprint $table) {
            $table->foreignId('turnado_id')->nullable()->constrained('turnados')->onDelete('restrict');
        });

        // Backfill: match existing turnado_nombre against turnados.nombre
        // If no match found, create a new turnado record automatically
        DB::table('correspondencia_turnados')
            ->orderBy('id')
            ->eachById(function ($row) {
                $turnado = DB::table('turnados')
                    ->where('nombre', $row->turnado_nombre)
                    ->first();

                if (!$turnado) {
                    $turnadoId = DB::table('turnados')->insertGetId([
                        'nombre' => $row->turnado_nombre,
                        'orden' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $turnadoId = $turnado->id;
                }

                DB::table('correspondencia_turnados')
                    ->where('id', $row->id)
                    ->update(['turnado_id' => $turnadoId]);
            });

        // Make turnado_id NOT NULL after backfill
        Schema::table('correspondencia_turnados', function (Blueprint $table) {
            $table->foreignId('turnado_id')->nullable(false)->change();
        });
    }

    public function down(): void
    {
        Schema::table('correspondencia_turnados', function (Blueprint $table) {
            $table->dropForeign(['turnado_id']);
            $table->dropColumn('turnado_id');
        });
    }
};
