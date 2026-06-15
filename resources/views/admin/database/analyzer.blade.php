@extends('layouts.app')

@section('title', 'Analizador de Base de Datos')
@section('page-title', 'Analizador de Base de Datos')

@section('content')
<div class="container-fluid">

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

    {{-- Información de la conexión actual --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-hdd-network me-2"></i>Conexión Actual</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong>Driver:</strong>
                            <span class="badge bg-primary">{{ $dbInfo['driver'] }}</span>
                        </div>
                        <div class="col-md-3">
                            <strong>Host:</strong>
                            {{ $dbInfo['host'] }}:{{ $dbInfo['port'] }}
                            @if($dbInfo['is_remote'])
                                <span class="badge bg-warning text-dark">Remoto</span>
                            @else
                                <span class="badge bg-success">Local</span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <strong>Base de Datos:</strong>
                            {{ $dbInfo['database'] }}
                        </div>
                        <div class="col-md-3">
                            <strong>Usuario:</strong>
                            {{ $dbInfo['username'] }}
                        </div>
                        @if($dbInfo['version'])
                            <div class="col-12 mt-2">
                                <strong>Versión del Servidor:</strong>
                                {{ $dbInfo['version'] }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Buscador de archivos --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="bi bi-search me-2"></i>Rastrear Archivos de Respaldo</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.database.analyzer.scan') }}" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-8">
                            <label for="path" class="form-label">Ruta Personalizada (opcional)</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="path" name="path"
                                    placeholder="Ej: C:\respaldos\ o /home/user/backups/"
                                    value="{{ $selectedPath ?? '' }}">
                                <button type="button" class="btn btn-outline-secondary" id="btnBrowse" title="Examinar">
                                    <i class="bi bi-folder2-open"></i>
                                </button>
                            </div>
                            <div class="form-text">Deja vacío para buscar en los respaldos del sistema.</div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-secondary w-100">
                                <i class="bi bi-search me-2"></i>Rastrear Archivos
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Resultados del análisis --}}
    @if(isset($analysis))
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-primary">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-file-earmark-bar-graph me-2"></i>Análisis: {{ $analysis['file_name'] }}</h5>
                        <div>
                            <span class="badge bg-body-secondary text-dark-emphasis me-2">{{ strtoupper($analysis['extension']) }}</span>
                            <span class="badge bg-body-secondary text-dark-emphasis">{{ $analysis['file_size'] }}</span>
                            <a href="{{ route('admin.database.analyzer') }}" class="btn btn-sm btn-outline-light ms-2" title="Limpiar análisis">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3 g-2">
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center bg-body-tertiary">
                                    <h3 class="mb-0 text-primary">{{ $analysis['total_tables'] }}</h3>
                                    <small class="text-body-secondary">Tablas</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center bg-body-tertiary">
                                    <h3 class="mb-0 text-success">{{ $analysis['total_rows'] }}</h3>
                                    <small class="text-body-secondary">Registros</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center bg-body-tertiary">
                                    <h3 class="mb-0 text-info">{{ $analysis['total_lines'] }}</h3>
                                    <small class="text-body-secondary">Líneas</small>
                                </div>
                            </div>
                        </div>

                        @foreach($analysis['tables'] as $table)
                            <div class="card mb-3">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <strong><i class="bi bi-table me-2"></i>{{ $table['name'] }}</strong>
                                    <span class="badge bg-primary">{{ $table['row_count'] }} registros</span>
                                </div>
                                <div class="card-body">
                                    @if($table['create_sql'])
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Estructura (CREATE TABLE):</label>
                                            <pre class="bg-dark text-light p-3 rounded"
                                                style="max-height: 200px; overflow-y: auto; font-size: 0.8rem;"><code>{{ $table['create_sql'] }}</code></pre>
                                        </div>
                                    @endif

                                    @if(!empty($table['columns']))
                                        <div class="mb-2">
                                            <label class="form-label fw-bold">Columnas ({{ count($table['columns']) }}):</label>
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($table['columns'] as $col)
                                                    <span class="badge bg-secondary">{{ $col }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if(!empty($table['sample_data']))
                                        <div class="mt-2">
                                            <label class="form-label fw-bold">Datos de muestra:</label>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered table-striped">
                                                    <thead class="table-dark">
                                                        <tr>
                                                            @foreach($analysis['headers'] ?? $table['columns'] as $header)
                                                                <th>{{ $header }}</th>
                                                            @endforeach
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        @foreach($table['sample_data'] as $row)
                                                            <tr>
                                                                @foreach($row as $cell)
                                                                    <td>{{ $cell }}</td>
                                                                @endforeach
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- Lista de archivos encontrados --}}
    @if(isset($files) && count($files) > 0)
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="bi bi-files me-2"></i>Archivos Encontrados ({{ count($files) }})</h5>
                        <a href="{{ route('admin.database.analyzer') }}" class="btn btn-sm btn-outline-light" title="Limpiar búsqueda">
                            <i class="bi bi-x-lg"></i> Limpiar
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Archivo</th>
                                        <th>Tamaño</th>
                                        <th>Fecha</th>
                                        <th>Origen</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($files as $file)
                                        <tr>
                                            <td>
                                                <i class="bi bi-file-earmark-{{ $file['source'] === 'storage' ? 'zip' : 'code' }} me-2"></i>
                                                {{ $file['name'] }}
                                            </td>
                                            <td>{{ $file['size'] > 1024 ? round($file['size'] / 1024, 2) . ' KB' : $file['size'] . ' B' }}</td>
                                            <td>{{ $file['date'] }}</td>
                                            <td>
                                                @if($file['source'] === 'storage')
                                                    <span class="badge bg-info">Sistema</span>
                                                @else
                                                    <span class="badge bg-warning text-dark">Personalizado</span>
                                                @endif
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.database.analyzer.analyze') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="file_path" value="{{ $file['path'] }}">
                                                    <input type="hidden" name="source" value="{{ $file['source'] }}">
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-graph-up"></i> Analizar
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @elseif(isset($files))
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-2"></i>No se encontraron archivos SQL o CSV en la ruta especificada.
                </div>
            </div>
        </div>
    @endif

</div>

{{-- Modal Explorador de Archivos --}}
<div class="modal fade" id="browserModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-secondary text-white">
                <h5 class="modal-title"><i class="bi bi-folder2-open me-2"></i>Explorador de Archivos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0" id="browserBreadcrumb">
                        <li class="breadcrumb-item"><a href="#" data-path="">Raíz</a></li>
                    </ol>
                </nav>
                <div class="mb-3">
                    <label class="form-label fw-bold">Ruta actual:</label>
                    <input type="text" class="form-control font-monospace" id="browserCurrentPath" readonly>
                </div>
                <div class="table-responsive border rounded" style="max-height: 400px;">
                    <table class="table table-hover mb-0" id="browserTable">
                        <thead class="table-dark">
                            <tr>
                                <th>Nombre</th>
                                <th>Tipo</th>
                                <th>Tamaño</th>
                            </tr>
                        </thead>
                        <tbody id="browserBody">
                            <tr>
                                <td colspan="3" class="text-center text-body-secondary py-4">
                                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                    Cargando...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSelectPath">
                    <i class="bi bi-check-lg me-1"></i>Seleccionar Ruta
                </button>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const btnBrowse = document.getElementById('btnBrowse');
    const pathInput = document.getElementById('path');
    const browserModal = new bootstrap.Modal(document.getElementById('browserModal'));
    const browserBody = document.getElementById('browserBody');
    const browserCurrentPath = document.getElementById('browserCurrentPath');
    const browserBreadcrumb = document.getElementById('browserBreadcrumb');
    const btnSelectPath = document.getElementById('btnSelectPath');

    let selectedPath = '';

    btnBrowse.addEventListener('click', function () {
        selectedPath = '';
        browserCurrentPath.value = '';
        loadPath(pathInput.value || '');
        browserModal.show();
    });

    function loadPath(dirPath) {
        browserBody.innerHTML = '<tr><td colspan="3" class="text-center text-body-secondary py-4"><div class="spinner-border spinner-border-sm me-2" role="status"></div>Cargando...</td></tr>';

        const params = new URLSearchParams();
        if (dirPath) params.set('path', dirPath);

        fetch('{{ route("admin.database.analyzer.browse") }}?' + params.toString())
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.error) {
                    browserBody.innerHTML = '<tr><td colspan="3" class="text-danger text-center py-4">' + data.error + '</td></tr>';
                    return;
                }

                browserCurrentPath.value = data.current;

                // Breadcrumb
                var crumbs = data.current ? data.current.split(/[\\\/]/).filter(Boolean) : [];
                var html = '<li class="breadcrumb-item"><a href="#" data-path="">Raíz</a></li>';
                var cumPath = '';
                crumbs.forEach(function (part) {
                    cumPath += part + '\\';
                    html += '<li class="breadcrumb-item"><a href="#" data-path="' + cumPath + '">' + part + '</a></li>';
                });
                if (data.current) {
                    html += '<li class="breadcrumb-item active">' + crumbs.pop() + '</li>';
                }
                browserBreadcrumb.innerHTML = html;

                // Files and folders
                if (!data.entries || data.entries.length === 0) {
                    browserBody.innerHTML = '<tr><td colspan="3" class="text-center text-body-secondary py-4">No hay archivos SQL/CSV en esta ubicación.</td></tr>';
                    return;
                }

                var rows = '';
                data.entries.forEach(function (entry) {
                    var icon = entry.type === 'dir' ? 'folder' : 'file-earmark-code';
                    var typeLabel = entry.type === 'dir' ? 'Carpeta' : 'Archivo';
                    var sizeStr = '';
                    if (entry.size !== undefined) {
                        sizeStr = entry.size > 1024 ? (entry.size / 1024).toFixed(2) + ' KB' : entry.size + ' B';
                    }
                    rows += '<tr class="browser-row" data-path="' + entry.path + '" data-type="' + entry.type + '">';
                    rows += '<td><i class="bi bi-' + icon + ' me-2 text-' + (entry.type === 'dir' ? 'warning' : 'info') + '"></i>' + entry.name + '</td>';
                    rows += '<td>' + typeLabel + '</td>';
                    rows += '<td>' + sizeStr + '</td>';
                    rows += '</tr>';
                });
                browserBody.innerHTML = rows;

                // Click on row
                document.querySelectorAll('.browser-row').forEach(function (row) {
                    row.addEventListener('click', function () {
                        document.querySelectorAll('.browser-row').forEach(function (r) { r.classList.remove('table-active'); });
                        this.classList.add('table-active');
                        selectedPath = this.dataset.path;
                        if (this.dataset.type === 'dir') {
                            btnSelectPath.textContent = 'Abrir Carpeta';
                        } else {
                            btnSelectPath.textContent = 'Seleccionar Archivo';
                        }
                    });
                    row.addEventListener('dblclick', function () {
                        if (this.dataset.type === 'dir') {
                            loadPath(this.dataset.path);
                        }
                    });
                });

                // Breadcrumb clicks
                document.querySelectorAll('#browserBreadcrumb a').forEach(function (a) {
                    a.addEventListener('click', function (e) {
                        e.preventDefault();
                        loadPath(this.dataset.path);
                    });
                });
            })
            .catch(function () {
                browserBody.innerHTML = '<tr><td colspan="3" class="text-danger text-center py-4">Error al conectar con el servidor.</td></tr>';
            });
    }

    btnSelectPath.addEventListener('click', function () {
        if (selectedPath) {
            // If it's a directory, enter it; if file, select its parent dir
            var row = document.querySelector('.browser-row.table-active');
            if (row && row.dataset.type === 'dir') {
                loadPath(selectedPath);
                return;
            }
            // For a file, set the parent directory as path
            var dirPath = selectedPath.substring(0, selectedPath.lastIndexOf('\\'));
            if (dirPath === selectedPath) {
                dirPath = selectedPath.substring(0, selectedPath.lastIndexOf('/'));
            }
            pathInput.value = dirPath || selectedPath;
            browserModal.hide();
        }
    });
});
</script>
@endsection