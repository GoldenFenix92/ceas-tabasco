@extends('layouts.app')

@section('title', 'Oficios')
@section('page-title', 'Gestión de Oficios')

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

    [data-theme="dark"] .form-control option,
    [data-theme="dark"] .form-select option {
        background-color: #2d2d2d;
        color: #e0e0e0;
    }

    [data-theme="dark"] .modal-header {
        background-color: #2d2d2d;
    }

    [data-theme="dark"] .text-muted {
        color: #9ca3af !important;
    }

    /* Estilos para lista CCP en modo dark */
    [data-theme="dark"] #pdf_ccp_list {
        background-color: #2d2d2d;
        border-color: #444;
    }

    [data-theme="dark"] #pdf_ccp_list .border {
        background-color: #3a3a3a !important;
        border-color: #555 !important;
    }
</style>

@section('content')
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h4 data-i18n="oficios.title">Gestión de Oficios</h4>
                <div class="d-flex gap-2">
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left"></i> <span data-i18n="actions.back">Volver</span>
                    </a>
                    <input type="text" id="searchOficios" class="form-control form-control-sm"
                        data-i18n-placeholder="actions.search" placeholder="Buscar oficios..." style="width: 250px;">
                    <a href="{{ route('autoridades.index') }}" class="btn btn-success btn-sm">
                        <i class="bi bi-person-badge"></i> <span data-i18n="autoridades.title">Autoridades</span>
                    </a>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                        data-bs-target="#createOficioModal">
                        <i class="bi bi-plus-circle"></i> <span data-i18n="oficios.newOficio">Crear Oficio</span>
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
            @if($oficios->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover" id="tablaOficios">
                        <thead>
                            <tr>
                                <th data-i18n="oficios.typeOficio">Tipo de Oficio</th>
                                <th data-i18n="oficios.numeroOficio">No. Oficio</th>
                                <th data-i18n="fields.fullName">Nombre Completo</th>
                                <th data-i18n="common.date">Días</th>
                                <th data-i18n="table.user">Usuario</th>
                                <th data-i18n="fields.createdAt">Fecha Creación</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($oficios as $oficio)
                                <tr>
                                    <td>
                                        @if($oficio->tipo_oficio === 'dia_extraordinario')
                                            <span class="badge bg-primary">{{ $oficio->tipo_oficio_label }}</span>
                                        @elseif($oficio->tipo_oficio === 'pase_salida')
                                            <span class="badge bg-info text-dark">{{ $oficio->tipo_oficio_label }}</span>
                                        @else
                                            <span class="badge bg-secondary">{{ $oficio->tipo_oficio_label }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $oficio->numero_oficio }}</td>
                                    <td>{{ $oficio->nombre_completo }}</td>
                                    <td>
                                        @if($oficio->tipo_oficio === 'dia_extraordinario')
                                            @if($oficio->es_rango)
                                                Del {{ $oficio->dia_solicitado ? $oficio->dia_solicitado->format('d/m/Y') : '' }} al {{ $oficio->dia_fin ? $oficio->dia_fin->format('d/m/Y') : '' }}
                                            @else
                                                Día {{ $oficio->dia_solicitado ? $oficio->dia_solicitado->format('d/m/Y') : '' }}
                                            @endif
                                        @elseif($oficio->tipo_oficio === 'pase_salida')
                                            {{ $oficio->horas_solicitadas }} horas
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $oficio->user->name ?? 'N/A' }}</td>
                                    <td>{{ $oficio->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <button type="button" class="btn btn-sm btn-outline-info me-1"
                                            onclick="verOficio({{ json_encode($oficio) }})"
                                            data-i18n-title="actions.view" title="Ver">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                        @if($oficio->tipo_oficio === 'dia_extraordinario' || $oficio->tipo_oficio === 'pase_salida')
                                            <button type="button" class="btn btn-sm btn-outline-success me-1"
                                                onclick="abrirModalPDF({{ $oficio->id }})"
                                                data-i18n-title="oficios.pdf.generarPdf" title="Generar PDF">
                                                <i class="bi bi-file-earmark-pdf"></i>
                                            </button>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-primary me-1"
                                            onclick="editarOficio({{ $oficio->id }}, '{{ $oficio->tipo_oficio }}', {{ json_encode($oficio) }})"
                                            data-i18n-title="actions.edit" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                            data-bs-target="#deleteModal{{ $oficio->id }}" data-i18n-title="actions.delete"
                                            title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                        <!-- Delete Modal -->
                                        <div class="modal fade" id="deleteModal{{ $oficio->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" data-i18n="alerts.confirmDelete">Confirmar Eliminación</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>¿Está seguro de eliminar el oficio de tipo
                                                            <strong>{{ $oficio->tipo_oficio_label }}</strong>?
                                                        </p>
                                                        <p class="text-muted small" data-i18n="reports.cannotUndo">Esta acción eliminará permanentemente el registro.
                                                        </p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                                            data-i18n="actions.cancel">Cancelar</button>
                                                        <form
                                                            action="{{ route('oficios.oficios.destroy', $oficio->id) }}"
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
                <p class="text-muted mb-0" data-i18n="oficios.noOficios">No hay oficios registrados.</p>
            @endif
        </div>
    </div>

    <!-- Create Oficio Modal -->
    <div class="modal fade" id="createOficioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form action="{{ route('oficios.oficios.store') }}" method="POST" id="formCreateOficio">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" data-i18n="oficios.newOficio">Crear Oficio</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Tipo de Oficio -->
                        <div class="mb-3">
                            <label for="tipo_oficio" class="form-label">
                                <span data-i18n="oficios.typeOficio">Tipo de Oficio</span> <span class="text-danger">*</span>
                            </label>
                            <select class="form-control" id="tipo_oficio" name="tipo_oficio" required>
                                <option value="" data-i18n="oficios.selectType">Seleccione un tipo...</option>
                                <option value="pase_salida" data-i18n="oficios.paseSalida">Pase de salida</option>
                                <option value="dia_extraordinario" data-i18n="oficios.diaExtraordinario">Día extraordinario</option>
                                <option value="vacaciones" data-i18n="oficios.vacaciones">Vacaciones</option>
                            </select>
                        </div>

                        <!-- Campos para Día Extraordinario -->
                        <div id="campos-dia-extraordinario" class="campos-especificos" style="display:none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="numero_oficio" class="form-label">
                                        <span data-i18n="oficios.numeroOficio">No. de Oficio</span> <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="numero_oficio" id="numero_oficio"
                                           class="form-control" min="1">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" data-i18n="oficios.contadorDias">Contador de Días</label>
                                    <input type="text" id="contador_dias" class="form-control"
                                           readonly value="0/8" style="font-weight: bold; background-color: var(--bg-secondary);">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="dia_solicitado" class="form-label">
                                    <span data-i18n="oficios.diaSolicitado">Día que se autoriza</span> <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="date" name="dia_solicitado" id="dia_solicitado"
                                           class="form-control" data-i18n-placeholder="forms.enterDay" placeholder="Ingrese día">
                                    <button type="button" class="btn btn-outline-secondary"
                                            id="btnRangoDias" onclick="toggleRango()" data-i18n="oficios.rangoDias">
                                        Rango de días
                                    </button>
                                </div>
                            </div>

                            <div id="campo-rango" style="display:none;" class="mb-3">
                                <label for="dia_fin" class="form-label">
                                    <span data-i18n="oficios.diaFin">Día fin del rango</span> <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="dia_fin" id="dia_fin" class="form-control"
                                       data-i18n-placeholder="forms.enterEndDay" placeholder="Ingrese día fin del rango">
                                <small class="form-text text-muted">Total de días del rango: <span id="total-dias">0</span></small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombres" class="form-label">
                                        <span data-i18n="oficios.nombres">Nombres</span> <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="nombres" id="nombres"
                                           class="form-control" data-i18n-placeholder="forms.enterFirstName" placeholder="Ingrese nombres"
                                           style="text-transform: uppercase;">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="apellidos" class="form-label">
                                        <span data-i18n="oficios.apellidos">Apellidos</span> <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="apellidos" id="apellidos"
                                           class="form-control" data-i18n-placeholder="forms.enterLastName" placeholder="Ingrese apellidos"
                                           style="text-transform: uppercase;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for=" area_adscripcion" class="form-label">
                                    <span data-i18n="oficios.areaAdscripcion">Área de Adscripción</span> <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="area_adscripcion" id="area_adscripcion"
                                       class="form-control" data-i18n-placeholder="forms.enterAreaName" placeholder="Ingrese área de adscripción"
                                       style="text-transform: uppercase;">
                            </div>

                            <!-- Alert para errores de límite -->
                            <div id="alert-limite-dias" class="alert alert-danger" style="display:none;" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span id="mensaje-limite"></span>
                            </div>
                        </div>

                        <!-- Campos para Pase de Salida -->
                        <div id="campos-pase-salida" class="campos-especificos" style="display:none;">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="ps_numero_oficio" class="form-label">
                                        <span data-i18n="oficios.numeroOficio">No. de Oficio</span> <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="numero_oficio" id="ps_numero_oficio"
                                           class="form-control" min="1">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label" data-i18n="oficios.contadorHoras">Contador de Horas</label>
                                    <input type="text" id="contador_horas" class="form-control"
                                           readonly value="0/8" style="font-weight: bold; background-color: var(--bg-secondary);">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="horas_solicitadas" class="form-label">
                                    <span data-i18n="oficios.horasSolicitadas">Horas solicitadas</span> <span class="text-danger">*</span>
                                </label>
                                <select class="form-control" name="horas_solicitadas" id="horas_solicitadas">
                                    <option value="2">2 horas</option>
                                    <option value="4">4 horas</option>
                                    <option value="6">6 horas</option>
                                    <option value="8">8 horas</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="fecha_pase" class="form-label">
                                    <span data-i18n="oficios.fechaPase">Fecha del Pase</span> <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="fecha_pase" id="fecha_pase" class="form-control">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="ps_nombres" class="form-label">
                                        <span data-i18n="oficios.nombres">Nombres</span> <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="nombres" id="ps_nombres"
                                           class="form-control" data-i18n-placeholder="forms.enterFirstName" placeholder="Ingrese nombres"
                                           style="text-transform: uppercase;">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="ps_apellidos" class="form-label">
                                        <span data-i18n="oficios.apellidos">Apellidos</span> <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="apellidos" id="ps_apellidos"
                                           class="form-control" data-i18n-placeholder="forms.enterLastName" placeholder="Ingrese apellidos"
                                           style="text-transform: uppercase;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="ps_area_adscripcion" class="form-label">
                                    <span data-i18n="oficios.areaAdscripcion">Área de Adscripción</span> <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="area_adscripcion" id="ps_area_adscripcion"
                                       class="form-control" data-i18n-placeholder="forms.enterAreaName" placeholder="Ingrese área de adscripción"
                                       style="text-transform: uppercase;">
                            </div>

                            <!-- Alert para errores de límite horas -->
                            <div id="alert-limite-horas" class="alert alert-danger" style="display:none;" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span id="mensaje-limite-horas"></span>
                            </div>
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

    <!-- Edit Oficio Modal -->
    <div class="modal fade" id="editOficioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="formEditOficio" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title" data-i18n="actions.edit">Editar Oficio</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Tipo de Oficio (Readonly) -->
                        <div class="mb-3">
                            <label class="form-label" data-i18n="oficios.typeOficio">Tipo de Oficio</label>
                            <input type="text" id="edit_tipo_oficio_display" class="form-control" readonly>
                            <input type="hidden" id="edit_tipo_oficio" name="tipo_oficio">
                        </div>

                        <!-- Campos Editables -->
                        <div id="edit-campos-dinamicos">
                            <!-- Se llenarán dinámicamente con JS -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                            data-i18n="actions.cancel">Cancelar</button>
                        <button type="submit" class="btn btn-primary" data-i18n="actions.update">Actualizar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Oficio Modal -->
    <div class="modal fade" id="viewOficioModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" data-i18n="actions.view">Ver Oficio</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" data-i18n="oficios.typeOficio">Tipo de Oficio</label>
                            <p id="view_tipo_oficio" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" data-i18n="oficios.numeroOficio">No. de Oficio</label>
                            <p id="view_numero_oficio" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" data-i18n="oficios.nombres">Nombres</label>
                            <p id="view_nombres" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold" data-i18n="oficios.apellidos">Apellidos</label>
                            <p id="view_apellidos" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold" data-i18n="oficios.areaAdscripcion">Área de Adscripción</label>
                        <p id="view_area_adscripcion" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                    </div>

                    <!-- Campos específicos Día Extraordinario -->
                    <div id="view-dia-extraordinario" style="display:none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" data-i18n="oficios.diaSolicitado">Día solicitado</label>
                                <p id="view_dia_solicitado" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                            </div>
                            <div class="col-md-6 mb-3" id="view_group_dia_fin">
                                <label class="form-label fw-bold" data-i18n="oficios.diaFin">Día fin</label>
                                <p id="view_dia_fin" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                            </div>
                        </div>
                    </div>

                    <!-- Campos específicos Pase de Salida -->
                    <div id="view-pase-salida" style="display:none;">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" data-i18n="oficios.horasSolicitadas">Horas solicitadas</label>
                                <p id="view_horas_solicitadas" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-bold" data-i18n="oficios.fechaPase">Fecha del Pase</label>
                                <p id="view_fecha_pase" class="form-control-plaintext border-bottom" style="color: var(--text-primary)"></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="actions.close">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- PDF Configuration Modal -->
    <div class="modal fade" id="pdfConfigModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" data-i18n="oficios.pdf.title">Configuración de PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="pdf_oficio_id">
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="oficios.pdf.dirigidoA">Dirigido a:</label>
                            <select id="pdf_dirigido" class="form-select mb-2">
                                <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione...</option>
                            </select>
                            <input type="text" id="pdf_dirigido_nombre" class="form-control mb-1" data-i18n-placeholder="oficios.pdf.nombreCompleto" placeholder="Nombre" readonly>
                            <input type="text" id="pdf_dirigido_cargo" class="form-control" data-i18n-placeholder="oficios.pdf.cargo" placeholder="Cargo" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="oficios.pdf.ccp">C.C.P. para:</label>
                            <div class="input-group mb-2">
                                <select id="pdf_ccp_select" class="form-select">
                                    <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione...</option>
                                </select>
                                <button class="btn btn-outline-primary" type="button" onclick="agregarCCP()">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                            <div id="pdf_ccp_list" class="border rounded p-2" style="min-height: 100px; max-height: 200px; overflow-y: auto;">
                                <small class="text-muted" data-i18n="oficios.pdf.sinCopias">Sin copias agregadas</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="oficios.pdf.autoriza">Autoriza:</label>
                            <select id="pdf_autoriza" class="form-select mb-2">
                                <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione...</option>
                            </select>
                            <input type="text" id="pdf_autoriza_nombre" class="form-control mb-1" data-i18n-placeholder="oficios.pdf.nombreCompleto" placeholder="Nombre" readonly>
                            <input type="text" id="pdf_autoriza_cargo" class="form-control" data-i18n-placeholder="oficios.pdf.cargo" placeholder="Cargo" readonly>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label" data-i18n="oficios.pdf.elaboro">Elaboró:</label>
                            <select id="pdf_elaboro" class="form-select mb-2">
                                <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione...</option>
                            </select>
                            <input type="text" id="pdf_elaboro_nombre" class="form-control mb-1" data-i18n-placeholder="oficios.pdf.nombreCompleto" placeholder="Nombre" readonly>
                            <input type="text" id="pdf_elaboro_cargo" class="form-control" data-i18n-placeholder="oficios.pdf.cargo" placeholder="Cargo" readonly>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="actions.cancel">Cancelar</button>
                    <button type="button" class="btn btn-success" onclick="generarPDF()" id="btnGenerarPDF" disabled>
                        <i class="bi bi-file-earmark-pdf"></i> <span data-i18n="oficios.pdf.generarPdf">Generar PDF</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inicializar tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl)
            });

            // Búsqueda en tabla
            document.getElementById('searchOficios').addEventListener('keyup', function () {
                var value = this.value.toLowerCase();
                var rows = document.querySelectorAll('#tablaOficios tbody tr');

                rows.forEach(function (row) {
                    var text = row.textContent.toLowerCase();
                    row.style.display = text.indexOf(value) > -1 ? '' : 'none';
                });
            });

            // Listener para actualizar contador al cambiar horas solicitadas
            const horasSelect = document.getElementById('horas_solicitadas');
            if (horasSelect) {
                horasSelect.addEventListener('change', function() {
                    if (typeof actualizarContadorHoras === 'function') {
                        actualizarContadorHoras();
                    }
                });
            }
            
            // Listeners para contador de días
            const diaSolicitado = document.getElementById('dia_solicitado');
            const diaFin = document.getElementById('dia_fin');
            if (diaSolicitado) diaSolicitado.addEventListener('change', actualizarContadorDias);
            if (diaFin) diaFin.addEventListener('change', actualizarContadorDias);

            // Manejo de tipo de oficio en creación
            document.getElementById('tipo_oficio').addEventListener('change', function () {
                // Ocultar y deshabilitar todos los campos específicos primero
                document.querySelectorAll('.campos-especificos').forEach(el => {
                    el.style.display = 'none';
                    el.querySelectorAll('input, select').forEach(i => {
                        i.disabled = true;
                        i.required = false;
                    });
                });

                if (this.value === 'dia_extraordinario') {
                    const container = document.getElementById('campos-dia-extraordinario');
                    container.style.display = 'block';
                    // Habilitar campos
                    container.querySelectorAll('input, select').forEach(i => i.disabled = false);
                    // Hacer requeridos los campos necesarios (excepto dia_fin que es condicional)
                    container.querySelectorAll('input:not(#dia_fin)').forEach(el => el.required = true);
                    
                    // Cargar días disponibles
                    if (typeof cargarDiasDisponibles === 'function') {
                        cargarDiasDisponibles();
                    }
                } else if (this.value === 'pase_salida') {
                    const container = document.getElementById('campos-pase-salida');
                    container.style.display = 'block';
                    // Habilitar campos
                    container.querySelectorAll('input, select').forEach(i => i.disabled = false);
                    // Hacer requeridos todos los inputs
                    container.querySelectorAll('input, select').forEach(el => el.required = true);
                    
                    // Cargar horas disponibles
                    if (typeof cargarHorasDisponibles === 'function') {
                        cargarHorasDisponibles();
                    }
                }
            });
        });

        // Toggle rango de días
        function toggleRango() {
            // Detectar si estamos en edición o creación
            const isEdit = document.getElementById('editOficioModal').classList.contains('show');
            
            let container;
            if (isEdit) {
                container = document.getElementById('edit-campos-dinamicos');
            } else {
                container = document.getElementById('campos-dia-extraordinario');
            }

            const campoRango = container.querySelector('#campo-rango');
            const btn = container.querySelector('#btnRangoDias');
            const diaFin = container.querySelector('#dia_fin');
            const diaSolicitado = container.querySelector('#dia_solicitado');

            if (campoRango.style.display === 'none') {
                campoRango.style.display = 'block';
                diaFin.required = true;
                btn.classList.remove('btn-outline-secondary');
                btn.classList.add('btn-secondary');
                
                // Agregar listeners para calcular días
                diaFin.addEventListener('change', actualizarContadorDias);
                diaSolicitado.addEventListener('change', actualizarContadorDias);
            } else {
                campoRango.style.display = 'none';
                diaFin.required = false;
                diaFin.value = '';
                btn.classList.add('btn-outline-secondary');
                btn.classList.remove('btn-secondary');
                
                // Remover listeners
                diaFin.removeEventListener('change', actualizarContadorDias);
                diaSolicitado.removeEventListener('change', actualizarContadorDias);
            }
            actualizarContadorDias();
        }

        // Función para editar oficio (simplificada para rellenar modal)
        window.editarOficio = function(id, tipo, data) {
            const form = document.getElementById('formEditOficio');
            form.action = `/oficios/oficios/${id}`;
            
            document.getElementById('edit_tipo_oficio').value = tipo;
            document.getElementById('edit_tipo_oficio_display').value = 
                tipo === 'dia_extraordinario' ? 'Día Extraordinario' : 
                (tipo === 'pase_salida' ? 'Pase de Salida' : tipo);

            const container = document.getElementById('edit-campos-dinamicos');
            container.innerHTML = ''; // Limpiar campos anteriores

            // Clonar campos del modal de creación según el tipo
            let camposClone;
            if (tipo === 'dia_extraordinario') {
                camposClone = document.getElementById('campos-dia-extraordinario').cloneNode(true);
            } else if (tipo === 'pase_salida') {
                camposClone = document.getElementById('campos-pase-salida').cloneNode(true);
            }

            if (camposClone) {
                camposClone.style.display = 'block';
                camposClone.id = ''; // Quitar ID para evitar duplicados
                
                // Rellenar valores
                const inputs = camposClone.querySelectorAll('input, select');
                inputs.forEach(input => {
                    const name = input.name;
                    // Ajustar nombres de campos para coincidir con datos (ej. ps_numero_oficio -> numero_oficio)
                    let dataKey = name;
                    if (name.startsWith('ps_')) dataKey = name.substring(3);
                    
                    if (data[dataKey] !== undefined) {
                        // Manejo especial para fechas
                        if (input.type === 'date' && data[dataKey]) {
                            // Asumimos que data[dataKey] viene como string YYYY-MM-DD o timestamp
                            // Si viene de Laravel como string, suele ser YYYY-MM-DD. Si es objeto Date, formatear.
                            let dateVal = data[dataKey];
                            if (dateVal.includes('T')) dateVal = dateVal.split('T')[0];
                            input.value = dateVal;
                        } else {
                            input.value = data[dataKey];
                        }
                    }
                    
                    // Asegurar que los campos clonados estén habilitados
                    input.disabled = false;
                });

                container.appendChild(camposClone);
                
                // Configurar estado inicial del rango si es edición
                if (tipo === 'dia_extraordinario') {
                    const campoRango = container.querySelector('#campo-rango');
                    const btn = container.querySelector('#btnRangoDias');
                    const diaFin = container.querySelector('#dia_fin');
                    
                    if (data.es_rango) {
                        campoRango.style.display = 'block';
                        diaFin.required = true;
                        btn.classList.remove('btn-outline-secondary');
                        btn.classList.add('btn-secondary');
                    } else {
                        campoRango.style.display = 'none';
                        diaFin.required = false;
                        btn.classList.add('btn-outline-secondary');
                        btn.classList.remove('btn-secondary');
                    }
                    
                    // Cargar días disponibles para el usuario en edición
                    if (typeof cargarDiasDisponibles === 'function') {
                        cargarDiasDisponibles();
                    }
                    
                    // Agregar listeners
                    const diaSolicitado = container.querySelector('#dia_solicitado');
                    if (diaSolicitado) diaSolicitado.addEventListener('change', actualizarContadorDias);
                    if (diaFin) diaFin.addEventListener('change', actualizarContadorDias);
                }
            }

            // Re-apply translations for the new content
            if (window.i18n && typeof window.i18n.applyTranslations === 'function') {
                window.i18n.applyTranslations();
            }

            const editModal = new bootstrap.Modal(document.getElementById('editOficioModal'));
            editModal.show();
        }

        // ===== FUNCIONALIDAD DE PDF =====
        let autoridadesData = [];
        let ccpList = [];

        // Cargar autoridades al abrir modal
        async function cargarAutoridades() {
            try {
                const response = await fetch('/oficios/autoridades-pdf');
                autoridadesData = await response.json();

                // Llenar selects
                ['pdf_dirigido', 'pdf_ccp_select', 'pdf_autoriza', 'pdf_elaboro'].forEach(selectId => {
                    const select = document.getElementById(selectId);
                    select.innerHTML = '<option value="">Seleccione una autoridad...</option>';
                    autoridadesData.forEach(autoridad => {
                        select.innerHTML += `<option value="${autoridad.id}">${autoridad.nombre_completo}</option>`;
                    });
                });
            } catch (error) {
                console.error('Error al cargar autoridades:', error);
            }
        }

        // Abrir modal de PDF
        window.abrirModalPDF = function (oficioId) {
            document.getElementById('pdf_oficio_id').value = oficioId;
            ccpList = [];
            actualizarListaCCP();
            cargarAutoridades();

            // Limpiar selecciones
            ['pdf_dirigido', 'pdf_autoriza', 'pdf_elaboro'].forEach(id => {
                document.getElementById(id).value = '';
            });
            ['pdf_dirigido_nombre', 'pdf_dirigido_cargo', 'pdf_autoriza_nombre',
                'pdf_autoriza_cargo', 'pdf_elaboro_nombre', 'pdf_elaboro_cargo'].forEach(id => {
                    document.getElementById(id).value = '';
                });

            const modal = new bootstrap.Modal(document.getElementById('pdfConfigModal'));
            modal.show();
        }

        // Actualizar campos readonly al seleccionar autoridad
        function actualizarCamposReadonly(selectId, nombreId, cargoId) {
            const select = document.getElementById(selectId);
            const selectedValue = select.value;

            if (selectedValue) {
                const autoridad = autoridadesData.find(a => a.id == selectedValue);
                if (autoridad) {
                    document.getElementById(nombreId).value = autoridad.nombre_completo;
                    document.getElementById(cargoId).value = autoridad.cargo;
                }
            } else {
                document.getElementById(nombreId).value = '';
                document.getElementById(cargoId).value = '';
            }

            validarFormularioPDF();
        }

        // Event listeners para selectores
        document.getElementById('pdf_dirigido').addEventListener('change', () => {
            actualizarCamposReadonly('pdf_dirigido', 'pdf_dirigido_nombre', 'pdf_dirigido_cargo');
        });

        document.getElementById('pdf_autoriza').addEventListener('change', () => {
            actualizarCamposReadonly('pdf_autoriza', 'pdf_autoriza_nombre', 'pdf_autoriza_cargo');
        });

        document.getElementById('pdf_elaboro').addEventListener('change', () => {
            actualizarCamposReadonly('pdf_elaboro', 'pdf_elaboro_nombre', 'pdf_elaboro_cargo');
        });

        // Agregar CCP
        window.agregarCCP = function () {
            const select = document.getElementById('pdf_ccp_select');
            const selectedValue = select.value;

            if (!selectedValue) return;

            // Verificar si ya está en la lista
            if (ccpList.find(a => a.id == selectedValue)) {
                alert('Esta autoridad ya está en la lista de copias');
                return;
            }

            const autoridad = autoridadesData.find(a => a.id == selectedValue);
            if (autoridad) {
                ccpList.push(autoridad);
                actualizarListaCCP();
                select.value = '';
            }
        }

        // Actualizar lista CCP
        function actualizarListaCCP() {
            const listContainer = document.getElementById('pdf_ccp_list');

            if (ccpList.length === 0) {
                listContainer.innerHTML = '<small class="text-muted" data-i18n="oficios.pdf.sinCopias">Sin copias agregadas</small>';
            } else {
                listContainer.innerHTML = ccpList.map((autoridad, index) => `
                        <div class="d-flex justify-content-between align-items-center mb-2 p-2 border rounded" style="background-color: var(--bs-secondary-bg); border-color: var(--bs-border-color);">
                            <div>
                                <strong>${autoridad.nombre_completo}</strong><br>
                                <small class="text-muted">${autoridad.cargo}</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarCCP(${index})">
                                <i class="bi bi-x"></i>
                            </button>
                        </div>
                    `).join('');
            }
        }

        // Eliminar de lista CCP
        window.eliminarCCP = function (index) {
            ccpList.splice(index, 1);
            actualizarListaCCP();
        }

        // Validar formulario PDF
        function validarFormularioPDF() {
            const dirigido = document.getElementById('pdf_dirigido').value;
            const autoriza = document.getElementById('pdf_autoriza').value;
            const elaboro = document.getElementById('pdf_elaboro').value;

            const btnGenerar = document.getElementById('btnGenerarPDF');
            btnGenerar.disabled = !(dirigido && autoriza && elaboro);
        }

        // Generar PDF
        window.generarPDF = function () {
            const oficioId = document.getElementById('pdf_oficio_id').value;
            const dirigidoId = document.getElementById('pdf_dirigido').value;
            const autorizaId = document.getElementById('pdf_autoriza').value;
            const elaboroId = document.getElementById('pdf_elaboro').value;
            const ccpIds = ccpList.map(a => a.id);

            let url = `/oficios/${oficioId}/generar-pdf?dirigido=${dirigidoId}&autoriza=${autorizaId}&elaboro=${elaboroId}`;
            if (ccpIds.length > 0) {
                url += `&ccp=${ccpIds.join(',')}`;
            }
            window.open(url, '_blank');
        }

        // ===== CONTROL DE HORAS PASE DE SALIDA =====
        let horasUsadasMes = 0;

        // Cargar horas usadas en el mes actual
        window.cargarHorasDisponibles = async function() {
            try {
                const response = await fetch('/oficios/horas-usadas-mes');
                const data = await response.json();
                horasUsadasMes = parseInt(data.horas_usadas) || 0;
                actualizarContadorHoras();
            } catch (error) {
                console.error('Error al cargar horas:', error);
            }
        }

        // Actualizar el input del contador visualmente
        window.actualizarContadorHoras = function() {
            const select = document.getElementById('horas_solicitadas');
            const horasSeleccionadas = parseInt(select.value) || 0;
            const total = horasUsadasMes + horasSeleccionadas;
            
            const contadorInput = document.getElementById('contador_horas');
            if (contadorInput) {
                contadorInput.value = `${total}/8`;
                
                // Feedback visual y validación
                const alert = document.getElementById('alert-limite-horas');
                const btnGuardar = document.querySelector('#formCreateOficio button[type="submit"]');
                
                if (total > 8) {
                    contadorInput.classList.add('is-invalid');
                    contadorInput.classList.remove('is-valid');
                    contadorInput.style.color = 'red';
                    
                    if (alert) {
                        alert.style.display = 'block';
                        document.getElementById('mensaje-limite-horas').textContent = `Has excedido el límite mensual de 8 horas (Total: ${total})`;
                    }
                    if (btnGuardar) btnGuardar.disabled = true;
                } else {
                    contadorInput.classList.remove('is-invalid');
                    contadorInput.classList.add('is-valid');
                    contadorInput.style.color = 'var(--text-primary)';
                    
                    if (alert) alert.style.display = 'none';
                    if (btnGuardar) btnGuardar.disabled = false;
                }
            }
        }

        // ===== CONTROL DE DÍAS EXTRAORDINARIOS =====
        let diasUsadosAnio = 0;

        // Cargar días usados en el año actual
        window.cargarDiasDisponibles = async function() {
            try {
                const response = await fetch('/oficios/dias-usados-anio');
                const data = await response.json();
                diasUsadosAnio = parseInt(data.dias_usados) || 0;
                actualizarContadorDias();
            } catch (error) {
                console.error('Error al cargar días:', error);
            }
        }

        // Actualizar el contador de días
        window.actualizarContadorDias = function() {
            // Determinar contenedor (modal creación o edición)
            const isEdit = document.getElementById('editOficioModal').classList.contains('show');
            let container;
            let btnGuardar;

            if (isEdit) {
                container = document.getElementById('edit-campos-dinamicos');
                btnGuardar = document.querySelector('#formEditOficio button[type="submit"]');
            } else {
                container = document.getElementById('campos-dia-extraordinario');
                btnGuardar = document.querySelector('#formCreateOficio button[type="submit"]');
            }

            if (!container) return;

            const diaSolicitado = container.querySelector('#dia_solicitado');
            const diaFin = container.querySelector('#dia_fin');
            const campoRango = container.querySelector('#campo-rango');
            const totalDiasSpan = container.querySelector('#total-dias');
            
            let diasSeleccionados = 0;

            if (diaSolicitado && diaSolicitado.value) {
                if (campoRango && campoRango.style.display !== 'none' && diaFin && diaFin.value) {
                    // Calcular diferencia
                    const start = new Date(diaSolicitado.value);
                    const end = new Date(diaFin.value);
                    
                    // Diferencia en milisegundos
                    const diffTime = Math.abs(end - start);
                    // Convertir a días (sumar 1 para incluir el día inicial)
                    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1; 
                    
                    if (end >= start) {
                        diasSeleccionados = diffDays;
                    } else {
                        diasSeleccionados = 0; // Fecha fin menor a inicio
                    }
                } else {
                    diasSeleccionados = 1;
                }
            }

            if (totalDiasSpan) totalDiasSpan.textContent = diasSeleccionados;

            const total = diasUsadosAnio + diasSeleccionados;
            
            // Buscar elementos dentro del contenedor (clonados tienen mismos IDs, así que querySelector encuentra el primero si no scoped, 
            // pero aquí scoped busca en children)
            // Nota: Al clonar, los IDs se duplican. querySelector en container encuentra el del container.
            const contadorInput = container.querySelector('#contador_dias');
            const alert = container.querySelector('#alert-limite-dias');
            const mensaje = container.querySelector('#mensaje-limite');
            
            if (contadorInput) {
                contadorInput.value = `${total}/8`;
                
                if (total > 8) {
                    contadorInput.classList.add('is-invalid');
                    contadorInput.classList.remove('is-valid');
                    contadorInput.style.color = 'red';
                    
                    if (alert) {
                        alert.style.display = 'block';
                        if (mensaje) mensaje.textContent = `Has excedido el límite anual de 8 días (Total: ${total})`;
                    }
                    if (btnGuardar) btnGuardar.disabled = true;
                } else {
                    contadorInput.classList.remove('is-invalid');
                    contadorInput.classList.add('is-valid');
                    contadorInput.style.color = 'var(--text-primary)';
                    
                    if (alert) alert.style.display = 'none';
                    if (btnGuardar) btnGuardar.disabled = false;
                }
            }
        }
        // Función para ver oficio
        window.verOficio = function(data) {
            // Llenar campos comunes
            document.getElementById('view_tipo_oficio').textContent = 
                data.tipo_oficio === 'dia_extraordinario' ? 'Día Extraordinario' : 
                (data.tipo_oficio === 'pase_salida' ? 'Pase de Salida' : data.tipo_oficio);
            
            // Manejar numero de oficio
            document.getElementById('view_numero_oficio').textContent = data.numero_oficio || '-';
            document.getElementById('view_nombres').textContent = data.nombres || '-';
            document.getElementById('view_apellidos').textContent = data.apellidos || '-';
            document.getElementById('view_area_adscripcion').textContent = data.area_adscripcion || '-';

            // Mostrar/Ocultar secciones específicas
            const divDia = document.getElementById('view-dia-extraordinario');
            const divPase = document.getElementById('view-pase-salida');
            
            divDia.style.display = 'none';
            divPase.style.display = 'none';

            if (data.tipo_oficio === 'dia_extraordinario') {
                divDia.style.display = 'block';
                // Formatear fecha si es posible, o mostrar como viene
                document.getElementById('view_dia_solicitado').textContent = data.dia_solicitado ? data.dia_solicitado.split('T')[0] : '-';
                
                const groupFin = document.getElementById('view_group_dia_fin');
                if (data.es_rango && data.dia_fin) {
                    groupFin.style.display = 'block';
                    document.getElementById('view_dia_fin').textContent = data.dia_fin.split('T')[0];
                } else {
                    groupFin.style.display = 'none';
                }
            } else if (data.tipo_oficio === 'pase_salida') {
                divPase.style.display = 'block';
                document.getElementById('view_horas_solicitadas').textContent = (data.horas_solicitadas || '0') + ' horas';
                document.getElementById('view_fecha_pase').textContent = data.fecha_pase ? data.fecha_pase.split('T')[0] : '-';
            }

            const modal = new bootstrap.Modal(document.getElementById('viewOficioModal'));
            modal.show();
        }
    </script>
@endsection