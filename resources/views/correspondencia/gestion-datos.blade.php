@extends('layouts.app')

@section('title', 'Gestión de Datos')
@section('page-title', 'Gestión de Datos - Correspondencia')

@section('content')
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

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0" data-i18n="correspondence.title">Gestión de Datos de Correspondencia</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#nuevoRegistroModal">
                <i class="bi bi-plus-circle"></i> <span data-i18n="correspondence.newRecord">Nuevo Registro</span>
            </button>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="busquedaGestionDatos"
                            data-i18n-placeholder="correspondence.searchAll"
                            placeholder="Buscar en todas las pestañas..." oninput="filtrarGestionDatos(this.value)">
                    </div>
                </div>
            </div>
            <!-- Tabs -->
            <ul class="nav nav-tabs mb-3" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="remitentes-tab" data-bs-toggle="tab" data-bs-target="#remitentes"
                        type="button" role="tab">
                        <i class="bi bi-person"></i> <span data-i18n="correspondence.senders">Remitentes</span>
                        <span class="badge bg-primary">{{ $remitentes->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="destinatarios-tab" data-bs-toggle="tab" data-bs-target="#destinatarios"
                        type="button" role="tab">
                        <i class="bi bi-people"></i> <span data-i18n="correspondence.recipients">Destinatarios</span>
                        <span class="badge bg-primary">{{ $destinatarios->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="asuntos-tab" data-bs-toggle="tab" data-bs-target="#asuntos" type="button"
                        role="tab">
                        <i class="bi bi-tag"></i> <span data-i18n="correspondence.subjects">Asuntos</span>
                        <span class="badge bg-primary">{{ $asuntos->count() }}</span>
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="turnados-tab" data-bs-toggle="tab" data-bs-target="#turnados" type="button"
                        role="tab">
                        <i class="bi bi-arrow-right-circle"></i> <span data-i18n="correspondence.turnado">Turnado</span>
                        <span class="badge bg-primary">{{ $turnados->count() }}</span>
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content">
                <!-- Remitentes Tab -->
                <div class="tab-pane fade show active" id="remitentes" role="tabpanel">
                    <div class="d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="sortById('remitente')">
                            <i class="bi bi-sort-numeric-down"></i> <span data-i18n="correspondence.sortByID">Ordenar por ID</span>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px;"></th>
                                    <th data-i18n="common.id">ID</th>
                                    <th data-i18n="common.name">Nombre</th>
                                    <th data-i18n="fields.createdAt">Fecha de Registro</th>
                                    <th data-i18n="common.actions">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="remitentes-list">
                                @forelse($remitentes as $remitente)
                                    <tr data-id="{{ $remitente->id }}">
                                        <td class="align-middle handle" style="cursor: move;">
                                            <i class="bi bi-grip-vertical text-muted"></i>
                                        </td>
                                        <td>{{ $remitente->id }}</td>
                                        <td>{{ $remitente->nombre }}</td>
                                        <td>{{ $remitente->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-info text-white"
                                                    onclick="editarRegistro('remitente', {{ $remitente->id }}, '{{ $remitente->nombre }}')">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST"
                                                    action="{{ route('correspondencia.gestion-datos.destroy', ['tipo' => 'remitente', 'id' => $remitente->id]) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('¿Estás seguro de eliminar este remitente?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center" data-i18n="correspondence.noSenders">No hay remitentes registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Destinatarios Tab -->
                <div class="tab-pane fade" id="destinatarios" role="tabpanel">
                    <div class="d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="sortById('destinatario')">
                            <i class="bi bi-sort-numeric-down"></i> <span data-i18n="correspondence.sortByID">Ordenar por ID</span>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px;"></th>
                                    <th data-i18n="common.id">ID</th>
                                    <th data-i18n="common.name">Nombre</th>
                                    <th data-i18n="fields.createdAt">Fecha de Registro</th>
                                    <th data-i18n="common.actions">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="destinatarios-list">
                                @forelse($destinatarios as $destinatario)
                                    <tr data-id="{{ $destinatario->id }}">
                                        <td class="align-middle handle" style="cursor: move;">
                                            <i class="bi bi-grip-vertical text-muted"></i>
                                        </td>
                                        <td>{{ $destinatario->id }}</td>
                                        <td>{{ $destinatario->nombre }}</td>
                                        <td>{{ $destinatario->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-info text-white"
                                                    onclick="editarRegistro('destinatario', {{ $destinatario->id }}, '{{ $destinatario->nombre }}')">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST"
                                                    action="{{ route('correspondencia.gestion-datos.destroy', ['tipo' => 'destinatario', 'id' => $destinatario->id]) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('¿Estás seguro de eliminar este destinatario?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center" data-i18n="correspondence.noRecipients">No hay destinatarios registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Asuntos Tab -->
                <div class="tab-pane fade" id="asuntos" role="tabpanel">
                    <div class="d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="sortById('asunto')">
                            <i class="bi bi-sort-numeric-down"></i> <span data-i18n="correspondence.sortByID">Ordenar por ID</span>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
<th style="width: 50px;"></th>
                                    <th data-i18n="common.id">ID</th>
                                    <th data-i18n="common.name">Nombre</th>
                                    <th data-i18n="fields.createdAt">Fecha de Registro</th>
                                    <th data-i18n="common.actions">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="asuntos-list">
                                @forelse($asuntos as $asunto)
                                    <tr data-id="{{ $asunto->id }}">
                                        <td class="align-middle handle" style="cursor: move;">
                                            <i class="bi bi-grip-vertical text-muted"></i>
                                        </td>
                                        <td>{{ $asunto->id }}</td>
                                        <td>{{ $asunto->nombre }}</td>
                                        <td>{{ $asunto->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-info text-white"
                                                    onclick="editarRegistro('asunto', {{ $asunto->id }}, '{{ $asunto->nombre }}')">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST"
                                                    action="{{ route('correspondencia.gestion-datos.destroy', ['tipo' => 'asunto', 'id' => $asunto->id]) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('¿Estás seguro de eliminar este asunto?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center" data-i18n="correspondence.noSubjects">No hay asuntos registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Turnados Tab -->
                <div class="tab-pane fade" id="turnados" role="tabpanel">
                    <div class="d-flex justify-content-end mb-2">
                        <button type="button" class="btn btn-sm btn-secondary" onclick="sortById('turnado')">
                            <i class="bi bi-sort-numeric-down"></i> <span data-i18n="correspondence.sortByID">Ordenar por ID</span>
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 50px;"></th>
                                    <th data-i18n="common.id">ID</th>
                                    <th data-i18n="correspondence.turnado">Turnado</th>
                                    <th data-i18n="fields.createdAt">Fecha de Registro</th>
                                    <th data-i18n="common.actions">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="turnados-list">
                                @forelse($turnados as $turnado)
                                    <tr data-id="{{ $turnado->id }}">
                                        <td class="align-middle handle" style="cursor: move;">
                                            <i class="bi bi-grip-vertical text-muted"></i>
                                        </td>
                                        <td>{{ $turnado->id }}</td>
                                        <td>{{ $turnado->nombre }}</td>
                                        <td>{{ $turnado->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <button type="button" class="btn btn-sm btn-info text-white"
                                                    onclick="editarRegistro('turnado', {{ $turnado->id }}, '{{ $turnado->nombre }}')">
                                                    <i class="bi bi-pencil"></i>
                                                </button>
                                                <form method="POST"
                                                    action="{{ route('correspondencia.gestion-datos.destroy', ['tipo' => 'turnado', 'id' => $turnado->id]) }}"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('¿Estás seguro de eliminar este turnado?')">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center" data-i18n="correspondence.noTurnados">No hay turnados registrados</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Nuevo Registro -->
    <div class="modal fade" id="nuevoRegistroModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('correspondencia.gestion-datos.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" data-i18n="correspondence.newRecord">Nuevo Registro</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="tipoRegistro" class="form-label" data-i18n="common.type">Tipo de Registro</label>
                            <select class="form-control" id="tipoRegistro" name="tipo" required>
                                <option value="" data-i18n="common.select">Seleccione un tipo...</option>
                                <option value="remitente" data-i18n="correspondence.senders">Remitente</option>
                                <option value="destinatario" data-i18n="correspondence.recipients">Destinatario</option>
                                <option value="asunto" data-i18n="correspondence.subjects">Asunto</option>
                                <option value="turnado" data-i18n="correspondence.turnado">Turnado</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nombreRegistro" class="form-label" id="labelNombre" data-i18n="common.name">Nombre</label>
                            <input type="text" class="form-control text-uppercase" id="nombreRegistro" name="nombre"
                                required maxlength="255" style="text-transform: uppercase;">
                            <small class="text-muted" data-i18n="common.uppercaseAuto">El texto se convertirá automáticamente a mayúsculas</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="common.cancel">Cancelar</button>
                        <button type="submit" class="btn btn-primary" data-i18n="common.save">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Editar Registro -->
    <div class="modal fade" id="editarRegistroModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" id="formEditar">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" id="tituloEditar">Editar Registro</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nombreEditar" class="form-label" id="labelNombreEditar" data-i18n="common.name">Nombre</label>
                            <input type="text" class="form-control text-uppercase" id="nombreEditar" name="nombre" required
                                maxlength="255" style="text-transform: uppercase;">
                            <small class="text-muted" data-i18n="common.uppercaseAuto">El texto se convertirá automáticamente a mayúsculas</small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="common.cancel">Cancelar</button>
                        <button type="submit" class="btn btn-primary" data-i18n="common.update">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function csrfToken() { return document.querySelector('meta[name="csrf-token"]').getAttribute('content'); }
        // Cambiar label según tipo seleccionado
        document.getElementById('tipoRegistro').addEventListener('change', function () {
            const tipo = this.value;
            const label = document.getElementById('labelNombre');

            if (tipo === 'remitente') {
                label.textContent = 'Nombre del Remitente';
            } else if (tipo === 'destinatario') {
                label.textContent = 'Nombre del Destinatario';
            } else if (tipo === 'asunto') {
                label.textContent = 'Nombre del Asunto';
            } else if (tipo === 'turnado') {
                label.textContent = 'Turnado';
            } else {
                label.textContent = 'Nombre';
            }
        });

        // Función para editar registro
        function editarRegistro(tipo, id, nombre) {
            const modal = new bootstrap.Modal(document.getElementById('editarRegistroModal'));
            const form = document.getElementById('formEditar');
            const titulo = document.getElementById('tituloEditar');
            const label = document.getElementById('labelNombreEditar');
            const input = document.getElementById('nombreEditar');

            // Configurar título y label según tipo
            if (tipo === 'remitente') {
                titulo.textContent = 'Editar Remitente';
                label.textContent = 'Nombre del Remitente';
            } else if (tipo === 'destinatario') {
                titulo.textContent = 'Editar Destinatario';
                label.textContent = 'Nombre del Destinatario';
            } else if (tipo === 'asunto') {
                titulo.textContent = 'Editar Asunto';
                label.textContent = 'Nombre del Asunto';
            } else if (tipo === 'turnado') {
                titulo.textContent = 'Editar Turnado';
                label.textContent = 'Turnado';
            }

            // Configurar acción del formulario
            form.action = `{{ url('correspondencia/gestion-datos') }}/${tipo}/${id}`;

            // Rellenar input
            input.value = nombre;

            modal.show();
        }

        // Forzar mayúsculas en tiempo real
        document.querySelectorAll('.text-uppercase').forEach(input => {
            input.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });
        });
        // Initialize Sortable for all lists
        ['remitente', 'destinatario', 'asunto', 'turnado'].forEach(type => {
            const listId = `${type}s-list`; // pluralize locally
            const listEl = document.getElementById(listId);
            
            if (listEl) {
                new Sortable(listEl, {
                    animation: 150,
                    handle: '.handle',
                    onEnd: function (evt) {
                        var newOrder = [];
                        
                        // Get all IDs in new order
                        listEl.querySelectorAll('tr').forEach(function (row) {
                            newOrder.push(row.getAttribute('data-id'));
                        });

                        // Send new order to server
                        fetch('{{ route("correspondencia.gestion-datos.reorder") }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': csrfToken()
                            },
                            body: JSON.stringify({ 
                                ids: newOrder,
                                tipo: type
                            })
                        })
                        .then(response => response.json())
                        .then(data => {}).catch(() => {});
                    }
                });
            }
        });

        // Filtro dinámico de búsqueda
        function filtrarGestionDatos(valor) {
            const termino = valor.toLowerCase().trim();
            document.querySelectorAll('.tab-pane table tbody').forEach(tbody => {
                const trs = tbody.querySelectorAll('tr');
                let visibles = 0;
                trs.forEach(tr => {
                    if (tr.querySelector('td[colspan]')) return;
                    const texto = tr.textContent.toLowerCase();
                    const coincide = !termino || texto.includes(termino);
                    tr.style.display = coincide ? '' : 'none';
                    if (coincide) visibles++;
                });
                const emptyRow = tbody.querySelector('tr.empty-search');
                if (!visibles && trs.length > 0) {
                    if (!emptyRow) {
                        const colspan = trs[0].querySelectorAll('td').length || 5;
                        const row = document.createElement('tr');
                        row.className = 'empty-search';
                        row.innerHTML = `<td colspan="${colspan}" class="text-center text-muted">Sin resultados</td>`;
                        tbody.appendChild(row);
                    }
                } else if (emptyRow) {
                    emptyRow.remove();
                }
            });
        }

        // Function to sort by ID
        function sortById(type) {
            if (!confirm('¿Estás seguro de deseas reordenar esta lista por ID? Se perderá el orden personalizado actual.')) {
                return;
            }

            fetch('{{ route("correspondencia.gestion-datos.sort-by-id") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken()
                },
                body: JSON.stringify({ tipo: type })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload(); // Reload to show new order
                }
            })
            .catch(() => {});
        }
    </script>
@endsection