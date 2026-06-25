@extends('layouts.app')

@section('title', 'Solicitudes de Combustible')
@section('page-title', 'Solicitudes de Combustible')

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 data-i18n="fuel.requests">Solicitudes de Combustible</h4>
                <div class="d-flex gap-2">
                    <input type="text" id="searchSolicitudes" class="form-control form-control-sm"
                        data-i18n-placeholder="actions.search" placeholder="Buscar solicitudes..." style="width: 250px;">
                    <a href="{{ route('combustible.solicitudes.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-circle"></i> <span data-i18n="fuel.newRequest">Nueva Solicitud</span>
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
            @if($solicitudes->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaSolicitudes">
                        <thead>
                            <tr>
                                <th data-i18n="fields.folio">Folio</th>
                                <th data-i18n="fields.date">Fecha</th>
                                <th data-i18n="fields.requestingArea">Área Solicitante</th>
                                <th data-i18n="fuel.unit">Unidad</th>
                                <th data-i18n="fields.amount">Monto</th>
                                <th data-i18n="fields.authorizes">Autoriza</th>
                                <th data-i18n="fields.created">Creada</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($solicitudes as $solicitud)
                                <tr>
                                    <td><strong>{{ $solicitud->folio }}</strong></td>
                                    <td>{{ \Carbon\Carbon::parse($solicitud->fecha)->format('d/m/Y') }}</td>
                                    <td>{{ $solicitud->areaSolicitante->nombre ?? 'N/A' }}</td>
                                    <td>{{ $solicitud->unidad->inventario ?? 'N/A' }}</td>
                                    <td>${{ number_format($solicitud->monto, 2) }}</td>
                                    <td>{{ $solicitud->autoriza ? $solicitud->autoriza->nombre_completo : 'N/A' }}</td>
                                    <td>{{ $solicitud->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-success"
                                            onclick="viewDocument('{{ route('combustible.solicitudes.pdf', $solicitud->id) }}', 'Solicitud {{ $solicitud->folio }}')"
                                            data-i18n-title="actions.viewPDF" title="Ver PDF">
                                            <i class="bi bi-file-pdf"></i>
                                        </button>
                                        <a href="{{ route('combustible.solicitudes.edit', $solicitud->id) }}"
                                            class="btn btn-sm btn-outline-primary" data-i18n-title="actions.edit" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $solicitud->id }}" data-i18n-title="actions.delete"
                                            title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $solicitud->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirmar Eliminación</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>¿Está seguro de eliminar la solicitud
                                                            <strong>{{ $solicitud->folio }}</strong>?
                                                        </p>
                                                        <p class="text-muted small">Esta acción se puede revertir posteriormente.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                                            data-i18n="actions.cancel">Cancelar</button>
                                                        <form
                                                            action="{{ route('combustible.solicitudes.destroy', $solicitud->id) }}"
                                                            method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-danger"
                                                                data-i18n="actions.delete">Eliminar</button>
                                                        </form>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0" data-i18n="fuel.noRequests">No hay solicitudes registradas.</p>
            @endif
        </div>
    </div>

    <!-- Viewer Modal -->
    <div class="modal fade" id="viewerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered" style="height: 90vh;">
            <div class="modal-content h-100">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewerTitle">Visualizar Documento</h5>
                    <div class="ms-auto">
                        <a href="#" id="openNewTabLink" target="_blank" class="btn btn-sm btn-outline-secondary me-2">
                            <i class="bi bi-box-arrow-up-right"></i> <span data-i18n="common.openNewTab">Abrir en nueva pestaña</span>
                        </a>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
                <div class="modal-body p-0" style="background-color: #f8f9fa; position: relative;">
                    <iframe id="viewerFrame" src="" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchSolicitudes').addEventListener('keyup', function () {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('tablaSolicitudes');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });

        function viewDocument(url, title) {
            const modal = new bootstrap.Modal(document.getElementById('viewerModal'));
            const frame = document.getElementById('viewerFrame');
            const titleEl = document.getElementById('viewerTitle');
            const openNewTabLink = document.getElementById('openNewTabLink');

            titleEl.textContent = title;
            openNewTabLink.href = url;

            // Reset state
            frame.src = '';

            // Set URL
            frame.src = url;

            modal.show();
        }
    </script>
@endsection