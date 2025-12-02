@extends('layouts.app')

@section('title', 'Gestión de Usuarios')
@section('page-title', 'Gestión de Usuarios')

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0" data-i18n="users.userList">Lista de Usuarios</h5>
            <span class="badge bg-primary"><span data-i18n="users.totalUsers">Total</span>: {{ $users->total() }}</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th data-i18n="common.name">Nombre</th>
                            <th data-i18n="common.email">Correo Electrónico</th>
                            <th data-i18n="common.status">Estado</th>
                            <th data-i18n="table.date">Fecha de Registro</th>
                            <th data-i18n="common.actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->id }}</td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    @if($user->enabled)
                                        <span class="badge bg-success" data-i18n="status.enabled">Habilitado</span>
                                    @else
                                        <span class="badge bg-warning" data-i18n="status.disabled">Deshabilitado</span>
                                    @endif
                                </td>
                                <td>{{ $user->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($user->email !== 'admin@submsap.com')
                                        <form method="POST" action="{{ route('admin.users.toggle', $user) }}" class="d-inline">
                                            @csrf
                                            @if($user->enabled)
                                                <button type="submit" class="btn btn-sm btn-warning"
                                                    onclick="return confirm('¿Estás seguro de deshabilitar este usuario?')">
                                                    <i class="bi bi-x-circle"></i> <span data-i18n="actions.disable">Deshabilitar</span>
                                                </button>
                                            @else
                                                <button type="submit" class="btn btn-sm btn-success">
                                                    <i class="bi bi-check-circle"></i> <span data-i18n="actions.enable">Habilitar</span>
                                                </button>
                                            @endif
                                        </form>
                                    @else
                                        <span class="badge bg-info">Administrador</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center" data-i18n="table.noData">No hay usuarios registrados</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-secondary" data-i18n="users.enabledUsers">Usuarios Habilitados</h6>
                    <h3 class="mb-0">{{ $users->where('enabled', true)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-secondary" data-i18n="users.disabledUsers">Usuarios Deshabilitados</h6>
                    <h3 class="mb-0">{{ $users->where('enabled', false)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h6 class="text-secondary" data-i18n="users.totalUsers">Total de Usuarios</h6>
                    <h3 class="mb-0">{{ $users->total() }}</h3>
                </div>
            </div>
        </div>
    </div>
@endsection