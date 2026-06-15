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
                    <h5 class="mb-0"><i class="bi bi-hdd-network me-2"></i><span data-i18n="database.currentConnection">Conexión Actual</span></h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <strong data-i18n="database.driver">Driver:</strong>
                            <span class="badge bg-primary">{{ $dbInfo['driver'] }}</span>
                        </div>
                        <div class="col-md-3">
                            <strong data-i18n="database.host">Host:</strong>
                            {{ $dbInfo['host'] }}:{{ $dbInfo['port'] }}
                            @if($dbInfo['is_remote'])
                                <span class="badge bg-warning text-dark" data-i18n="database.remote">Remoto</span>
                            @else
                                <span class="badge bg-success" data-i18n="database.local">Local</span>
                            @endif
                        </div>
                        <div class="col-md-3">
                            <strong data-i18n="database.dbName">Base de Datos:</strong>
                            {{ $dbInfo['database'] }}
                        </div>
                        <div class="col-md-3">
                            <strong data-i18n="database.username">Usuario:</strong>
                            {{ $dbInfo['username'] }}
                        </div>
                        @if($dbInfo['version'])
                            <div class="col-12 mt-2">
                                <strong data-i18n="database.serverVersion">Versión del Servidor:</strong>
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
                    <h5 class="mb-0"><i class="bi bi-search me-2"></i><span data-i18n="dbAnalyzer.scanBackupFiles">Rastrear Archivos de Respaldo</span></h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.database.analyzer.scan') }}" class="row g-3 align-items-end">
                        @csrf
                        <div class="col-md-8">
                            <label for="path" class="form-label" data-i18n="dbAnalyzer.customPath">Ruta Personalizada (opcional)</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="path" name="path"
                                    placeholder="" data-i18n-placeholder="dbAnalyzer.pathPlaceholder"
                                    value="{{ $selectedPath ?? '' }}">
                                <button type="button" class="btn btn-outline-secondary" id="btnBrowse" title="" data-i18n-title="dbAnalyzer.browse">
                                    <i class="bi bi-folder2-open"></i>
                                </button>
                            </div>
                            <div class="form-text" data-i18n="dbAnalyzer.pathHelp">Deja vacío para buscar en los respaldos del sistema.</div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-secondary w-100">
                                <i class="bi bi-search me-2"></i><span data-i18n="dbAnalyzer.scanFiles">Rastrear Archivos</span>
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
                        <h5 class="mb-0"><i class="bi bi-file-earmark-bar-graph me-2"></i><span data-i18n="dbAnalyzer.analysis">Análisis:</span> {{ $analysis['file_name'] }}</h5>
                        <div>
                            <span class="badge bg-body-secondary text-dark-emphasis me-2">{{ strtoupper($analysis['extension']) }}</span>
                            <span class="badge bg-body-secondary text-dark-emphasis">{{ $analysis['file_size'] }}</span>
                            <a href="{{ route('admin.database.analyzer') }}" class="btn btn-sm btn-outline-light ms-2" title="" data-i18n-title="dbAnalyzer.clearAnalysis">
                                <i class="bi bi-x-lg"></i>
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row mb-3 g-2">
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center bg-body-tertiary">
                                    <h3 class="mb-0 text-primary">{{ $analysis['total_tables'] }}</h3>
                                    <small class="text-body-secondary" data-i18n="dbAnalyzer.tables">Tablas</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center bg-body-tertiary">
                                    <h3 class="mb-0 text-success">{{ $analysis['total_rows'] }}</h3>
                                    <small class="text-body-secondary" data-i18n="dbAnalyzer.records">Registros</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center bg-body-tertiary">
                                    <h3 class="mb-0 text-info">{{ $analysis['total_lines'] }}</h3>
                                    <small class="text-body-secondary" data-i18n="dbAnalyzer.lines">Líneas</small>
                                </div>
                            </div>
                        </div>

                        @foreach($analysis['tables'] as $table)
                            <div class="card mb-3">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <strong><i class="bi bi-table me-2"></i>{{ $table['name'] }}</strong>
                                    <span class="badge bg-primary"><span data-i18n="dbAnalyzer.records">registros</span>: {{ $table['row_count'] }}</span>
                                </div>
                                <div class="card-body">
                                    @if($table['create_sql'])
                                        <div class="mb-3">
                                            <label class="form-label fw-bold" data-i18n="dbAnalyzer.structure">Estructura (CREATE TABLE):</label>
                                            <pre class="bg-dark text-light p-3 rounded"
                                                style="max-height: 200px; overflow-y: auto; font-size: 0.8rem;"><code>{{ $table['create_sql'] }}</code></pre>
                                        </div>
                                    @endif

                                    @if(!empty($table['columns']))
                                        <div class="mb-2">
                                            <label class="form-label fw-bold"><span data-i18n="dbAnalyzer.columns">Columnas</span> ({{ count($table['columns']) }}):</label>
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($table['columns'] as $col)
                                                    <span class="badge bg-secondary">{{ $col }}</span>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif

                                    @if(!empty($table['sample_data']))
                                        <div class="mt-2">
                                            <label class="form-label fw-bold" data-i18n="dbAnalyzer.sampleData">Datos de muestra:</label>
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
                        <h5 class="mb-0"><i class="bi bi-files me-2"></i><span data-i18n="dbAnalyzer.filesFound">Archivos Encontrados</span> ({{ count($files) }})</h5>
                        <a href="{{ route('admin.database.analyzer') }}" class="btn btn-sm btn-outline-light" title="" data-i18n-title="dbAnalyzer.clearSearch">
                            <i class="bi bi-x-lg"></i> <span data-i18n="dbAnalyzer.clear">Limpiar</span>
                        </a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th data-i18n="dbAnalyzer.file">Archivo</th>
                                        <th data-i18n="dbAnalyzer.size">Tamaño</th>
                                        <th data-i18n="dbAnalyzer.date">Fecha</th>
                                        <th data-i18n="dbAnalyzer.origin">Origen</th>
                                        <th data-i18n="dbAnalyzer.action">Acción</th>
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
                                                    <span class="badge bg-info" data-i18n="dbAnalyzer.system">Sistema</span>
                                                @else
                                                    <span class="badge bg-warning text-dark" data-i18n="dbAnalyzer.custom">Personalizado</span>
                                                @endif
                                            </td>
                                            <td>
                                                <form method="POST" action="{{ route('admin.database.analyzer.analyze') }}" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="file_path" value="{{ $file['path'] }}">
                                                    <input type="hidden" name="source" value="{{ $file['source'] }}">
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="bi bi-graph-up"></i> <span data-i18n="dbAnalyzer.analyze">Analizar</span>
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
                    <i class="bi bi-exclamation-triangle me-2"></i><span data-i18n="dbAnalyzer.noFilesFound">No se encontraron archivos SQL o CSV en la ruta especificada.</span>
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
                <h5 class="modal-title"><i class="bi bi-folder2-open me-2"></i><span data-i18n="dbAnalyzer.fileBrowser">Explorador de Archivos</span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <nav aria-label="breadcrumb" class="mb-3">
                    <ol class="breadcrumb mb-0" id="browserBreadcrumb">
                        <li class="breadcrumb-item"><a href="#" data-path="" data-i18n="dbAnalyzer.root">Raíz</a></li>
                    </ol>
                </nav>
                <div class="mb-3">
                    <label class="form-label fw-bold" data-i18n="dbAnalyzer.currentPath">Ruta actual:</label>
                    <input type="text" class="form-control font-monospace" id="browserCurrentPath" readonly>
                </div>
                <div class="table-responsive border rounded" style="max-height: 400px;">
                    <table class="table table-hover mb-0" id="browserTable">
                        <thead class="table-dark">
                            <tr>
                                <th data-i18n="dbAnalyzer.name">Nombre</th>
                                <th data-i18n="dbAnalyzer.type">Tipo</th>
                                <th data-i18n="dbAnalyzer.size">Tamaño</th>
                            </tr>
                        </thead>
                        <tbody id="browserBody">
                            <tr>
                                <td colspan="3" class="text-center text-body-secondary py-4">
                                    <div class="spinner-border spinner-border-sm me-2" role="status"></div>
                                    <span data-i18n="dbAnalyzer.loading">Cargando...</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><span data-i18n="dbAnalyzer.cancel">Cancelar</span></button>
                <button type="button" class="btn btn-primary" id="btnSelectPath">
                    <i class="bi bi-check-lg me-1"></i><span data-i18n="dbAnalyzer.selectPath">Seleccionar Ruta</span>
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
        browserBody.innerHTML = '<tr><td colspan="3" class="text-center text-body-secondary py-4"><div class="spinner-border spinner-border-sm me-2" role="status"></div>' + i18n.t('dbAnalyzer.loading') + '</td></tr>';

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
                var html = '<li class="breadcrumb-item"><a href="#" data-path="">' + i18n.t('dbAnalyzer.root') + '</a></li>';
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
                    browserBody.innerHTML = '<tr><td colspan="3" class="text-center text-body-secondary py-4">' + i18n.t('dbAnalyzer.noFilesHere') + '</td></tr>';
                    return;
                }

                var rows = '';
                data.entries.forEach(function (entry) {
                    var icon = entry.type === 'dir' ? 'folder' : 'file-earmark-code';
                    var typeLabel = entry.type === 'dir' ? i18n.t('dbAnalyzer.folder') : i18n.t('dbAnalyzer.file');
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
                            btnSelectPath.textContent = i18n.t('dbAnalyzer.openFolder');
                        } else {
                            btnSelectPath.textContent = i18n.t('dbAnalyzer.selectFile');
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
                browserBody.innerHTML = '<tr><td colspan="3" class="text-danger text-center py-4">' + i18n.t('dbAnalyzer.serverError') + '</td></tr>';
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