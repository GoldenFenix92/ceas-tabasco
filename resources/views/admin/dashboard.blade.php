@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard del Administrador')

@section('content')
    <div class="row g-4">
        <!-- Statistics Cards -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-secondary mb-2" data-i18n="dashboard.totalUsers">Total Usuarios</h6>
                            <h3 class="mb-0">{{ number_format($stats['total_users']) }}</h3>
                        </div>
                        <div class="text-primary" style="font-size: 2rem;">
                            <i class="bi bi-people"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-secondary mb-2" data-i18n="dashboard.documents">Documentos</h6>
                            <h3 class="mb-0">{{ number_format($stats['documents_count']) }}</h3>
                        </div>
                        <div class="text-success" style="font-size: 2rem;">
                            <i class="bi bi-file-earmark-text"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-secondary mb-2" data-i18n="dashboard.requests">Solicitudes de combustibles</h6>
                            <h3 class="mb-0">{{ number_format($stats['solicitudes_count']) }}</h3>
                        </div>
                        <div class="text-warning" style="font-size: 2rem;">
                            <i class="bi bi-inbox"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-secondary mb-2" data-i18n="dashboard.pending">Pendientes</h6>
                            <h3 class="mb-0">{{ number_format($stats['pending_users']) }}</h3>
                        </div>
                        <div class="text-danger" style="font-size: 2rem;">
                            <i class="bi bi-exclamation-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <!-- Recent Activity -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" data-i18n="dashboard.recentActivity">Usuarios Recientes</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th data-i18n="table.user">Usuario</th>
                                    <th data-i18n="table.action">Acción</th>
                                    <th data-i18n="table.date">Fecha</th>
                                    <th data-i18n="table.status">Estado</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stats['recent_users'] as $user)
                                    <tr>
                                        <td>{{ $user->name }}</td>
                                        <td><span data-i18n="actions.userRegistration">Registro de usuario</span></td>
                                        <td>{{ $user->created_at->diffForHumans() }}</td>
                                        <td>
                                            @if($user->enabled)
                                                <span class="badge bg-success" data-i18n="status.enabled">Habilitado</span>
                                            @else
                                                <span class="badge bg-warning" data-i18n="status.pending">Pendiente</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center" data-i18n="table.noActivity">No hay actividad
                                            reciente</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions & System -->
        <div class="col-md-4">
            <!-- Quick Actions -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" data-i18n="dashboard.quickActions">Acciones Rápidas</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus-circle me-2"></i><span data-i18n="actions.newUser">Nuevo Usuario</span>
                        </a>
                        <a href="{{ route('documents.create') }}" class="btn btn-outline-success">
                            <i class="bi bi-file-earmark-plus me-2"></i><span data-i18n="actions.uploadDocument">Subir
                                Documento</span>
                        </a>
                        <a href="{{ route('combustible.solicitudes.index') }}" class="btn btn-outline-info">
                            <i class="bi bi-envelope me-2"></i><span data-i18n="actions.viewRequests">Ver Solicitudes</span>
                        </a>
                        <a href="{{ route('admin.database.index') }}" class="btn btn-outline-warning">
                            <i class="bi bi-gear me-2"></i><span data-i18n="nav.configuration">Configuración</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- System Info -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0" data-i18n="dashboard.system">Sistema</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-secondary" data-i18n="dashboard.version">Versión</small>
                        <p class="mb-0 fw-bold">{{ config('app.version', '1.0.0') }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-secondary" data-i18n="dashboard.lastUpdate">Última actualización</small>
                        <p class="mb-0 fw-bold">{{ date('d/m/Y') }}</p>
                    </div>
                    <div>
                        <small class="text-secondary" data-i18n="dashboard.systemStatus">Estado del sistema</small>
                        <p class="mb-0 fw-bold text-success">
                            <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i><span
                                data-i18n="dashboard.operational">Operativo</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection