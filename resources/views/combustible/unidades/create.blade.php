@extends('layouts.app')

@section('title', 'Nueva Unidad')
@section('page-title', 'Nueva Unidad')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" data-i18n="fuel.newUnit">Crear Nueva Unidad (Vehículo)</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('combustible.unidades.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="inventario" class="form-label"><span data-i18n="forms.inventory">Inventario</span> *
                                (debe ser único)</label>
                            <input type="text" class="form-control text-uppercase" id="inventario" name="inventario"
                                data-i18n-placeholder="forms.enterInventory" placeholder="Ingrese número de inventario"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="placa" class="form-label" data-i18n="forms.plate">Placa</label>
                            <input type="text" class="form-control text-uppercase" id="placa" name="placa"
                                data-i18n-placeholder="forms.enterPlate" placeholder="Ingrese placa">
                        </div>

                        <div class="mb-3">
                            <label for="marca" class="form-label"><span data-i18n="forms.brand">Marca</span> *</label>
                            <input type="text" class="form-control text-uppercase" id="marca" name="marca"
                                data-i18n-placeholder="forms.enterBrand" placeholder="Ingrese marca" required>
                        </div>

                        <div class="mb-3">
                            <label for="modelo" class="form-label"><span data-i18n="forms.model">Modelo</span> *</label>
                            <input type="text" class="form-control text-uppercase" id="modelo" name="modelo"
                                data-i18n-placeholder="forms.enterModel" placeholder="Ingrese modelo" required>
                        </div>

                        <div class="mb-3">
                            <label for="serie" class="form-label" data-i18n="forms.serial">Serie</label>
                            <input type="text" class="form-control text-uppercase" id="serie" name="serie"
                                data-i18n-placeholder="forms.enterSerial" placeholder="Ingrese serie">
                        </div>

                        <div class="mb-3">
                            <label for="chofer_id" class="form-label" data-i18n="fields.assignedDriver">Chofer
                                Asignado</label>
                            <select class="form-select" id="chofer_id" name="chofer_id">
                                <option value="">Sin chofer asignado</option>
                                <!-- Los choferes se cargarán dinámicamente -->
                            </select>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('combustible.unidades.index') }}" class="btn btn-secondary"
                                data-i18n="actions.cancel">Cancelar</a>
                            <button type="submit" class="btn btn-primary" data-i18n="actions.save">Guardar Unidad</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Convert all text inputs to uppercase
        document.querySelectorAll('.text-uppercase').forEach(input => {
            input.addEventListener('input', function () {
                this.value = this.value.toUpperCase();
            });
        });
    </script>
@endsection