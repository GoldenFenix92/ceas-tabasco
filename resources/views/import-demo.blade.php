@extends('layouts.app')

@section('title', 'Generador de Tabla de Reporte')

@section('content')
    <div class="container-fluid">
        <div class="card shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3"
                style="background-color: var(--bg-sidebar);">
                <h5 class="mb-0 text-primary"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Generador de Tabla de
                    Reporte</h5>
                <a href="{{ route('reports.index') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left"></i> Volver al Índice
                </a>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success" role="alert">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('import.paste') }}" method="POST" id="pasteForm">
                    @csrf

                    <div class="row">
                        <div class="col-md-4">
                            <!-- Selector de Modo -->
                            <div class="mb-3">
                                <label class="form-label fw-bold" data-i18n="reports.action">Acción:</label>
                                <div class="btn-group w-100" role="group">
                                    <input type="radio" class="btn-check" name="import_mode" id="mode_create" value="create"
                                        checked onchange="toggleMode()">
                                    <label class="btn btn-outline-primary" for="mode_create"
                                        data-i18n="reports.createNew">Crear Nueva</label>

                                    <input type="radio" class="btn-check" name="import_mode" id="mode_append" value="append"
                                        onchange="toggleMode()">
                                    <label class="btn btn-outline-secondary" for="mode_append"
                                        data-i18n="reports.appendData">Anexar Datos</label>
                                </div>
                            </div>

                            <!-- Campos para Crear Nueva Tabla -->
                            <div id="create_fields">
                                <div class="mb-3">
                                    <label for="new_table_name" class="form-label fw-bold">Nombre de la Nueva
                                        Tabla</label>
                                    <input type="text" name="new_table_name" id="new_table_name" class="form-control"
                                        placeholder="Ej: inventario_2024">
                                    <small class="text-muted" data-i18n="reports.willBeCreated">Se creará esta tabla en la
                                        base de datos.</small>
                                </div>

                                <div class="mb-3">
                                    <label for="pasted_headers" class="form-label fw-bold">1. Pegar Encabezados
                                        (Fila 1)</label>
                                    <textarea name="pasted_headers" id="pasted_headers" class="form-control" rows="2"
                                        placeholder="Copia solo la fila de encabezados..."></textarea>
                                </div>
                            </div>

                            <!-- Campos para Anexar a Existente -->
                            <div id="append_fields" style="display: none;">
                                <div class="mb-3">
                                    <label for="target_table" class="form-label fw-bold">Seleccionar Tabla
                                        Existente</label>
                                    <input type="text" name="target_table" id="target_table" class="form-control"
                                        list="tableList" placeholder="Escribe para buscar...">
                                    <small class="text-muted" data-i18n="reports.dataWillBeAppended">Los datos se agregarán
                                        al final de esta tabla.</small>
                                </div>
                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" name="ignore_first_col"
                                        id="ignore_first_col" checked>
                                    <label class="form-check-label" for="ignore_first_col">
                                        Ignorar primera columna (ID/Consecutivo)
                                    </label>
                                    <div class="form-text text-muted" style="font-size: 0.8em;">
                                        Si tus datos copiados incluyen el número de fila o ID, marca esto para que
                                        el sistema genere uno nuevo automáticamente.
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="pasted_data" class="form-label fw-bold">Pegar Datos (Sin
                                    Encabezados)</label>
                                <textarea name="pasted_data" id="pasted_data" class="form-control" rows="10"
                                    placeholder="Copia los datos (sin encabezados)..." required></textarea>
                            </div>

                            <button type="submit" class="btn btn-success w-100" id="submitBtn">
                                <i class="bi bi-table"></i> Crear Tabla e Importar
                            </button>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-bold" data-i18n="reports.automaticPreview">Vista Previa
                                Automática</label>
                            <div class="border rounded p-2 bg-light" style="height: 500px; overflow: auto;">
                                <div id="previewContainer" class="text-center text-muted pt-5">
                                    <p><em>Pega los encabezados y los datos para ver la previsualización...</em></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

                <hr class="my-4 d-print-none">

                {{-- VISOR DE TABLAS IMPORTADAS --}}
                <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
                    <h5 class="mb-0" data-i18n="reports.myImportedTables">Mis Tablas Importadas</h5>
                    <form action="{{ route('import.index') }}" method="GET" class="d-flex w-50">
                        <div class="input-group">
                            <input type="text" name="table" class="form-control" placeholder="Buscar tabla..."
                                value="{{ $search ?? '' }}" list="tableList">
                            <datalist id="tableList">
                                @foreach($tables as $table)
                                    <option value="{{ $table }}">
                                @endforeach
                            </datalist>
                            <button class="btn btn-primary" type="submit">
                                <i class="bi bi-search"></i> Buscar
                            </button>
                        </div>
                    </form>
                </div>

                @if(!empty($suggestions))
                    <div class="alert alert-info d-print-none">
                        <strong data-i18n="reports.didYouMean">¿Quisiste decir...?</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($suggestions as $sug)
                                <li><a href="{{ route('import.index', ['table' => $sug]) }}">{{ $sug }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($selectedTable && $tableData)
                    <div class="card border-primary mb-3 print-border-none">
                        <div class="card-header d-flex justify-content-between align-items-center d-print-none"
                            style="background-color: var(--bg-secondary);">
                            <div>
                                <strong>Tabla: {{ $selectedTable }}</strong>
                                <span class="badge bg-primary ms-2">{{ $tableData->total() }} registros</span>
                            </div>
                            <form action="{{ route('import.destroy') }}" method="POST" class="d-inline"
                                onsubmit="return confirm('¿Estás seguro de que deseas ELIMINAR PERMANENTEMENTE la tabla {{ $selectedTable }}? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="table_name" value="{{ $selectedTable }}">
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Eliminar Tabla
                                </button>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table
                                class="table table-sm table-striped table-hover table-bordered mb-0 align-middle print-table">
                                <thead class="table-dark">
                                    <tr>
                                        @foreach($columns as $col)
                                            <th class="text-uppercase small"
                                                style="white-space: normal !important; vertical-align: middle; min-width: 100px;">
                                                {{ str_replace('_', ' ', $col) }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($tableData as $row)
                                        <tr>
                                            @foreach($columns as $col)
                                                <td>{{ $row->$col }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="card-footer d-print-none border-top-0 py-3" style="background-color: var(--bg-sidebar);">
                            <div class="d-flex justify-content-center">
                                {{ $tableData->appends(['table' => $selectedTable])->links() }}
                            </div>
                        </div>
                    </div>
                @elseif($search && empty($suggestions))
                    <div class="alert alert-warning d-print-none">No se encontró ninguna tabla con ese nombre.</div>
                @elseif(!$search)
                    <div class="alert alert-info text-center d-print-none">
                        Escribe el nombre de una tabla para ver sus datos.
                    </div>
                @endif
            </div>
        </div>
    </div>
    </div>
    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            .card.print-border-none,
            .card.print-border-none * {
                visibility: visible;
            }

            .card.print-border-none {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                border: none !important;
                box-shadow: none !important;
            }

            .d-print-none {
                display: none !important;
            }

            .print-table {
                width: 100% !important;
                font-size: 12pt;
            }

            .print-table th {
                background-color: #333 !important;
                color: white !important;
                -webkit-print-color-adjust: exact;
            }

            @page {
                size: letter;
                margin: 0.5cm;
            }
        }

        /* Dark Mode Styles for Forms */
        [data-theme="dark"] .form-control,
        [data-theme="dark"] textarea.form-control,
        [data-theme="dark"] input.form-control {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            border-color: var(--border-color);
        }

        [data-theme="dark"] .form-control:focus {
            background-color: var(--bg-secondary);
            color: var(--text-primary);
            border-color: #86b7fe;
        }

        [data-theme="dark"] .bg-light {
            background-color: var(--bg-secondary) !important;
        }

        [data-theme="dark"] .border.rounded.p-2.bg-light {
            background-color: var(--bg-primary) !important;
        }

        [data-theme="dark"] .card-header.bg-white {
            background-color: var(--bg-sidebar) !important;
        }
    </style>

    <script>
        function toggleMode() {
            const mode = document.querySelector('input[name="import_mode"]:checked').value;
            const createFields = document.getElementById('create_fields');
            const appendFields = document.getElementById('append_fields');
            const submitBtn = document.getElementById('submitBtn');

            const newTableName = document.getElementById('new_table_name');
            const pastedHeaders = document.getElementById('pasted_headers');
            const targetTable = document.getElementById('target_table');

            if (mode === 'create') {
                createFields.style.display = 'block';
                appendFields.style.display = 'none';
                submitBtn.innerHTML = '<i class="bi bi-table"></i> Crear Tabla e Importar';
                submitBtn.classList.replace('btn-primary', 'btn-success');

                newTableName.required = true;
                pastedHeaders.required = true;
                targetTable.required = false;
            } else {
                createFields.style.display = 'none';
                appendFields.style.display = 'block';
                submitBtn.innerHTML = '<i class="bi bi-plus-circle"></i> Anexar Datos';
                submitBtn.classList.replace('btn-success', 'btn-primary');

                newTableName.required = false;
                pastedHeaders.required = false;
                targetTable.required = true;
            }
            updatePreview();
        }

        function updatePreview() {
            const mode = document.querySelector('input[name="import_mode"]:checked').value;
            const dataInput = document.getElementById('pasted_data').value;
            const container = document.getElementById('previewContainer');

            let headers = [];

            if (mode === 'create') {
                const headersInput = document.getElementById('pasted_headers').value;
                if (!headersInput.trim()) {
                    container.innerHTML = '<p class="text-center text-muted pt-5"><em>Pega al menos los encabezados para comenzar...</em></p>';
                    return;
                }
                headers = headersInput.split('\t');
            } else {
                // In append mode, we don't know the headers yet, so we just show generic headers
                if (!dataInput.trim()) {
                    container.innerHTML = '<p class="text-center text-muted pt-5"><em>Pega los datos para ver la previsualización...</em></p>';
                    return;
                }
                // Estimate column count from first row of data
                const firstRow = dataInput.split('\n')[0];
                const colCount = firstRow.split('\t').length;
                for (let i = 1; i <= colCount; i++) headers.push(`Columna ${i}`);
            }

            // Parse Data
            const rows = dataInput.split('\n');

            let html = '<table class="table table-bordered table-sm table-hover" style="font-size: 0.85rem; background-color: var(--bg-primary);">';

            // Render Headers
            html += '<thead><tr>';
            html += `<th class="bg-light text-center" style="width:40px;">#</th>`;
            headers.forEach(header => {
                html += `<th class="bg-primary text-white">${header}</th>`;
            });
            html += '</tr></thead><tbody>';

            // Render Data
            rows.forEach((row, index) => {
                if (!row.trim()) return;

                const cells = row.split('\t');
                html += '<tr>';
                html += `<th class="bg-light text-center">${index + 1}</th>`;

                for (let i = 0; i < headers.length; i++) {
                    const cellValue = cells[i] || '';
                    html += `<td>${cellValue}</td>`;
                }
                html += '</tr>';
            });

            html += '</tbody></table>';
            container.innerHTML = html;
        }

        document.getElementById('pasted_headers').addEventListener('input', updatePreview);
        document.getElementById('pasted_data').addEventListener('input', updatePreview);
    </script>
@endsection