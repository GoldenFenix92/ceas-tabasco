@extends('layouts.app')

@section('title', 'Gestión de Unidades')
@section('page-title', 'Gestión de Unidades')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 data-i18n="fuel.units">Gestión de Unidades (Vehículos)</h4>
                <div class="d-flex gap-2">
                    <input type="text" id="searchUnidades" class="form-control form-control-sm"
                        placeholder="Buscar unidades..." style="width: 250px;">
                    <a href="{{ route('combustible.unidades.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> <span data-i18n="fuel.newUnit">Nueva Unidad</span>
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
            @if($unidades->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaUnidades">
                        <thead>
                            <tr>
                                <th data-i18n="fields.inventory">Inventario</th>
                                <th data-i18n="fields.plate">Placa</th>
                                <th data-i18n="fuel.brand">Marca</th>
                                <th data-i18n="fuel.model">Modelo</th>
                                <th data-i18n="fields.serial">Serie</th>
                                <th data-i18n="fields.assignedDriver">Chofer Asignado</th>
                                <th data-i18n="fields.createdAt">Fecha Creación</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($unidades as $unidad)
                                <tr>
                                    <td><strong>{{ $unidad->inventario }}</strong></td>
                                    <td>{{ $unidad->placa ?? 'N/A' }}</td>
                                    <td>{{ $unidad->marca }}</td>
                                    <td>{{ $unidad->modelo }}</td>
                                    <td>{{ $unidad->serie ?? 'N/A' }}</td>
                                    <td>{{ $unidad->chofer ? $unidad->chofer->nombre_completo : 'Sin asignar' }}</td>
                                    <td>{{ $unidad->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('combustible.unidades.edit', $unidad->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('combustible.unidades.destroy', $unidad->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar esta unidad?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0" data-i18n="fuel.noUnits">No hay unidades registradas.</p>
            @endif
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchUnidades').addEventListener('keyup', function () {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('tablaUnidades');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });
    </script>
@endsection