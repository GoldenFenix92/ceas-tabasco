@extends('layouts.app')

@section('title', 'Correspondencia Recepcionada')
@section('page-title', 'Control de Correspondencia Recepcionada')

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
            <h5 class="mb-0">Correspondencias Recepcionadas</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#correspondenciaModal"
                onclick="abrirModalNueva()">
                <i class="bi bi-plus-circle"></i> Nueva Correspondencia
            </button>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="busquedaCorrespondencia"
                            placeholder="Buscar por folio, remitente, destinatario, asunto..."
                            oninput="filtrarCorrespondencia(this.value)">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha</th>
                            <th>De</th>
                            <th>Para</th>
                            <th>Asunto</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($correspondencias as $correspondencia)
                            <tr>
                                <td><strong>{{ $correspondencia->folio }}</strong></td>
                                <td>{{ $correspondencia->fecha->format('d/m/Y') }}</td>
                                <td>{{ $correspondencia->remitente ? $correspondencia->remitente->nombre : '-' }}</td>
                                <td>{{ $correspondencia->destinatario ? $correspondencia->destinatario->nombre : '-' }}</td>
                                <td>{{ $correspondencia->asunto_completo ?? '-' }}</td>
                                <td>
                                    <div class="btn-group">
                                        <button type="button" class="btn btn-sm btn-success"
                                            onclick="verPdf({{ $correspondencia->id }})" title="Ver PDF">
                                            <i class="bi bi-file-pdf"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-info text-white"
                                            onclick="editarCorrespondencia({{ $correspondencia->id }})" title="Editar">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form method="POST"
                                            action="{{ route('correspondencia.recepcionada.destroy', $correspondencia->id) }}"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('¿Estás seguro de eliminar esta correspondencia?')"
                                                title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No hay correspondencias registradas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Crear/Editar Correspondencia -->
    <div class="modal fade" id="correspondenciaModal" tabindex="-1" aria-labelledby="correspondenciaModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <form id="formCorrespondencia" method="POST">
                    @csrf
                    <input type="hidden" id="method" name="_method" value="POST">
                    <div class="modal-header">
                        <h5 class="modal-title" id="correspondenciaModalLabel">Nueva Correspondencia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <!-- Columna Izquierda - Datos Principales -->
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">Datos Principales</h6>

                                <div class="mb-3">
                                    <label for="fecha" class="form-label">Fecha <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha" name="fecha" required>
                                </div>

                                <div class="mb-3">
                                    <label for="tipo" class="form-label">Tipo</label>
                                    <input type="text" class="form-control text-uppercase" id="tipo" name="tipo"
                                        style="text-transform: uppercase;">
                                </div>

                                <div class="mb-3">
                                    <label for="remitente_id" class="form-label">De (Remitente)</label>
                                    <select class="form-control" id="remitente_id" name="remitente_id">
                                        <option value="">Seleccione...</option>
                                        @foreach(\App\Models\Remitente::orderBy('nombre')->get() as $remitente)
                                            <option value="{{ $remitente->id }}">{{ $remitente->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="destinatario_id" class="form-label">Para (Destinatario)</label>
                                    <select class="form-control" id="destinatario_id" name="destinatario_id">
                                        <option value="">Seleccione...</option>
                                        @foreach(\App\Models\Destinatario::orderBy('nombre')->get() as $destinatario)
                                            <option value="{{ $destinatario->id }}">{{ $destinatario->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="asunto_id" class="form-label">Asunto</label>
                                    <select class="form-control" id="asunto_id" name="asunto_id">
                                        <option value="">Seleccione o escriba abajo...</option>
                                        @foreach(\App\Models\Asunto::orderBy('nombre')->get() as $asunto)
                                            <option value="{{ $asunto->id }}">{{ $asunto->nombre }}</option>
                                        @endforeach
                                    </select>
                                    <small class="text-white">O escriba el asunto manualmente:</small>
                                    <textarea class="form-control mt-2 text-uppercase" id="asunto_texto" name="asunto_texto"
                                        rows="2" style="text-transform: uppercase;"></textarea>
                                </div>

                                <div class="mb-3">
                                    <label for="comentario" class="form-label">Comentario</label>
                                    <textarea class="form-control text-uppercase" id="comentario" name="comentario" rows="3"
                                        style="text-transform: uppercase;"></textarea>
                                </div>
                            </div>

                            <!-- Columna Derecha - Turnados -->
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3">Turnado A:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 50%;">Destino</th>
                                                <th class="text-center" style="width: 12.5%;">Atender</th>
                                                <th class="text-center" style="width: 12.5%;">Comentar</th>
                                                <th class="text-center" style="width: 12.5%;">Conocim.</th>
                                                <th class="text-center" style="width: 12.5%;">Archivar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="turnadosBody">
                                            @foreach(\App\Models\CorrespondenciaTurnado::getTurnadosDisponibles() as $index => $turnado)
                                                <tr>
                                                    <td style="font-size: 0.85rem;">{{ $turnado }}</td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="turnados[{{ $index }}][atender]" value="1"
                                                            data-turnado="{{ $turnado }}">
                                                        <input type="hidden" name="turnados[{{ $index }}][nombre]"
                                                            value="{{ $turnado }}">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="turnados[{{ $index }}][comentar]" value="1">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="turnados[{{ $index }}][conocimiento]" value="1">
                                                    </td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="turnados[{{ $index }}][archivar]" value="1">
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal PDF Viewer -->
    <div class="modal fade" id="pdfModal" tabindex="-1" aria-labelledby="pdfModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="pdfModalLabel">Vista Previa - Correspondencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="pdfFrame" style="width: 100%; height: calc(100vh - 120px); border: none;"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="imprimirPdf()">
                        <i class="bi bi-printer"></i> Imprimir
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="selectorTipoPdfModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-file-pdf me-2"></i>Seleccionar Tipo de PDF</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3">Seleccione el formato de PDF que desea generar:</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-lg" onclick="generarPdfTipo('con-asunto')">
                            <i class="bi bi-file-text me-2"></i><strong>Con Asunto Completo</strong>
                            <small class="d-block text-muted mt-1">Incluye DE, PARA y detalles del ASUNTO</small>
                        </button>
                        <button type="button" class="btn btn-outline-success btn-lg" onclick="generarPdfTipo('sin-asunto')">
                            <i class="bi bi-file-earmark me-2"></i><strong>Asunto Simplificado</strong>
                            <small class="d-block text-muted mt-1">Incluye DE y PARA con ASUNTO resaltado</small>
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-lg"
                            onclick="generarPdfTipo('asunto-sin-remitente')">
                            <i class="bi bi-file-earmark-text me-2"></i><strong>Solo Asunto</strong>
                            <small class="d-block text-muted mt-1">ASUNTO resaltado sin DE ni PARA</small>
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Forzar mayúsculas en campos de texto
        document.querySelectorAll('.text-uppercase').forEach(input => {
            input.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });
        });

        // Abrir modal para nueva correspondencia
        function abrirModalNueva() {
            document.getElementById('correspondenciaModalLabel').textContent = 'Nueva Correspondencia';
            document.getElementById('formCorrespondencia').action = '{{ route("correspondencia.recepcionada.store") }}';
            document.getElementById('method').value = 'POST';
            document.getElementById('formCorrespondencia').reset();
            // Establecer fecha actual
            document.getElementById('fecha').valueAsDate = new Date();
        }

        // Editar correspondencia (cargar datos via AJAX)
        function editarCorrespondencia(id) {
            document.getElementById('correspondenciaModalLabel').textContent = 'Editar Correspondencia';
            document.getElementById('method').value = 'PUT';

            // Cargar datos via fetch
            fetch(`/correspondencia/recepcionada/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    // Aquí implementarías la lógica para cargar los datos
                    // Por ahora, simplemente redirigiremos
                    window.location.href = `/correspondencia/recepcionada/${id}/edit`;
                });
        }

        // Filtro dinámico de búsqueda
        function filtrarCorrespondencia(valor) {
            const termino = valor.toLowerCase().trim();
            const tbody = document.querySelector('.table-hover tbody');
            if (!tbody) return;
            const trs = tbody.querySelectorAll('tr');
            let visibles = 0;
            trs.forEach(tr => {
                if (tr.querySelector('td[colspan]')) {
                    tr.style.display = !termino ? '' : 'none';
                    return;
                }
                const texto = tr.textContent.toLowerCase();
                const coincide = !termino || texto.includes(termino);
                tr.style.display = coincide ? '' : 'none';
                if (coincide) visibles++;
            });
            const emptyRow = tbody.querySelector('tr.empty-search');
            if (!visibles && trs.length > 0) {
                if (!emptyRow) {
                    const row = document.createElement('tr');
                    row.className = 'empty-search';
                    row.innerHTML = '<td colspan="6" class="text-center text-muted">Sin resultados</td>';
                    tbody.appendChild(row);
                }
            } else if (emptyRow) {
                emptyRow.remove();
            }
        }

        // Variable global para almacenar ID de correspondencia
        let correspondenciaIdActual = null;

        // Abrir modal selector de tipo PDF
        function verPdf(id) {
            correspondenciaIdActual = id;
            const modal = new bootstrap.Modal(document.getElementById('selectorTipoPdfModal'));
            modal.show();
        }

        // Generar PDF del tipo seleccionado
        function generarPdfTipo(tipo) {
            if (!correspondenciaIdActual) {
                window.i18n?.showAlert('Error: No se ha seleccionado una correspondencia', 'error');
                return;
            }
            const pdfUrl = `/correspondencia/recepcionada/${correspondenciaIdActual}/pdf/${tipo}`;
            document.getElementById('pdfFrame').src = pdfUrl;
            const selectorModal = bootstrap.Modal.getInstance(document.getElementById('selectorTipoPdfModal'));
            if (selectorModal) {
                selectorModal.hide();
            }
            const pdfModal = new bootstrap.Modal(document.getElementById('pdfModal'));
            pdfModal.show();
        }


        // Imprimir PDF
        function imprimirPdf() {
            document.getElementById('pdfFrame').contentWindow.print();
        }
    </script>
@endsection