@extends('layouts.app')

@section('title', 'Gestión de Base de Datos')
@section('page-title', 'Gestión de Base de Datos')

@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Información de la conexión actual --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-hdd-network me-2"></i>Conexión a Base de Datos</h5>
                </div>
                <div class="card-body">
                    @php
                        $conn = config('database.default');
                        $cfg = config("database.connections.$conn");
                        $host = $cfg['host'] ?? 'N/A';
                        $isRemote = !in_array($host, ['127.0.0.1', 'localhost', ''], true);
                        $version = '';
                        try { $version = \Illuminate\Support\Facades\DB::selectOne('SELECT VERSION() AS version')?->version ?? ''; } catch (\Exception) {}
                    @endphp
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Driver:</strong>
                            <span class="badge bg-primary">{{ $conn }}</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Host:</strong>
                            {{ $host }}:{{ $cfg['port'] ?? 'N/A' }}
                            @if($isRemote)
                                <span class="badge bg-warning text-dark">Remoto</span>
                            @else
                                <span class="badge bg-success">Local</span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <strong>Base de Datos:</strong>
                            {{ $cfg['database'] ?? 'N/A' }}
                        </div>
                        <div class="col-md-3">
                            <strong>Usuario:</strong>
                            {{ $cfg['username'] ?? 'N/A' }}
                        </div>
                        @if($version)
                            <div class="col-12 mt-2">
                                <strong>Versión:</strong> {{ $version }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
            <!-- Backup Section -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-cloud-download me-2"></i><span data-i18n="database.backup">Crear
                                Respaldo (Backup)</span></h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.database.backup') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="backupFilename" class="form-label fw-bold">Nombre del Archivo (Opcional)</label>
                                <input type="text" class="form-control @error('filename') is-invalid @enderror"
                                    id="backupFilename" name="filename" placeholder="Ej: mi_backup" pattern="[a-zA-Z0-9_-]+"
                                    maxlength="100">
                                <div class="form-text">Solo letras, números, guiones y guiones bajos. Se agregará
                                    automáticamente la fecha y hora.</div>
                                @error('filename')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Formato de Salida</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="format" id="formatSql"
                                            value="sql" checked>
                                        <label class="form-check-label" for="formatSql">SQL (.sql)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="format" id="formatCsv"
                                            value="csv">
                                        <label class="form-check-label" for="formatCsv">CSV (.zip)</label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">Seleccionar Tablas</label>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" id="selectAll">
                                    <label class="form-check-label" for="selectAll">Seleccionar Todas</label>
                                </div>
                                <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                                    @foreach($tables as $table)
                                        <div class="form-check">
                                            <input class="form-check-input table-checkbox" type="checkbox" name="tables[]"
                                                value="{{ $table }}" id="table_{{ $table }}">
                                            <label class="form-check-label" for="table_{{ $table }}">
                                                {{ $table }}
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-save me-2"></i><span data-i18n="database.downloadBackup">Generar
                                    Respaldo</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Restore Section -->
            <div class="col-md-6 mb-4">
                <div class="card h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="bi bi-cloud-upload me-2"></i><span data-i18n="database.restore">Restaurar
                                Base de Datos</span></h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Archivo</th>
                                        <th data-i18n="common.date">Fecha</th>
                                        <th>Tamaño</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($backups as $backup)
                                        <tr>
                                            <td>{{ $backup['name'] }}</td>
                                            <td>{{ date('d/m/Y H:i', $backup['date']) }}</td>
                                            <td>{{ number_format($backup['size'] / 1024, 2) }} KB</td>
                                            <td>
                                                <form action="{{ route('admin.database.restore') }}" method="POST"
                                                    onsubmit="return confirm('¿Estás seguro de restaurar este backup? Esto sobrescribirá los datos actuales.');">
                                                    @csrf
                                                    <input type="hidden" name="backup_file" value="{{ $backup['name'] }}">
                                                    <button type="submit" class="btn btn-sm btn-warning">
                                                        <i class="bi bi-arrow-counterclockwise"></i> <span
                                                            data-i18n="actions.restore">Restaurar</span>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center">No hay backups disponibles</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reset Section -->
        <div class="row">
            <div class="col-12">
                <div class="card border-danger">
                    <div class="card-header bg-danger text-white">
                        <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Zona de Peligro</h5>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title text-danger">Eliminar todos los registros</h5>
                        <p class="card-text">
                            Esta acción eliminará <strong>TODOS</strong> los registros de la base de datos, excepto:
                        <ul>
                            <li>Cuenta de Administrador ({{ config('app.admin_email') }})</li>
                            <li>Usuario de Prueba ({{ config('app.test_user_email') }})</li>
                        </ul>
                        <span class="text-danger fw-bold">Esta acción no se puede deshacer.</span>
                        </p>
                        <form action="{{ route('admin.database.reset') }}" method="POST"
                            onsubmit="return confirm('¡ADVERTENCIA! ¿Estás COMPLETAMENTE SEGURO? Se eliminarán todos los datos.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-2"></i>Eliminar Todo
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('selectAll').addEventListener('change', function () {
            const checkboxes = document.querySelectorAll('.table-checkbox');
            checkboxes.forEach(cb => cb.checked = this.checked);
        });
    </script>
@endsection