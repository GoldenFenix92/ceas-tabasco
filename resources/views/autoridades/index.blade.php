@extends('layouts.app')

@section('title', 'Autoridades')
@section('page-title', 'Gestión de Autoridades')

<style>
    /* Estilos para modales adaptativos a temas claro/oscuro */
    .modal-content {
        background-color: var(--bg-primary);
        color: var(--text-primary);
        border: 1px solid var(--border-color);
    }

    .modal-header,
    .modal-footer {
        border-color: var(--border-color);
    }

    .modal-title {
        color: var(--text-primary);
    }

    .modal-body {
        color: var(--text-primary);
    }

    .form-control,
    .form-select {
        background-color: var(--bg-primary);
        color: var(--text-primary);
        border-color: var(--border-color);
    }

    .form-control:focus,
    .form-select:focus {
        background-color: var(--bg-primary);
        color: var(--text-primary);
        border-color: #86b7fe;
    }

    .form-label {
        color: var(--text-primary);
    }

    /* Tema oscuro específico */
    [data-theme="dark"] .modal-content {
        background-color: #1a1a1a;
    }

    [data-theme="dark"] .form-control,
    [data-theme="dark"] .form-select {
        background-color: #2d2d2d;
        color: #e0e0e0;
    }

    [data-theme="dark"] .modal-header {
        background-color: #2d2d2d;
    }

    [data-theme="dark"] .text-muted {
        color: #9ca3af !important;
    }
</style>

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 data-i18n="autoridades.title">Gestión de Autoridades</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('oficios.oficios.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> Volver a Oficios
                    </a>
                    <input type="text" id="searchAutoridades" class="form-control form-control-sm"
                        data-i18n-placeholder="actions.search" placeholder="Buscar autoridades..." style="width: 250px;">
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#createAutoridadModal">
                        <i class="bi bi-plus-circle"></i> <span data-i18n="autoridades.newAutoridad">Nueva Autoridad</span>
                    </button>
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

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if($autoridades->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaAutoridades">
                        <thead>
                            <tr>
                                <th data-i18n="autoridades.nombreCompleto">Nombre Completo</th>
                                <th data-i18n="autoridades.cargo">Cargo</th>
                                <th data-i18n="fields.createdAt">Fecha Creación</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($autoridades as $autoridad)
                                <tr>
                                    <td><strong>{{ $autoridad->nombre_completo }}</strong></td>
                                    <td>{{ $autoridad->cargo }}</td>
                                    <td>{{ $autoridad->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                            onclick="editarAutoridad({{ $autoridad->id }}, {{ json_encode($autoridad) }})"
                                            data-i18n-title="actions.edit" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $autoridad->id }}" data-i18n-title="actions.delete"
                                            title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $autoridad->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Confirmar Eliminación</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p data-i18n="autoridades.deleteConfirm">¿Está seguro de eliminar esta autoridad?</p>
                                                        <p><strong>{{ $autoridad->nombre_completo }}</strong> - {{ $autoridad->cargo }}</p>
                                                        <p class="text-muted small">Esta acción se puede revertir posteriormente.</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                                            data-i18n="actions.cancel">Cancelar</button>
                                                        <form action="{{ route('autoridades.destroy', $autoridad->id) }}"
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
                <p class="text-muted mb-0" data-i18n="autoridades.noAutoridades">No hay autoridades registradas.</p>
            @endif
        </div>
    </div>

    <!-- Create Autoridad Modal -->
    <div class="modal fade" id="createAutoridadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="{{ route('autoridades.store') }}" method="POST" id="formCreateAutoridad">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" data-i18n="autoridades.newAutoridad">Nueva Autoridad</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombre_completo" class="form-label">
                                <span data-i18n="autoridades.nombreCompleto">Nombre Completo</span> <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nombre_completo" id="nombre_completo" 
                                   class="form-control" required
                                   data-i18n-placeholder="autoridades.nombreCompleto"
                                   placeholder="Ingrese nombre completo"
                                   style="text-transform: uppercase;">
                        </div>

                        <div class="mb-3">
                            <label for="cargo" class="form-label">
                                <span data-i18n="autoridades.cargo">Cargo</span> <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="cargo" id="cargo" 
                                   class="form-control" required
                                   data-i18n-placeholder="autoridades.cargo"
                                   placeholder="Ingrese cargo"
                                   style="text-transform: uppercase;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            data-i18n="actions.cancel">Cancelar</button>
                        <button type="submit" class="btn btn-primary" data-i18n="actions.save">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Autoridad Modal -->
    <div class="modal fade" id="editAutoridadModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="formEditAutoridad" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">Editar Autoridad</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nombre_completo" class="form-label">
                                <span data-i18n="autoridades.nombreCompleto">Nombre Completo</span> <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nombre_completo" id="edit_nombre_completo" 
                                   class="form-control" required
                                   style="text-transform: uppercase;">
                        </div>

                        <div class="mb-3">
                            <label for="edit_cargo" class="form-label">
                                <span data-i18n="autoridades.cargo">Cargo</span> <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="cargo" id="edit_cargo" 
                                   class="form-control" required
                                   style="text-transform: uppercase;">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Search functionality
        document.getElementById('searchAutoridades').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('tablaAutoridades');
            if (table) {
                const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

                for (let row of rows) {
                    const text = row.textContent.toLowerCase();
                    row.style.display = text.includes(searchTerm) ? '' : 'none';
                }
            }
        });

        // Función para editar autoridad
        window.editarAutoridad = function(id, autoridadData) {
            const formEdit = document.getElementById('formEditAutoridad');
            formEdit.action = `/autoridades/${id}`;
            
            document.getElementById('edit_nombre_completo').value = autoridadData.nombre_completo || '';
            document.getElementById('edit_cargo').value = autoridadData.cargo || '';
            
            const editModal = new bootstrap.Modal(document.getElementById('editAutoridadModal'));
            editModal.show();
        }
    </script>
@endsection
