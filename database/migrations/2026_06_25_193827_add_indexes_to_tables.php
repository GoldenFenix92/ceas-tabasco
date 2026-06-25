<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // -- deleted_at indexes on all soft-delete tables --
        Schema::table('oficios', function (Blueprint $table) {
            $table->index('deleted_at');
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->index('deleted_at');
        });
        Schema::table('folders', function (Blueprint $table) {
            $table->index('deleted_at');
        });
        Schema::table('unidades', function (Blueprint $table) {
            $table->index('deleted_at');
        });
        Schema::table('choferes', function (Blueprint $table) {
            $table->index('deleted_at');
        });
        Schema::table('directivos', function (Blueprint $table) {
            $table->index('deleted_at');
        });
        Schema::table('solicitudes_combustible', function (Blueprint $table) {
            $table->index('deleted_at');
        });
        Schema::table('autoridades', function (Blueprint $table) {
            $table->index('deleted_at');
        });

        // -- created_at indexes on frequently queried tables --
        Schema::table('users', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('folders', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('unidades', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('choferes', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('directivos', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('areas_solicitantes', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('actividades_solicitud', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('datos', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('roles', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('permissions', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('remitentes', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('destinatarios', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('asuntos', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('turnados', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('correspondencia_turnados', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index('created_at');
        });
        Schema::table('autoridades', function (Blueprint $table) {
            $table->index('created_at');
        });

        // -- other useful indexes --
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->index('action');
        });
        Schema::table('areas_solicitantes', function (Blueprint $table) {
            $table->index('activo');
        });
        Schema::table('permissions', function (Blueprint $table) {
            $table->index('module');
        });
        Schema::table('user_permissions', function (Blueprint $table) {
            $table->index('granted');
        });
        Schema::table('actividades_solicitud', function (Blueprint $table) {
            $table->index('orden');
        });
        Schema::table('oficios', function (Blueprint $table) {
            $table->index('numero_oficio');
        });

        // -- composite indexes on polymorphic columns --
        Schema::table('solicitudes_combustible', function (Blueprint $table) {
            $table->index(['solicita_tipo', 'solicita_id']);
            $table->index(['recibe_tipo', 'recibe_id']);
        });
    }

    public function down(): void
    {
        Schema::table('solicitudes_combustible', function (Blueprint $table) {
            $table->dropIndex(['recibe_tipo', 'recibe_id']);
            $table->dropIndex(['solicita_tipo', 'solicita_id']);
        });
        Schema::table('oficios', function (Blueprint $table) {
            $table->dropIndex(['numero_oficio']);
        });
        Schema::table('actividades_solicitud', function (Blueprint $table) {
            $table->dropIndex(['orden']);
        });
        Schema::table('user_permissions', function (Blueprint $table) {
            $table->dropIndex(['granted']);
        });
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropIndex(['module']);
        });
        Schema::table('areas_solicitantes', function (Blueprint $table) {
            $table->dropIndex(['activo']);
        });
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['action']);
        });
        Schema::table('autoridades', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('correspondencia_turnados', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('turnados', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('asuntos', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('destinatarios', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('remitentes', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('permissions', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('roles', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('datos', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('actividades_solicitud', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('areas_solicitantes', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('directivos', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('choferes', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('unidades', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('folders', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['created_at']);
        });
        Schema::table('autoridades', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
        Schema::table('solicitudes_combustible', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
        Schema::table('directivos', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
        Schema::table('choferes', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
        Schema::table('unidades', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
        Schema::table('folders', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
        Schema::table('oficios', function (Blueprint $table) {
            $table->dropIndex(['deleted_at']);
        });
    }
};
