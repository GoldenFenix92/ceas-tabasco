@extends('layouts.app')

@section('title', 'Áreas Solicitantes')
@section('page-title', 'Gestión de Áreas Solicitantes')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 data-i18n="fuel.areas">Áreas Solicitantes</h4>
                <div class="d-flex gap-2">
                    <input type="text" id="searchAreas" class="form-control form-control-sm" placeholder="Buscar áreas..."
                        style="width: 250px;">
                    <a href="{{ route('combustible.areas-solicitantes.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> <span data-i18n="fuel.newArea">Nueva Área</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($areas->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaAreas">
                        <thead>
                            <tr>
                                <th data-i18n="common.name">Nombre</th>
                                <th data-i18n="common.status">Estado</th>
                                <th>Fecha Creación</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($areas as $area)
                                <tr>
                                    <td>{{ $area->nombre }}</td>
                                    <td>
                                        @if($area->activo)
                                            <span class="badge bg-success" data-i18n="status.active">Activo</span>
                                        @else
                                            <span class="badge bg-secondary" data-i18n="status.inactive">Inactivo</span>
                                        @endif
                                    </td>
                                    <td>{{ $area->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('combustible.areas-solicitantes.edit', $area->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        @if($area->activo)
                                            <form action="{{ route('combustible.areas-solicitantes.destroy', $area->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('¿Está seguro de desactivar esta área?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-warning" title="Desactivar">
                                                    <i class="bi bi-toggle-off"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0" data-i18n="fuel.noAreas">No hay áreas solicitantes registradas.</p>
            @endif
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchAreas').addEventListener('keyup', function () {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('tablaAreas');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });
    </script>
@endsection