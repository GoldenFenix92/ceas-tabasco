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
                        <i class="bi bi-arrow-left"></i> Volver a Documentos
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
                                <th>No. Oficio</th>
                                <th>Nombre Completo</th>
                                <th>Días</th>
                                <th data-i18n="table.user">Usuario</th>
                                <th data-i18n="fields.createdAt">Fecha Creación</th>
                                <th data-i18n="common.actions">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($oficios as $oficio)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary">{{ $oficio->tipo_oficio_label }}</span>
                                    </td>
                                    <td>
                                        @if($oficio->tipo_oficio === 'dia_extraordinario')
                                            {{ $oficio->numero_oficio }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($oficio->tipo_oficio === 'dia_extraordinario')
                                            {{ $oficio->nombre_completo }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($oficio->tipo_oficio === 'dia_extraordinario')
                                            @if($oficio->es_rango)
                                                {{ $oficio->dia_solicitado }}-{{ $oficio->dia_fin }} ({{ $oficio->dias_totales }} días)
                                            @else
                                                Día {{ $oficio->dia_solicitado }}
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $oficio->user->name ?? 'N/A' }}</td>
                                    <td>{{ $oficio->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        @if($oficio->tipo_oficio === 'dia_extraordinario')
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
                                                        <h5 class="modal-title">Confirmar Eliminación</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p>¿Está seguro de eliminar el oficio de tipo
                                                            <strong>{{ $oficio->tipo_oficio_label }}</strong>?
                                                        </p>
                                                        <p class="text-muted small">Esta acción eliminará permanentemente el registro.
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
                            <label for="tipo_oficio" class="form-label" data-i18n="oficios.typeOficio">
                                Tipo de Oficio <span class="text-danger">*</span>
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
                                        No. de Oficio <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="numero_oficio" id="numero_oficio"
                                           class="form-control" min="1">
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Contador de Días</label>
                                    <input type="text" id="contador_dias" class="form-control"
                                           readonly value="0/8" style="font-weight: bold; background-color: var(--bg-secondary);">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="dia_solicitado" class="form-label">
                                    Día que se autoriza <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="number" name="dia_solicitado" id="dia_solicitado"
                                           class="form-control" min="1" placeholder="Ingrese día">
                                    <button type="button" class="btn btn-outline-secondary"
                                            id="btnRangoDias" onclick="toggleRango()">
                                        Rango de días
                                    </button>
                                </div>
                            </div>

                            <div id="campo-rango" style="display:none;" class="mb-3">
                                <label for="dia_fin" class="form-label">
                                    Día fin del rango <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="dia_fin" id="dia_fin" class="form-control"
                                       min="1" placeholder="Ingrese día fin del rango">
                                <small class="form-text text-muted">Total de días del rango: <span id="total-dias">0</span></small>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nombres" class="form-label">
                                        Nombres <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="nombres" id="nombres"
                                           class="form-control" placeholder="Ingrese nombres"
                                           style="text-transform: uppercase;">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="apellidos" class="form-label">
                                        Apellidos <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="apellidos" id="apellidos"
                                           class="form-control" placeholder="Ingrese apellidos"
                                           style="text-transform: uppercase;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for=" area_adscripcion" class="form-label">
                                    Área de Adscripción <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="area_adscripcion" id="area_adscripcion"
                                       class="form-control" placeholder="Ingrese área de adscripción"
                                       style="text-transform: uppercase;">
                            </div>

                            <!-- Alert para errores de límite -->
                            <div id="alert-limite-dias" class="alert alert-danger" style="display:none;" role="alert">
                                <i class="bi bi-exclamation-triangle"></i>
                                <span id="mensaje-limite"></span>
                            </div>
                        </div>

                        <!-- Campos para otros tipos (placeholder) -->
                        <div id="campos-otros" class="campos-especificos" style="display:none;">
                            <p class="text-muted">Campos para este tipo de oficio estarán disponibles próximamente.</p>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"
                                data-i18n="actions.cancel">Cancelar</button>
                        <button type="submit" class="btn btn-primary" id="btnGuardar" data-i18n="actions.save">Guardar</button>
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
                        <h5 class="modal-title">Editar Oficio</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Campos para Día Extraordinario -->
                        <div id="edit-campos-dia-extraordinario">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_numero_oficio" class="form-label">
                                        No. de Oficio <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" name="numero_oficio" id="edit_numero_oficio"
                                           class="form-control" min="1">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Días Solicitados</label>
                                    <input type="text" id="edit_dias_info" class="form-control"
                                           readonly style="font-weight: bold; background-color: var(--bg-secondary);">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="edit_dia_solicitado" class="form-label">
                                    Día que se autoriza <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="dia_solicitado" id="edit_dia_solicitado"
                                       class="form-control" min="1">
                            </div>

                            <div id="edit-campo-rango" style="display:none;" class="mb-3">
                                <label for="edit_dia_fin" class="form-label">
                                    Día fin del rango
                                </label>
                                <input type="number" name="dia_fin" id="edit_dia_fin" class="form-control" min="1">
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="edit_nombres" class="form-label">
                                        Nombres <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="nombres" id="edit_nombres"
                                           class="form-control" style="text-transform: uppercase;">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="edit_apellidos" class="form-label">
                                        Apellidos <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="apellidos" id="edit_apellidos"
                                           class="form-control" style="text-transform: uppercase;">
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="edit_area_adscripcion" class="form-label">
                                    Área de Adscripción <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="area_adscripcion" id="edit_area_adscripcion"
                                       class="form-control" style="text-transform: uppercase;">
                            </div>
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

    <!-- PDF Configuration Modal -->
    <div class="modal fade" id="pdfConfigModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" data-i18n="oficios.pdf.title">Configurar PDF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="formPdfConfig">
                        <input type="hidden" id="pdf_oficio_id">

                        <!-- A quien va dirigido -->
                        <div class="mb-4">
                            <label class="form-label">
                                <span data-i18n="oficios.pdf.dirigidoA">A quien va dirigido</span> <span class="text-danger">*</span>
                            </label>
                            <select id="pdf_dirigido" class="form-select mb-2" required>
                                <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione una autoridad...</option>
                            </select>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" id="pdf_dirigido_nombre" class="form-control form-control-sm"
                                           readonly placeholder="Nombre Completo" data-i18n-placeholder="oficios.pdf.nombreCompleto">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="pdf_dirigido_cargo" class="form-control form-control-sm"
                                           readonly placeholder="Cargo" data-i18n-placeholder="oficios.pdf.cargo">
                                </div>
                            </div>
                        </div>

                        <!-- C.c.p. -->
                        <div class="mb-4">
                            <label class="form-label">
                                <span data-i18n="oficios.pdf.ccp">C.c.p. (Copias)</span>
                            </label>
                            <div class="input-group mb-2">
                                <select id="pdf_ccp_select" class="form-select">
                                    <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione una autoridad...</option>
                                </select>
                                <button type="button" class="btn btn-outline-primary" onclick="agregarCCP()">
                                    <i class="bi bi-plus"></i> <span data-i18n="oficios.pdf.agregar">Agregar</span>
                                </button>
                            </div>
                            <div id="pdf_ccp_list" class="border rounded p-2" style="min-height: 80px; max-height: 200px; overflow-y: auto;">
                                <small class="text-muted" id="pdf_ccp_empty" data-i18n="oficios.pdf.sinCopias">Sin copias agregadas</small>
                            </div>
                        </div>

                        <!-- Autoriza -->
                        <div class="mb-4">
                            <label class="form-label">
                                <span data-i18n="oficios.pdf.autoriza">Autoriza</span> <span class="text-danger">*</span>
                            </label>
                            <select id="pdf_autoriza" class="form-select mb-2" required>
                                <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione una autoridad...</option>
                            </select>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" id="pdf_autoriza_nombre" class="form-control form-control-sm"
                                           readonly placeholder="Nombre Completo" data-i18n-placeholder="oficios.pdf.nombreCompleto">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="pdf_autoriza_cargo" class="form-control form-control-sm"
                                           readonly placeholder="Cargo" data-i18n-placeholder="oficios.pdf.cargo">
                                </div>
                            </div>
                        </div>

                        <!-- Elaboró -->
                        <div class="mb-4">
                            <label class="form-label">
                                <span data-i18n="oficios.pdf.elaboro">Elaboró</span> <span class="text-danger">*</span>
                            </label>
                            <select id="pdf_elaboro" class="form-select mb-2" required>
                                <option value="" data-i18n="oficios.pdf.seleccioneAutoridad">Seleccione una autoridad...</option>
                            </select>
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" id="pdf_elaboro_nombre" class="form-control form-control-sm"
                                           readonly placeholder="Nombre Completo" data-i18n-placeholder="oficios.pdf.nombreCompleto">
                                </div>
                                <div class="col-md-6">
                                    <input type="text" id="pdf_elaboro_cargo" class="form-control form-control-sm"
                                           readonly placeholder="Cargo" data-i18n-placeholder="oficios.pdf.cargo">
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnGenerarPDF" disabled onclick="generarPDF()">
                        <i class="bi bi-file-earmark-pdf"></i> <span data-i18n="oficios.pdf.generarPdf">Generar PDF</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let diasUsadosActuales = 0;

        // Search functionality
        document.getElementById('searchOficios').addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            const table = document.getElementById('tablaOficios');
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

            for (let row of rows) {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            }
        });

        // Mostrar/ocultar campos según tipo de oficio
        document.getElementById('tipo_oficio').addEventListener('change', function() {
            const tipo = this.value;

            // Ocultar todos los campos específicos
            document.querySelectorAll('.campos-especificos').forEach(el => {
                el.style.display = 'none';
            });

            // Mostrar campos según tipo
            if (tipo === 'dia_extraordinario') {
                document.getElementById('campos-dia-extraordinario').style.display = 'block';
                cargarDiasDisponibles();
            } else if (tipo === 'pase_salida' || tipo === 'vacaciones') {
                document.getElementById('campos-otros').style.display = 'block';
            }
        });

        // Cargar días disponibles del usuario
        async function cargarDiasDisponibles() {
            try {
                const response = await fetch('/oficios/dias-usados');
                const data = await response.json();
                diasUsadosActuales = data.dias_usados;
                document.getElementById('contador_dias').value = data.contador;
            } catch (error) {
                console.error('Error al cargar días usados:', error);
            }
        }

        // Toggle rango de días
        function toggleRango() {
            const campoRango = document.getElementById('campo-rango');
            const btnRango = document.getElementById('btnRangoDias');
            const diaFin = document.getElementById('dia_fin');

            if (campoRango.style.display === 'none') {
                campoRango.style.display = 'block';
                btnRango.classList.add('active');
                btnRango.textContent = 'Quitar rango';
                diaFin.required = true;
            } else {
                campoRango.style.display = 'none';
                btnRango.classList.remove('active');
                btnRango.textContent = 'Rango de días';
                diaFin.required = false;
                diaFin.value = '';
                document.getElementById('total-dias').textContent = '0';
            }

            calcularDiasYValidar();
        }

        // Calcular días solicitados y validar límite
        function calcularDiasYValidar() {
            const diaInicio = parseInt(document.getElementById('dia_solicitado').value);
            const diaFin = parseInt(document.getElementById('dia_fin').value);
            const alertLimite = document.getElementById('alert-limite-dias');
            const mensajeLimite = document.getElementById('mensaje-limite');
            const btnGuardar = document.getElementById('btnGuardar');

            let diasSolicitados = 0;

            if (diaInicio && diaFin && diaFin >= diaInicio) {
                diasSolicitados = diaFin - diaInicio + 1;
                document.getElementById('total-dias').textContent = diasSolicitados;
            } else if (diaInicio) {
                diasSolicitados = 1;
            }

            const diasDisponibles = 8 - diasUsadosActuales;
            const nuevoTotal = diasUsadosActuales + diasSolicitados;

            // Actualizar contador visual
            if (diasSolicitados > 0) {
                document.getElementById('contador_dias').value = `${nuevoTotal}/8`;
            }

            // Validar límite
            if (diasSolicitados > diasDisponibles) {
                alertLimite.style.display = 'block';
                mensajeLimite.textContent = `No cuenta con suficientes días disponibles. Disponibles: ${diasDisponibles}, solicitados: ${diasSolicitados}`;
                btnGuardar.disabled = true;
            } else {
                alertLimite.style.display = 'none';
                btnGuardar.disabled = false;
            }
        }

        // Event listeners para calcular en tiempo real
        document.getElementById('dia_solicitado').addEventListener('input', calcularDiasYValidar);
        document.getElementById('dia_fin').addEventListener('input', calcularDiasYValidar);

        // Limpiar formulario al cerrar modal
        document.getElementById('createOficioModal').addEventListener('hidden.bs.modal', function () {
            document.getElementById('formCreateOficio').reset();
            document.querySelectorAll('.campos-especificos').forEach(el => {
                el.style.display = 'none';
            });
            document.getElementById('campo-rango').style.display = 'none';
            document.getElementById('btnRangoDias').classList.remove('active');
            document.getElementById('btnRangoDias').textContent = 'Rango de días';
            document.getElementById('alert-limite-dias').style.display = 'none';
            document.getElementById('btnGuardar').disabled = false;
        });

        // Función para editar oficio
        window.editarOficio = function(id, tipo, oficioData) {
            if (tipo === 'dia_extraordinario') {
                // Configurar la acción del formulario
                const formEdit = document.getElementById('formEditOficio');
                formEdit.action = `/oficios/oficios/${id}`;

                // Llenar campos con datos existentes
                document.getElementById('edit_numero_oficio').value = oficioData.numero_oficio || '';
                document.getElementById('edit_dia_solicitado').value = oficioData.dia_solicitado || '';
                document.getElementById('edit_nombres').value = oficioData.nombres || '';
                document.getElementById('edit_apellidos').value = oficioData.apellidos || '';
                document.getElementById('edit_area_adscripcion').value = oficioData.area_adscripcion || '';

                // Manejar rango
                if (oficioData.es_rango && oficioData.dia_fin) {
                    document.getElementById('edit-campo-rango').style.display = 'block';
                    document.getElementById('edit_dia_fin').value = oficioData.dia_fin;
                    document.getElementById('edit_dias_info').value = `Días ${oficioData.dia_solicitado}-${oficioData.dia_fin} (${oficioData.dias_totales} días)`;
                } else {
                    document.getElementById('edit-campo-rango').style.display = 'none';
                    document.getElementById('edit_dia_fin').value = '';
                    document.getElementById('edit_dias_info').value = `Día ${oficioData.dia_solicitado}`;
                }

                // Mostrar modal
                const editModal = new bootstrap.Modal(document.getElementById('editOficioModal'));
                editModal.show();
            }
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
        window.abrirModalPDF = function(oficioId) {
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
        window.agregarCCP = function() {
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
                listContainer.innerHTML = '<small class="text-muted">Sin copias agregadas</small  >';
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
        window.eliminarCCP = function(index) {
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
        window.generarPDF = function() {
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
    </script>
@endsection