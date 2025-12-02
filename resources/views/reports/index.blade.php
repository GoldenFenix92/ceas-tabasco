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
                                <h5 class="card-title fw-bold text-truncate" title="{{ $table }}">{{ $table }}</h5>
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
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="actions.close">Cerrar</button>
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

    <script>
        function openTableModal(tableName) {
            const modal = new bootstrap.Modal(document.getElementById('tableModal'));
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
                .catch(error => {
                    modalBody.innerHTML = '<div class="alert alert-danger">Error al cargar los datos.</div>';
                    console.error('Error:', error);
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