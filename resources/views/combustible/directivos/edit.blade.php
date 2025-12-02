@extends('layouts.app')

@section('title', 'Editar Directivo')
@section('page-title', 'Editar Directivo')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" data-i18n="actions.edit">Editar Directivo</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('combustible.directivos.update', $directivo->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nombres" class="form-label"><span data-i18n="forms.firstName">Nombres</span>
                                *</label>
                            <input type="text" class="form-control text-uppercase" id="nombres" name="nombres"
                                value="{{ $directivo->nombres }}" data-i18n-placeholder="forms.enterFirstName"
                                placeholder="Ingrese nombres" required>
                        </div>

                        <div class="mb-3">
                            <label for="apellidos" class="form-label"><span data-i18n="forms.lastName">Apellidos</span>
                                *</label>
                            <input type="text" class="form-control text-uppercase" id="apellidos" name="apellidos"
                                value="{{ $directivo->apellidos }}" data-i18n-placeholder="forms.enterLastName"
                                placeholder="Ingrese apellidos" required>
                        </div>

                        <div class="mb-3">
                            <label for="cargo" class="form-label"><span data-i18n="forms.position">Cargo</span> *</label>
                            <input type="text" class="form-control text-uppercase" id="cargo" name="cargo"
                                value="{{ $directivo->cargo }}" data-i18n-placeholder="forms.enterPosition"
                                placeholder="Ingrese cargo" required>
                        </div>

                        <div class="mb-3">
                            <label for="unidad" class="form-label" data-i18n="forms.unit">Unidad (Inventario)</label>
                            <input type="text" class="form-control text-uppercase" id="unidad" name="unidad"
                                value="{{ $directivo->unidad }}" data-i18n-placeholder="forms.enterUnit"
                                placeholder="Número de inventario del vehículo">
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('combustible.directivos.index') }}" class="btn btn-secondary"
                                data-i18n="actions.cancel">Cancelar</a>
                            <button type="submit" class="btn btn-primary" data-i18n="actions.save">Actualizar
                                Directivo</button>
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