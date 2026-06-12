@extends('layouts.app')

@section('page-title', 'Reporte de Fallos')

@section('content')
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold text-primary"><i class="bi bi-exclamation-triangle"></i> <span
                    data-i18n="reports.title">Reporte de Fallos</span></h2>
            <a href="{{ route('import.index') }}" class="btn btn-success">
                <i class="bi bi-plus-lg"></i> <span data-i18n="reports.generateNewTable">Generar Nueva Tabla</span>
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(empty($tables))
            <div class="alert alert-info text-center py-5">
                <h4><i class="bi bi-info-circle"></i> <span data-i18n="reports.noReportsGenerated">No hay reportes
                        generados</span></h4>
                <p class="mb-3" data-i18n="reports.noTablesCreated">Aún no has creado ninguna tabla de reporte.</p>
                <a href="{{ route('import.index') }}" class="btn btn-primary" data-i18n="reports.createFirstReport">Crear mi
                    primer reporte</a>
            </div>
        @else
            <div class="row">
                @foreach($tables as $table)
                    <div class="col-md-4 mb-4">
                        <div class="card h-100 shadow-sm border-0 hover-shadow transition">
                            <div class="card-body text-center">
                                <div class="mb-3">
                                    <i class="bi bi-table text-primary" style="font-size: 3rem;"></i>
                                </div>
                                <div class="d-flex justify-content-center align-items-center mb-2">
                                    <h5 class="card-title fw-bold text-truncate mb-0 me-2" title="{{ $table }}">{{ $table }}</h5>
                                    <button class="btn btn-sm btn-link p-0 text-secondary"
                                        onclick="openRenameModal('{{ $table }}')">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                </div>
                                <p class="card-text text-muted small" data-i18n="reports.tableGenerated">Tabla generada</p>

                                <div class="d-grid gap-2">
                                    <button class="btn btn-outline-primary" onclick="openTableModal('{{ $table }}')">
                                        <i class="bi bi-eye"></i> <span data-i18n="reports.viewTable">Ver Tabla</span>
                                    </button>
                                    <button class="btn btn-outline-secondary"
                                        onclick="openPdfModal('{{ route('reports.pdf', ['table' => $table]) }}', '{{ $table }}')">
                                        <i class="bi bi-file-earmark-pdf"></i> <span data-i18n="reports.previewPDF">Previsualizar
                                            PDF</span>
                                    </button>
                                    <form action="{{ route('import.destroy') }}" method="POST"
                                        onsubmit="return confirm('¿Eliminar reporte {{ $table }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="table_name" value="{{ $table }}">
                                        <button type="submit" class="btn btn-outline-danger w-100">
                                            <i class="bi bi-trash"></i> <span data-i18n="actions.delete">Eliminar</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <!-- Modal Flotante para Tabla -->
    <div class="modal fade" id="tableModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title" id="modalTitle" data-i18n="reports.reportDetails">Detalles del Reporte</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body" id="modalBody">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Cargando...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                        data-i18n="actions.close">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Flotante para PDF -->
    <div class="modal fade" id="pdfModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl" style="height: 90vh;">
            <div class="modal-content h-100">
                <div class="modal-header bg-secondary text-white">
                    <h5 class="modal-title" id="pdfModalTitle" data-i18n="reports.pdfPreview">Previsualización de PDF</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="pdfFrame" src="" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para Renombrar Tabla -->
    <div class="modal fade" id="renameModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('reports.rename') }}" method="POST">
                    @csrf
                    <div class="modal-header bg-warning text-dark">
                        <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Renombrar Tabla</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="old_name" id="oldTableName">
                        <div class="mb-3">
                            <label for="new_name" class="form-label">Nuevo nombre para <strong
                                    id="oldNameDisplay"></strong></label>
                            <input type="text" class="form-control" name="new_name" id="newNameInput" required>
                            <small class="text-muted">El nombre se convertirá automáticamente a formato snake_case.</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-warning">Renombrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openTableModal(tableName) {
            const modalElement = document.getElementById('tableModal');
            const modal = new bootstrap.Modal(modalElement);
            const modalTitle = document.getElementById('modalTitle');
            const modalBody = document.getElementById('modalBody');

            modalTitle.textContent = 'Reporte: ' + tableName;
            modalBody.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2">Cargando datos...</p></div>';

            modal.show();

            // Fetch table data via AJAX
            fetch(`{{ url('/reports/fetch') }}/${tableName}`)
                .then(response => response.text())
                .then(html => {
                    modalBody.innerHTML = html;
                })
                .catch(() => {
                    modalBody.innerHTML = '<div class="alert alert-danger">Error al cargar los datos.</div>';
                });
        }

        function openPdfModal(url, tableName) {
            const modal = new bootstrap.Modal(document.getElementById('pdfModal'));
            const modalTitle = document.getElementById('pdfModalTitle');
            const pdfFrame = document.getElementById('pdfFrame');

            modalTitle.textContent = 'Previsualización: ' + tableName;
            pdfFrame.src = url;

            modal.show();
        }

        function openRenameModal(tableName) {
            const modal = new bootstrap.Modal(document.getElementById('renameModal'));
            document.getElementById('oldTableName').value = tableName;
            document.getElementById('oldNameDisplay').textContent = tableName;
            document.getElementById('newNameInput').value = tableName;
            modal.show();
        }

        function editRow(tableName, id) {
            const row = document.getElementById(`row-${id}`);
            const cells = row.querySelectorAll('td[data-column]');

            if (row.classList.contains('editing')) {
                // Save logic
                const data = { id: id };
                cells.forEach(cell => {
                    const input = cell.querySelector('input');
                    data[cell.dataset.column] = input.value;
                });

                fetch(`{{ url('/reports/row/update') }}/${tableName}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify(data)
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
                // Toggle edit mode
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

        function deleteRow(tableName, id) {
            if (!confirm('¿Estás seguro de eliminar esta fila?')) return;

            fetch(`{{ url('/reports/row/delete') }}/${tableName}`, {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ id: id })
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

    <style>
        .hover-shadow:hover {
            box-shadow: 0 .5rem 1rem rgba(0, 0, 0, .15) !important;
            transform: translateY(-2px);
        }

        .transition {
            transition: all 0.3s ease;
        }
    </style>
@endsection