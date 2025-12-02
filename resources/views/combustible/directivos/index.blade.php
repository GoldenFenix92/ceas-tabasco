@extends('layouts.app')

@section('title', 'Gestión de Personal')
@section('page-title', 'Gestión de Directivos y Choferes')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 data-i18n="nav.staffManagement">Gestión de Personal</h4>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Directivos Section -->
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0" data-i18n="fuel.executives">Directivos</h5>
            <div class="d-flex gap-2">
                <input type="text" id="searchDirectivos" class="form-control form-control-sm"
                    placeholder="Buscar directivos..." style="width: 250px;">
                <a href="{{ route('combustible.directivos.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> <span data-i18n="fuel.newExecutive">Nuevo</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($directivos->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaDirectivos">
                        <thead>
                            <tr>
                                <th data-i18n="fields.firstName">Nombres</th>
                                <th data-i18n="fields.lastName">Apellidos</th>
                                <th data-i18n="fields.position">Cargo</th>
                                <th data-i18n="fields.unit">Unidad</th>
                                <th data-i18n="fields.createdAt">Fecha Creación</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($directivos as $directivo)
                                <tr>
                                    <td>{{ $directivo->nombres }}</td>
                                    <td>{{ $directivo->apellidos }}</td>
                                    <td>{{ $directivo->cargo }}</td>
                                    <td>{{ $directivo->unidad ?? 'N/A' }}</td>
                                    <td>{{ $directivo->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('combustible.directivos.edit', $directivo->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('combustible.directivos.destroy', $directivo->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar este directivo?');">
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
                <p class="text-muted mb-0" data-i18n="fuel.noExecutives">No hay directivos registrados.</p>
            @endif
        </div>
    </div>

    <!-- Choferes Section -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0" data-i18n="fuel.drivers">Choferes</h5>
            <div class="d-flex gap-2">
                <input type="text" id="searchChoferes" class="form-control form-control-sm" placeholder="Buscar choferes..."
                    style="width: 250px;">
                <a href="{{ route('combustible.choferes.create') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-circle"></i> <span data-i18n="fuel.newDriver">Nuevo</span>
                </a>
            </div>
        </div>
        <div class="card-body">
            @if($choferes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaChoferes">
                        <thead>
                            <tr>
                                <th data-i18n="fields.firstName">Nombres</th>
                                <th data-i18n="fields.lastName">Apellidos</th>
                                <th data-i18n="fields.position">Cargo</th>
                                <th data-i18n="fields.unit">Unidad</th>
                                <th data-i18n="fields.createdAt">Fecha Creación</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($choferes as $chofer)
                                <tr>
                                    <td>{{ $chofer->nombres }}</td>
                                    <td>{{ $chofer->apellidos }}</td>
                                    <td>{{ $chofer->cargo }}</td>
                                    <td>{{ $chofer->unidad ?? 'N/A' }}</td>
                                    <td>{{ $chofer->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('combustible.choferes.edit', $chofer->id) }}"
                                            class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('combustible.choferes.destroy', $chofer->id) }}" method="POST"
                                            class="d-inline" onsubmit="return confirm('¿Está seguro de eliminar este chofer?');">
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
                <p class="text-muted mb-0" data-i18n="fuel.noDrivers">No hay choferes registrados.</p>
            @endif
        </div>
    </div>

    <script>
        // Search functionality for Directivos
        document.getElementById('searchDirectivos').addEventListener('keyup', function () {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('tablaDirectivos');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });

        // Search functionality for Choferes
        document.getElementById('searchChoferes').addEventListener('keyup', function () {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('tablaChoferes');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });
    </script>
@endsection