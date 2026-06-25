@extends('layouts.app')

@section('page-title', 'Reportes Excel')

@section('content')
<div class="container-fluid">
    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0 text-primary"><i class="bi bi-file-earmark-excel me-2"></i><span data-i18n="reports.title">Generador de Reportes desde Excel</span></h5>
        </div>
        <div class="card-body">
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

            <div class="row">
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="bi bi-cloud-arrow-up me-2"></i><span data-i18n="reports.importExcel">Importar Archivo Excel</span></h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('reportes.importar') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <label for="archivo" class="form-label fw-bold" data-i18n="reports.selectFile">Seleccionar archivo Excel</label>
                                    <input type="file" class="form-control @error('archivo') is-invalid @enderror" 
                                           id="archivo" name="archivo" accept=".xlsx,.xls,.csv" required>
                                    @error('archivo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted" data-i18n="reports.formats">Formatos: .xlsx, .xls, .csv (máx. 10MB)</small>
                                </div>
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="tiene_jerarquia" name="tiene_jerarquia" onchange="toggleJerarquia()">
                                        <label class="form-check-label" for="tiene_jerarquia">
                                            <strong data-i18n="reports.hierarchicalHeaders">Este Excel tiene encabezados jerárquicos</strong>
                                        </label>
                                    </div>
                                    <small class="text-muted" data-i18n="reports.hierarchicalHelp">Marca esto si tu Excel tiene múltiples filas de encabezados (ej: celdas combinadas)</small>
                                </div>
                                <div class="mb-3" id="filas_encabezado_container" style="display: none;">
                                    <label for="filas_encabezado" class="form-label" data-i18n="reports.headerRows">Número de filas de encabezado</label>
                                    <input type="number" class="form-control" id="filas_encabezado" name="filas_encabezado" value="2" min="1" max="5">
                                    <small class="text-muted" data-i18n="reports.headerRowsHelp">Indica cuántas filas del Excel son encabezados antes de los datos reales</small>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="bi bi-upload"></i> <span data-i18n="reports.importData">Importar Datos</span>
                                </button>
                            </form>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0"><i class="bi bi-file-earmark-pdf me-2"></i><span data-i18n="reports.generatePdf">Generar PDF</span></h6>
                        </div>
                        <div class="card-body">
                            <p class="mb-3" data-i18n="reports.generatePdfHelp">Genera un PDF con los datos importados en formato de tabla.</p>
                            
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-success" 
                                       onclick="openPdfModal('{{ route('reportes.pdf') }}')" @if($hojas->isEmpty()) disabled @endif>
                                    <i class="bi bi-file-pdf"></i> <span data-i18n="reports.fullPdf">PDF Completo (Todas las hojas)</span>
                                </button>
                            </div>
                            
                            <hr>
                            
                            <form action="{{ route('reportes.limpiar') }}" method="POST" 
                                  onsubmit="return confirm('¿Estás seguro de eliminar todos los datos?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger w-100" 
                                        @if($hojas->isEmpty()) disabled @endif>
                                    <i class="bi bi-trash"></i> <span data-i18n="reports.clearData">Limpiar Datos</span>
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    <div class="card mt-3">
                        <div class="card-header bg-secondary text-white">
                            <h6 class="mb-0"><i class="bi bi-info-circle me-2"></i><span data-i18n="reports.instructions">Instrucciones</span></h6>
                        </div>
                        <div class="card-body small">
                            <ol class="ps-3 mb-0">
                                <li data-i18n="reports.instruction1">Sube tu archivo Excel (.xlsx)</li>
                                <li data-i18n="reports.instruction2">El sistema detectará automáticamente todas las pestañas</li>
                                <li data-i18n="reports.instruction3">Navega por las pestañas para ver los datos</li>
                                <li data-i18n="reports.instruction4">Genera un PDF completo o individual por hoja</li>
                            </ol>
                        </div>
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-info text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-table me-2"></i><span data-i18n="reports.dataPreview">Vista Previa de Datos</span>
                                @if($hojas->count() > 0)
                                    <span class="badge bg-white text-info">{{ $hojas->count() }} <span data-i18n="reports.sheets">Hojas</span></span>
                                @endif
                            </h6>
                        </div>
                        <div class="card-body">
                            @if($hojas->isEmpty())
                                <div class="text-center text-muted py-5">
                                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                    <p class="mt-3" data-i18n="reports.noData">No hay datos importados. Sube un archivo Excel para comenzar.</p>
                                </div>
                            @else
                                <ul class="nav nav-tabs mb-3" id="sheetTabs" role="tablist">
                                    @foreach($hojas as $index => $hoja)
                                        <li class="nav-item" role="presentation">
                                            <button class="nav-link {{ $index === 0 ? 'active' : '' }}" 
                                                    id="tab-{{ $index }}" 
                                                    data-bs-toggle="tab" 
                                                    data-bs-target="#sheet-{{ $index }}" 
                                                    type="button" 
                                                    role="tab">
                                                {{ $hoja }}
                                            </button>
                                        </li>
                                    @endforeach
                                </ul>
                                
                                <div class="tab-content" id="sheetTabsContent">
                                    @foreach($hojas as $index => $hoja)
                                        <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                                             id="sheet-{{ $index }}" 
                                             role="tabpanel">
                                            
                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                <div class="d-flex align-items-center">
                                                    <h6 class="text-muted mb-0 me-3"><span data-i18n="reports.sheet">Hoja</span>: <strong>{{ $hoja }}</strong> ({{ $datosPorHoja[$hoja]->count() }} <span data-i18n="reports.records">registros</span>)</h6>
                                                    <div class="btn-group">
                                                        <button class="btn btn-sm btn-outline-secondary" onclick="openRenameSheetModal('{{ $hoja }}')">
                                                            <i class="bi bi-pencil-square"></i> <span data-i18n="reports.rename">Renombrar</span>
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger" onclick="confirmDeleteSheet('{{ $hoja }}')">
                                                            <i class="bi bi-trash"></i> <span data-i18n="reports.deleteSheet">Eliminar Hoja</span>
                                                        </button>
                                                    </div>
                                                </div>
                                                <button class="btn btn-sm btn-outline-success" 
                                                        onclick="openPdfModal('{{ route('reportes.pdf_hoja', ['hoja' => $hoja]) }}')">
                                                    <i class="bi bi-file-pdf"></i> <span data-i18n="reports.pdfSheet">PDF de esta hoja</span>
                                                </button>
                                            </div>
                                            
                                            <div class="table-responsive" style="max-height: 600px; overflow-y: auto;">
                                                <table class="table table-sm table-hover table-bordered">
                                                    <thead class="table-dark sticky-top">
                                                        @php
                                                            $firstRow = $datosPorHoja[$hoja]->first();
                                                            $estructura = $firstRow->estructura_encabezados ?? [];
                                                            $filasEncabezado = $firstRow->filas_encabezado ?? 1;
                                                            
                                                            // Agrupar estructura por nivel
                                                            $niveles = [];
                                                            if (!empty($estructura)) {
                                                                foreach ($estructura as $item) {
                                                                    $niveles[$item['nivel']][] = $item;
                                                                }
                                                            }
                                                        @endphp
                                                        
                                                        @if($filasEncabezado > 1 && !empty($estructura))
                                                            {{-- Renderizar encabezados jerárquicos --}}
                                                            @foreach($niveles as $nivel => $items)
                                                                <tr>
                                                                    @if($nivel == 0)
                                                                        <th rowspan="{{ $filasEncabezado }}" class="index-col">#</th>
                                                                    @endif
                                                                    @foreach($items as $item)
                                                                        <th colspan="{{ $item['colspan'] ?? 1 }}" rowspan="{{ $item['rowspan'] ?? 1 }}" class="text-center text-uppercase">
                                                                            {{ $item['texto'] }}
                                                                        </th>
                                                                    @endforeach
                                                                </tr>
                                                            @endforeach
                                                        @else
                                                            {{-- Encabezados simples --}}
                                                            <tr>
                                                                <th>#</th>
                                                                @if($firstRow && $firstRow->encabezados)
                                                                    @foreach($firstRow->encabezados as $header)
                                                                        <th class="text-uppercase">{{ str_replace('_', ' ', $header) }}</th>
                                                                    @endforeach
                                                                @endif
                                                                <th data-i18n="common.actions">Acciones</th>
                                                            </tr>
                                                        @endif
                                                    </thead>
                                                    <tbody>
                                                        @foreach($datosPorHoja[$hoja] as $dato)
                                                        <tr id="row-{{ $dato->id }}">
                                                            <td>{{ $loop->iteration }}</td>
                                                            @if($dato->datos)
                                                                @foreach($dato->datos as $colIdx => $valor)
                                                                    <td data-col="{{ $colIdx }}">{{ $valor ?? '---' }}</td>
                                                                @endforeach
                                                            @endif
                                                            <td class="text-nowrap">
                                                                <button class="btn btn-sm btn-outline-primary me-1" onclick="editRow({{ $dato->id }})">
                                                                    <i class="bi bi-pencil"></i>
                                                                </button>
                                                                <button class="btn btn-sm btn-outline-danger" onclick="deleteRow({{ $dato->id }})">
                                                                    <i class="bi bi-trash"></i>
                                                                </button>
                                                            </td>
                                                        </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Flotante para PDF -->
<div class="modal fade" id="pdfModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl" style="height: 90vh;">
        <div class="modal-content h-100">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" data-i18n="reports.pdfPreview">Previsualización de PDF</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0" style="height: calc(90vh - 120px);">
                <iframe id="pdfFrame" style="width: 100%; height: 100%; border: none;"></iframe>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="common.close">Cerrar</button>
                <a id="downloadPdfBtn" href="#" class="btn btn-success" download>
                    <i class="bi bi-download"></i> <span data-i18n="reports.downloadPdf">Descargar PDF</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Renombrar Hoja -->
<div class="modal fade" id="renameSheetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('reportes.renombrar_hoja') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i><span data-i18n="reports.renameSheet">Renombrar Hoja</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="viejo_nombre" id="oldSheetName">
                    <div class="mb-3">
                        <label for="nuevo_nombre" class="form-label"><span data-i18n="reports.newName">Nuevo nombre para</span> <strong id="oldSheetDisplayName"></strong></label>
                        <input type="text" class="form-control" name="nuevo_nombre" id="newSheetNameInput" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="common.cancel">Cancelar</button>
                    <button type="submit" class="btn btn-primary" data-i18n="reports.saveChanges">Guardar Cambios</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* Dark mode table fixes */
    [data-theme="dark"] .table {
        --bs-table-bg: var(--bg-secondary);
        --bs-table-color: var(--text-primary);
        color: var(--text-primary);
    }

    [data-theme="dark"] .table-hover > tbody > tr:hover > * {
        --bs-table-bg-state: var(--bg-primary);
        --bs-table-color-state: var(--text-primary);
        background-color: var(--bg-primary) !important;
        color: var(--text-primary) !important;
    }

    [data-theme="dark"] .table-dark {
        --bs-table-bg: #2c3e50;
        --bs-table-color: #ecf0f1;
        background-color: #2c3e50 !important;
        color: #ecf0f1 !important;
    }

    [data-theme="dark"] .table-dark th {
        background-color: #2c3e50 !important;
        color: #ecf0f1 !important;
        border-color: var(--border-color) !important;
    }

    [data-theme="dark"] .table > :not(caption) > * > * {
        background-color: var(--bg-secondary);
        color: var(--text-primary);
        border-color: var(--border-color);
    }

    [data-theme="dark"] .table-bordered {
        border-color: var(--border-color) !important;
    }

    [data-theme="dark"] .table-bordered > :not(caption) > * > * {
        border-color: var(--border-color) !important;
    }
    
    /* Tabs styling */
    .nav-tabs .nav-link {
        color: var(--text-secondary);
    }
    .nav-tabs .nav-link.active {
        color: var(--primary-color);
        font-weight: bold;
    }
    [data-theme="dark"] .nav-tabs .nav-link.active {
        background-color: var(--bg-secondary);
        border-color: var(--border-color) var(--border-color) var(--bg-secondary);
        color: var(--primary-color);
    }
    [data-theme="dark"] .nav-tabs {
        border-bottom-color: var(--border-color);
    }
    [data-theme="dark"] .nav-tabs .nav-link:hover {
        border-color: var(--border-color);
    }
</style>

<script>
    function toggleJerarquia() {
        const checkbox = document.getElementById('tiene_jerarquia');
        const container = document.getElementById('filas_encabezado_container');
        container.style.display = checkbox.checked ? 'block' : 'none';
    }

    function openPdfModal(url) {
        const iframe = document.getElementById('pdfFrame');
        const modal = document.getElementById('pdfModal');
        const downloadBtn = document.getElementById('downloadPdfBtn');
        
        if (!iframe || !modal) {
            window.i18n?.showAlert('Error: No se encontró el modal', 'error');
            return;
        }
        
        iframe.src = url;
        downloadBtn.href = url;
        
        try {
            const bootstrapModal = new bootstrap.Modal(modal);
            bootstrapModal.show();
        } catch(e) {
            window.i18n?.showAlert('Error al abrir modal: ' + e.message, 'error');
        }
    }

    function openRenameSheetModal(sheetName) {
        document.getElementById('oldSheetName').value = sheetName;
        document.getElementById('oldSheetDisplayName').textContent = sheetName;
        document.getElementById('newSheetNameInput').value = sheetName;
        const modal = new bootstrap.Modal(document.getElementById('renameSheetModal'));
        modal.show();
    }

    function confirmDeleteSheet(sheetName) {
        if (confirm(`¿Estás seguro de eliminar la hoja "${sheetName}" y todos sus datos?`)) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `{{ url('/reportes/eliminar-hoja') }}/${sheetName}`;
            form.innerHTML = `@csrf @method('DELETE')`;
            document.body.appendChild(form);
            form.submit();
        }
    }

    function editRow(id) {
        const row = document.getElementById(`row-${id}`);
        const cells = row.querySelectorAll('td[data-col]');
        
        if (row.classList.contains('editing')) {
            // Save logic
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
            
            cells.forEach(cell => {
                const input = cell.querySelector('input');
                formData.append('col_' + cell.dataset.col, input.value);
            });

            fetch(`{{ url('/reportes/row/update') }}/${id}`, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(res => {
                if (res.success) {
                    cells.forEach(cell => {
                        const input = cell.querySelector('input');
                        cell.textContent = input.value;
                    });
                    row.classList.remove('editing');
                    const btn = row.querySelector('.btn-outline-primary');
                    btn.innerHTML = '<i class="bi bi-pencil"></i>';
                    btn.classList.replace('btn-success', 'btn-outline-primary');
                } else {
                    window.i18n?.showAlert('Error: ' + res.message, 'error');
                }
            });
        } else {
            cells.forEach(cell => {
                const value = cell.textContent.trim() === '---' ? '' : cell.textContent.trim();
                cell.innerHTML = `<input type="text" class="form-control form-control-sm" value="${value}">`;
            });
            row.classList.add('editing');
            const btn = row.querySelector('.btn-outline-primary');
            btn.innerHTML = '<i class="bi bi-check-lg"></i>';
            btn.classList.replace('btn-outline-primary', 'btn-success');
        }
    }

    function deleteRow(id) {
        if (!confirm('¿Estás seguro de eliminar esta fila?')) return;

        fetch(`{{ url('/reportes/row/delete') }}/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(res => {
            if (res.success) {
                document.getElementById(`row-${id}`).remove();
            } else {
                window.i18n?.showAlert('Error: ' + res.message, 'error');
            }
        });
    }
</script>
@endsection
