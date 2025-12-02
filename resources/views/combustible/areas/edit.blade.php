@extends('layouts.app')

@section('title', 'Editar Área Solicitante')
@section('page-title', 'Editar Área Solicitante')

@section('content')
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0" data-i18n="actions.edit">Editar Área Solicitante</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('combustible.areas-solicitantes.update', $area->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nombre" class="form-label"><span data-i18n="forms.areaName">Nombre del Área</span>
                                *</label>
                            <input type="text" class="form-control text-uppercase" id="nombre" name="nombre"
                                value="{{ $area->nombre }}" data-i18n-placeholder="forms.enterAreaName"
                                placeholder="Ingrese nombre del área" required>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1" {{ $area->activo ? 'checked' : '' }}>
                                <label class="form-check-label" for="activo" data-i18n="status.active">
                                    Área Activa
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('combustible.areas-solicitantes.index') }}" class="btn btn-secondary"
                                data-i18n="actions.cancel">Cancelar</a>
                            <button type="submit" class="btn btn-primary" data-i18n="actions.save">Actualizar Área</button>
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