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
        Schema::table('remitentes', function (Blueprint $table) {
            $table->integer('orden')->default(0)->after('nombre');
        });

        Schema::table('destinatarios', function (Blueprint $table) {
            $table->integer('orden')->default(0)->after('nombre');
        });

        Schema::table('asuntos', function (Blueprint $table) {
            $table->integer('orden')->default(0)->after('nombre');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('remitentes', function (Blueprint $table) {
            $table->dropColumn('orden');
        });

        Schema::table('destinatarios', function (Blueprint $table) {
            $table->dropColumn('orden');
        });

        Schema::table('asuntos', function (Blueprint $table) {
            $table->dropColumn('orden');
        });
    }
};
