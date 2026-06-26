@extends('layouts.app')

@section('title', 'Correspondencia Recepcionada')
@section('page-title', 'Control de Correspondencia Recepcionada')

@section('content')

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0" data-i18n="correspondence.received">Correspondencias Recepcionadas</h5>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#correspondenciaModal"
                onclick="abrirModalNueva()">
                <i class="bi bi-plus-circle"></i> <span data-i18n="correspondence.newCorrespondence">Nueva Correspondencia</span>
            </button>
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" id="busquedaCorrespondencia"
                            data-i18n-placeholder="correspondence.searchPlaceholder"
                            placeholder="Buscar por folio, remitente, destinatario, asunto..."
                            oninput="filtrarCorrespondencia(this.value)">
                    </div>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th data-i18n="common.folio">Folio</th>
                            <th data-i18n="common.date">Fecha</th>
                            <th data-i18n="common.from">De</th>
                            <th data-i18n="common.to">Para</th>
                            <th data-i18n="common.subject">Asunto</th>
                            <th data-i18n="common.actions">Acciones</th>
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
                                                <td colspan="6" class="text-center" data-i18n="correspondence.noCorrespondence">No hay correspondencias registradas</td>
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
                        <h5 class="modal-title" id="correspondenciaModalLabel" data-i18n="correspondence.newCorrespondence">Nueva Correspondencia</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3" data-i18n="correspondence.mainData">Datos Principales</h6>

                                <div class="mb-3">
                                    <label for="fecha" class="form-label"><span data-i18n="common.date">Fecha</span> <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha" name="fecha" required>
                                </div>

                                <div class="mb-3">
                                    <label for="tipo" class="form-label" data-i18n="correspondence.type">Tipo</label>
                                    <input type="text" class="form-control text-uppercase" id="tipo" name="tipo"
                                        style="text-transform: uppercase;">
                                </div>

                                <div class="mb-3">
                                    <label for="remitente_id" class="form-label"><span data-i18n="common.from">De</span> (Remitente)</label>
                                    <select class="form-control" id="remitente_id" name="remitente_id">
                                        <option value="">Seleccione...</option>
                                        @foreach(\App\Models\Remitente::orderBy('nombre')->get() as $remitente)
                                            <option value="{{ $remitente->id }}">{{ $remitente->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="destinatario_id" class="form-label"><span data-i18n="common.to">Para</span> (Destinatario)</label>
                                    <select class="form-control" id="destinatario_id" name="destinatario_id">
                                        <option value="">Seleccione...</option>
                                        @foreach(\App\Models\Destinatario::orderBy('nombre')->get() as $destinatario)
                                            <option value="{{ $destinatario->id }}">{{ $destinatario->nombre }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="asunto_id" class="form-label" data-i18n="common.subject">Asunto</label>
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
                                    <label for="comentario" class="form-label" data-i18n="correspondence.comment">Comentario</label>
                                    <textarea class="form-control text-uppercase" id="comentario" name="comentario" rows="3"
                                        style="text-transform: uppercase;"></textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <h6 class="border-bottom pb-2 mb-3" data-i18n="correspondence.turnadoTo">Turnado A:</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm table-bordered">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 50%;" data-i18n="correspondence.destination">Destino</th>
                                                <th class="text-center" style="width: 12.5%;" data-i18n="correspondence.attend">Atender</th>
                                                <th class="text-center" style="width: 12.5%;" data-i18n="correspondence.commentLabel">Comentar</th>
                                                <th class="text-center" style="width: 12.5%;" data-i18n="correspondence.knowledge">Conocim.</th>
                                                <th class="text-center" style="width: 12.5%;" data-i18n="correspondence.archive">Archivar</th>
                                            </tr>
                                        </thead>
                                        <tbody id="turnadosBody">
                                            @foreach($turnados as $index => $turnado)
                                                <tr>
                                                    <td style="font-size: 0.85rem;">{{ $turnado->nombre }}</td>
                                                    <td class="text-center">
                                                        <input type="checkbox" class="form-check-input"
                                                            name="turnados[{{ $index }}][atender]" value="1"
                                                            data-turnado="{{ $turnado->nombre }}">
                                                        <input type="hidden" name="turnados[{{ $index }}][turnado_id]"
                                                            value="{{ $turnado->id }}">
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
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="common.cancel">Cancelar</button>
                        <button type="submit" class="btn btn-primary" data-i18n="common.save">Guardar</button>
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
                    <h5 class="modal-title" id="pdfModalLabel" data-i18n="correspondence.preview">Vista Previa - Correspondencia</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0">
                    <iframe id="pdfFrame" style="width: 100%; height: calc(100vh - 120px); border: none;"></iframe>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="common.close">Cerrar</button>
                    <button type="button" class="btn btn-primary" onclick="imprimirPdf()">
                        <i class="bi bi-printer"></i> <span data-i18n="common.print">Imprimir</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="selectorTipoPdfModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-file-pdf me-2"></i><span data-i18n="correspondence.selectPdfType">Seleccionar Tipo de PDF</span></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted mb-3" data-i18n="correspondence.selectFormat">Seleccione el formato de PDF que desea generar:</p>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-primary btn-lg" onclick="generarPdfTipo('con-asunto')">
                            <i class="bi bi-file-text me-2"></i><strong data-i18n="correspondence.fullSubject">Con Asunto Completo</strong>
                            <small class="d-block text-muted mt-1" data-i18n="correspondence.fullSubjectDesc">Incluye DE, PARA y detalles del ASUNTO</small>
                        </button>
                        <button type="button" class="btn btn-outline-success btn-lg" onclick="generarPdfTipo('sin-asunto')">
                            <i class="bi bi-file-earmark me-2"></i><strong data-i18n="correspondence.simplifiedSubject">Asunto Simplificado</strong>
                            <small class="d-block text-muted mt-1" data-i18n="correspondence.simplifiedSubjectDesc">Incluye DE y PARA con ASUNTO resaltado</small>
                        </button>
                        <button type="button" class="btn btn-outline-warning btn-lg"
                            onclick="generarPdfTipo('asunto-sin-remitente')">
                            <i class="bi bi-file-earmark-text me-2"></i><strong data-i18n="correspondence.onlySubject">Solo Asunto</strong>
                            <small class="d-block text-muted mt-1" data-i18n="correspondence.onlySubjectDesc">ASUNTO resaltado sin DE ni PARA</small>
                        </button>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="common.cancel">Cancelar</button>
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
            document.getElementById('formCorrespondencia').action = `/correspondencia/recepcionada/${id}`;

            // Cargar datos via fetch
            fetch(`/correspondencia/recepcionada/${id}/edit`, {
                headers: { 'Accept': 'application/json' }
            })
                .then(response => {
                    if (!response.ok) throw new Error('Error al cargar');
                    return response.json();
                })
                .then(data => {
                    document.getElementById('fecha').value = data.fecha;
                    document.getElementById('tipo').value = data.tipo || '';
                    document.getElementById('remitente_id').value = data.remitente_id || '';
                    document.getElementById('destinatario_id').value = data.destinatario_id || '';
                    document.getElementById('asunto_id').value = data.asunto_id || '';
                    document.getElementById('asunto_texto').value = data.asunto_texto || '';
                    document.getElementById('comentario').value = data.comentario || '';

                    // Reset turnado checkboxes
                    document.querySelectorAll('#turnadosBody input[type="checkbox"]').forEach(cb => cb.checked = false);

                    // Set turnado checkboxes based on existing data
                    if (data.turnados && data.turnados.length) {
                        data.turnados.forEach(t => {
                            const hiddenInput = document.querySelector(
                                `#turnadosBody input[name$="[turnado_id]"][value="${t.turnado_id}"]`
                            );
                            if (hiddenInput) {
                                const tr = hiddenInput.closest('tr');
                                if (t.atender) tr.querySelector('input[name$="[atender]"]').checked = true;
                                if (t.comentar) tr.querySelector('input[name$="[comentar]"]').checked = true;
                                if (t.conocimiento) tr.querySelector('input[name$="[conocimiento]"]').checked = true;
                                if (t.archivar) tr.querySelector('input[name$="[archivar]"]').checked = true;
                            }
                        });
                    }

                    const modal = new bootstrap.Modal(document.getElementById('correspondenciaModal'));
                    modal.show();
                })
                .catch(error => {
                    console.error(error);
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