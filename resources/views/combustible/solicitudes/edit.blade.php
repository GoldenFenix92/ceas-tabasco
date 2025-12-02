@extends('layouts.app')

@section('title', 'Editar Solicitud de Combustible')
@section('page-title', 'Editar Solicitud de Combustible')

@section('content')
    <div class="row">
        <div class="col-md-10 mx-auto">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><span data-i18n="actions.edit">Editar Solicitud</span> - {{ $solicitud->folio }}
                        </h5>
                        <span class="badge bg-info">{{ $solicitud->folio }}</span>
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{ route('combustible.solicitudes.update', $solicitud->id) }}" method="POST"
                        id="solicitudForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="area_solicitante_id" class="form-label"><span
                                        data-i18n="forms.requestingArea">Área Solicitante</span> *</label>
                                <select class="form-select" id="area_solicitante_id" name="area_solicitante_id" required>
                                    <option value="" data-i18n="forms.loading">Cargando áreas...</option>
                                </select>
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="fecha" class="form-label"><span data-i18n="forms.date">Fecha</span> *</label>
                                <input type="date" class="form-control" id="fecha" name="fecha" required
                                    value="{{ $solicitud->fecha }}">
                            </div>

                            <div class="col-md-3 mb-3">
                                <label for="monto" class="form-label"><span data-i18n="forms.amount">Monto (MXN)</span>
                                    *</label>
                                <input type="number" step="0.01" class="form-control" id="monto" name="monto" required
                                    value="{{ $solicitud->monto }}">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="unidad_inventario" class="form-label" data-i18n="forms.unitInventory">Inventario
                                    de Unidad</label>
                                <select class="form-select" id="unidad_inventario" name="unidad_id">
                                    <option value="" data-i18n="forms.loading">Cargando unidades...</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="unidad_info" class="form-label" data-i18n="forms.unitInfo">Información de
                                    Unidad</label>
                                <input type="text" class="form-control" id="unidad_info" readonly
                                    data-i18n-placeholder="forms.brand" placeholder="Marca - Modelo">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="distancia_km" class="form-label" data-i18n="forms.distance">Distancia a recorrer
                                    (KM)</label>
                                <input type="number" step="0.01" class="form-control" id="distancia_km" name="distancia_km"
                                    value="{{ $solicitud->distancia_km }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="kilometraje_inicial" class="form-label"
                                    data-i18n="forms.initialMileage">Kilometraje Inicial</label>
                                <input type="number" step="0.01" class="form-control" id="kilometraje_inicial"
                                    name="kilometraje_inicial" value="{{ $solicitud->kilometraje_inicial }}">
                            </div>

                            <div class="col-md-4 mb-3">
                                <label for="kilometraje_final" class="form-label" data-i18n="forms.finalMileage">Kilometraje
                                    Final</label>
                                <input type="number" step="0.01" class="form-control" id="kilometraje_final"
                                    name="kilometraje_final" value="{{ $solicitud->kilometraje_final }}">
                            </div>
                        </div>

                        <hr class="my-4">
                        <h6 data-i18n="forms.activities">Actividades</h6>
                        <div class="mb-3">
                            <div class="input-group">
                                <input type="text" class="form-control text-uppercase" id="nueva_actividad"
                                    data-i18n-placeholder="forms.newActivity" placeholder="Escriba una actividad...">
                                <button type="button" class="btn btn-outline-primary" onclick="agregarActividad()">
                                    <i class="bi bi-plus-circle"></i> <span data-i18n="forms.add">Agregar</span>
                                </button>
                            </div>
                        </div>
                        <ul class="list-group mb-3" id="lista_actividades"></ul>
                        <input type="hidden" name="actividades" id="actividades_input">

                        <hr class="my-4">
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="solicita_tipo" class="form-label"><span data-i18n="forms.requestType">Solicita
                                        (Tipo)</span> *</label>
                                <select class="form-select" id="solicita_tipo" name="solicita_tipo" required>
                                    <option value="" data-i18n="forms.selectType">Seleccione tipo...</option>
                                    <option value="directivo" {{ $solicitud->solicita_tipo == 'directivo' ? 'selected' : '' }}
                                        data-i18n="forms.director">Directivo</option>
                                    <option value="chofer" {{ $solicitud->solicita_tipo == 'chofer' ? 'selected' : '' }}
                                        data-i18n="forms.driver">
                                        Chofer</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="solicita_id" class="form-label"><span data-i18n="forms.requestPerson">Solicita
                                        (Persona)</span> *</label>
                                <select class="form-select" id="solicita_id" name="solicita_id" required>
                                    <option value="" data-i18n="forms.loading">Cargando...</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="solicita_cargo" class="form-label" data-i18n="forms.position">Cargo</label>
                                <input type="text" class="form-control" id="solicita_cargo" readonly
                                    data-i18n-placeholder="forms.autoLoad">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="autoriza_id" class="form-label"><span
                                        data-i18n="forms.authorizeDirector">Autoriza (Directivo)</span> *</label>
                                <select class="form-select" id="autoriza_id" name="autoriza_id" required>
                                    <option value="" data-i18n="forms.loading">Cargando directivos...</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="autoriza_cargo" class="form-label" data-i18n="forms.position">Cargo</label>
                                <input type="text" class="form-control" id="autoriza_cargo" readonly
                                    data-i18n-placeholder="forms.autoLoad">
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label for="recibe_tipo" class="form-label"><span data-i18n="forms.receiveType">Recibe
                                        (Tipo)</span> *</label>
                                <select class="form-select" id="recibe_tipo" name="recibe_tipo" required>
                                    <option value="" data-i18n="forms.selectType">Seleccione tipo...</option>
                                    <option value="directivo" {{ $solicitud->recibe_tipo == 'directivo' ? 'selected' : '' }}
                                        data-i18n="forms.director">
                                        Directivo</option>
                                    <option value="chofer" {{ $solicitud->recibe_tipo == 'chofer' ? 'selected' : '' }}
                                        data-i18n="forms.driver">Chofer
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="recibe_id" class="form-label"><span data-i18n="forms.receivePerson">Recibe
                                        (Persona)</span> *</label>
                                <select class="form-select" id="recibe_id" name="recibe_id" required>
                                    <option value="" data-i18n="forms.loading">Cargando...</option>
                                </select>
                            </div>
                            <div class="col-md-4 mb-3">
                                <label for="recibe_cargo" class="form-label" data-i18n="forms.position">Cargo</label>
                                <input type="text" class="form-control" id="recibe_cargo" readonly
                                    data-i18n-placeholder="forms.autoLoad">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('combustible.solicitudes.index') }}" class="btn btn-secondary"
                                data-i18n="actions.cancel">Cancelar</a>
                            <button type="submit" class="btn btn-primary" data-i18n="actions.save">Actualizar
                                Solicitud</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let actividades = @json($solicitud->actividades->pluck('descripcion')->toArray());
        let directivosData = [];
        let choferesData = [];
        let unidadesData = [];
        let areasData = [];

        const currentData = {
            areaSolicitanteId: {{ $solicitud->area_solicitante_id }},
            unidadId: {{ $solicitud->unidad_id ?? 'null' }},
            solicitaTipo: '{{ $solicitud->solicita_tipo }}',
            solicitaId: {{ $solicitud->solicita_id }},
            autorizaId: {{ $solicitud->autoriza_id }},
            recibeTipo: '{{ $solicitud->recibe_tipo }}',
            recibeId: {{ $solicitud->recibe_id }}
            };

        // Load initial data
        document.addEventListener('DOMContentLoaded', function () {
            loadAreas();
            loadUnidades();
            loadDirectivos();
            loadChoferes();
            actualizarListaActividades();
        });

        // Load areas
        function loadAreas() {
            fetch('{{ route("combustible.api.areas") }}')
                .then(response => response.json())
                .then(data => {
                    areasData = data;
                    const select = document.getElementById('area_solicitante_id');
                    select.innerHTML = '<option value="" data-i18n="forms.selectArea">Seleccione un área...</option>';
                    data.forEach(area => {
                        const option = document.createElement('option');
                        option.value = area.id;
                        option.textContent = area.nombre;
                        if (area.id == currentData.areaSolicitanteId) option.selected = true;
                        select.appendChild(option);
                    });
                    if (window.i18n) window.i18n.applyTranslations();
                });
        }

        // Load unidades
        function loadUnidades() {
            fetch('{{ route("combustible.api.unidades") }}')
                .then(response => response.json())
                .then(data => {
                    unidadesData = data;
                    const select = document.getElementById('unidad_inventario');
                    select.innerHTML = '<option value="" data-i18n="forms.selectUnit">Seleccione una unidad...</option>';
                    data.forEach(unidad => {
                        const option = document.createElement('option');
                        option.value = unidad.id;
                        option.textContent = unidad.inventario;
                        option.dataset.marca = unidad.marca;
                        option.dataset.modelo = unidad.modelo;
                        if (unidad.id == currentData.unidadId) {
                            option.selected = true;
                            document.getElementById('unidad_info').value = `${unidad.marca} - ${unidad.modelo}`;
                        }
                        select.appendChild(option);
                    });
                    if (window.i18n) window.i18n.applyTranslations();
                });
        }

        // Load directivos
        function loadDirectivos() {
            fetch('{{ route("combustible.api.directivos") }}')
                .then(response => response.json())
                .then(data => {
                    directivosData = data;
                    const autorizaSelect = document.getElementById('autoriza_id');
                    autorizaSelect.innerHTML = '<option value="" data-i18n="forms.selectDirector">Seleccione directivo...</option>';
                    data.forEach(directivo => {
                        const option = document.createElement('option');
                        option.value = directivo.id;
                        option.textContent = `${directivo.nombres} ${directivo.apellidos}`;
                        option.dataset.cargo = directivo.cargo;
                        if (directivo.id == currentData.autorizaId) {
                            option.selected = true;
                            document.getElementById('autoriza_cargo').value = directivo.cargo;
                        }
                        autorizaSelect.appendChild(option);
                    });

                    // Load solicita if directivo
                    if (currentData.solicitaTipo === 'directivo') {
                        loadPersonaSelect('solicita', directivosData, currentData.solicitaId);
                    }
                    // Load recibe if directivo
                    if (currentData.recibeTipo === 'directivo') {
                        loadPersonaSelect('recibe', directivosData, currentData.recibeId);
                    }
                    if (window.i18n) window.i18n.applyTranslations();
                });
        }

        // Load choferes
        function loadChoferes() {
            fetch('{{ route("combustible.api.choferes") }}')
                .then(response => response.json())
                .then(data => {
                    choferesData = data;

                    // Load solicita if chofer
                    if (currentData.solicitaTipo === 'chofer') {
                        loadPersonaSelect('solicita', choferesData, currentData.solicitaId);
                    }
                    // Load recibe if chofer
                    if (currentData.recibeTipo === 'chofer') {
                        loadPersonaSelect('recibe', choferesData, currentData.recibeId);
                    }
                    if (window.i18n) window.i18n.applyTranslations();
                });
        }

        function loadPersonaSelect(type, data, selectedId) {
            const select = document.getElementById(`${type}_id`);
            const cargoInput = document.getElementById(`${type}_cargo`);
            select.innerHTML = '<option value="" data-i18n="forms.selectPerson">Seleccione persona...</option>';
            data.forEach(persona => {
                const option = document.createElement('option');
                option.value = persona.id;
                option.textContent = `${persona.nombres} ${persona.apellidos}`;
                option.dataset.cargo = persona.cargo;
                if (persona.id == selectedId) {
                    option.selected = true;
                    cargoInput.value = persona.cargo;
                }
                select.appendChild(option);
            });
            if (window.i18n) window.i18n.applyTranslations();
        }

        // Handle tipo changes for solicita
        document.getElementById('solicita_tipo').addEventListener('change', function () {
            const tipo = this.value;
            const personaSelect = document.getElementById('solicita_id');
            const cargoInput = document.getElementById('solicita_cargo');

            personaSelect.innerHTML = '<option value="" data-i18n="forms.selectPerson">Seleccione persona...</option>';
            cargoInput.value = '';

            const data = tipo === 'directivo' ? directivosData : choferesData;
            data.forEach(persona => {
                const option = document.createElement('option');
                option.value = persona.id;
                option.textContent = `${persona.nombres} ${persona.apellidos}`;
                option.dataset.cargo = persona.cargo;
                personaSelect.appendChild(option);
            });
            if (window.i18n) window.i18n.applyTranslations();
        });

        // Handle tipo changes for recibe
        document.getElementById('recibe_tipo').addEventListener('change', function () {
            const tipo = this.value;
            const personaSelect = document.getElementById('recibe_id');
            const cargoInput = document.getElementById('recibe_cargo');

            personaSelect.innerHTML = '<option value="" data-i18n="forms.selectPerson">Seleccione persona...</option>';
            cargoInput.value = '';

            const data = tipo === 'directivo' ? directivosData : choferesData;
            data.forEach(persona => {
                const option = document.createElement('option');
                option.value = persona.id;
                option.textContent = `${persona.nombres} ${persona.apellidos}`;
                option.dataset.cargo = persona.cargo;
                personaSelect.appendChild(option);
            });
            if (window.i18n) window.i18n.applyTranslations();
        });

        // Auto-load cargo for solicita
        document.getElementById('solicita_id').addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.dataset.cargo) {
                document.getElementById('solicita_cargo').value = selectedOption.dataset.cargo;
            }
        });

        // Auto-load cargo for autoriza  
        document.getElementById('autoriza_id').addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.dataset.cargo) {
                document.getElementById('autoriza_cargo').value = selectedOption.dataset.cargo;
            }
        });

        // Auto-load cargo for recibe
        document.getElementById('recibe_id').addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.dataset.cargo) {
                document.getElementById('recibe_cargo').value = selectedOption.dataset.cargo;
            }
        });

        // Auto-load unidad info
        document.getElementById('unidad_inventario').addEventListener('change', function () {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.dataset.marca) {
                const info = `${selectedOption.dataset.marca} - ${selectedOption.dataset.modelo}`;
                document.getElementById('unidad_info').value = info;
            } else {
                document.getElementById('unidad_info').value = '';
            }
        });

        // Convert text inputs to uppercase
        document.querySelectorAll('.text-uppercase').forEach(input => {
            input.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });
        });

        function agregarActividad() {
            const input = document.getElementById('nueva_actividad');
            const actividad = input.value.trim();

            if (actividad) {
                actividades.push(actividad);
                actualizarListaActividades();
                input.value = '';
            }
        }

        function eliminarActividad(index) {
            actividades.splice(index, 1);
            actualizarListaActividades();
        }

        function actualizarListaActividades() {
            const lista = document.getElementById('lista_actividades');
            lista.innerHTML = '';

            actividades.forEach((act, index) => {
                const li = document.createElement('li');
                li.className = 'list-group-item d-flex justify-content-between align-items-center';
                li.innerHTML = `
                        <span>${act}</span>
                        <button type="button" class="btn btn-sm btn-outline-danger" onclick="eliminarActividad(${index})">
                            <i class="bi bi-trash"></i>
                        </button>
                    `;
                lista.appendChild(li);
            });

            // Update hidden input
            document.getElementById('actividades_input').value = JSON.stringify(actividades);
        }

        // Allow adding activity with Enter key
        document.getElementById('nueva_actividad').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                agregarActividad();
            }
        });

        // Update hidden field before submit
        document.getElementById('solicitudForm').addEventListener('submit', function (e) {
            document.getElementById('actividades_input').value = JSON.stringify(actividades);
        });
    </script>
@endsection