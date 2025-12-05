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
        Schema::create('correspondencias_recepcionadas', function (Blueprint $table) {
            $table->id();
            $table->string('folio')->unique(); // Folio único COR-2025-0001
            $table->date('fecha');
            $table->string('tipo')->nullable(); // Tipo de correspondencia

            // Foreign Keys a las tablas de Gestión de Datos
            $table->foreignId('remitente_id')->nullable()->constrained('remitentes')->onDelete('set null');
            $table->foreignId('destinatario_id')->nullable()->constrained('destinatarios')->onDelete('set null');
            $table->foreignId('asunto_id')->nullable()->constrained('asuntos')->onDelete('set null');

            // Campo alternativo si no usa el select
            $table->text('asunto_texto')->nullable();

            $table->text('comentario')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('correspondencias_recepcionadas');
    }
};
