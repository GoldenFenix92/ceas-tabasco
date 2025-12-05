@extends('layouts.app')

@section('title', 'Oficialía de Partes')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="bi bi-file-earmark-text me-2"></i>Oficialía de Partes</h2>
                <p class="text-muted">Generar formato de control de correspondencia</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Configuración del Formato</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('correspondencia.oficialia-partes.generate-pdf') }}" method="POST"
                            target="_blank">
                            @csrf

                            <div class="mb-3">
                                <label for="numero_inicial" class="form-label">
                                    <i class="bi bi-hash"></i> Número de Folio Inicial
                                </label>
                                <input type="number" class="form-control" id="numero_inicial" name="numero_inicial" min="1"
                                    value="1" required>
                                <small class="form-text text-muted">
                                    Ingrese el número desde el cual comenzará la numeración de folios
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="cantidad_hojas" class="form-label">
                                    <i class="bi bi-files"></i> Cantidad de Hojas
                                </label>
                                <input type="number" class="form-control" id="cantidad_hojas" name="cantidad_hojas" min="1"
                                    max="100" value="14" required>
                                <small class="form-text text-muted">
                                    Ingrese la cantidad de folios a generar (máximo 100)
                                </small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-file-pdf me-2"></i>Generar PDF
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Vista previa de la información -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-info-circle me-2"></i>Información</h6>
                        <p class="card-text">
                            El formato generado incluirá una tabla con las siguientes columnas:
                        </p>
                        <ul class="small">
                            <li>N° de Folio</li>
                            <li>Fecha Documento</li>
                            <li>N° de documento</li>
                            <li>Tipo de Documento</li>
                            <li>Día de Recibido</li>
                            <li>Enviado por</li>
                            <li>Cargo o Dpto.</li>
                            <li>Dirigido a</li>
                            <li>Asunto</li>
                            <li>Turnado a</li>
                            <li>Fecha de Turnado</li>
                            <li>Comentarios</li>
                        </ul>
                        <p class="mb-0">
                            <strong>Formato:</strong> PDF landscape (horizontal)<br>
                            <strong>Encabezado:</strong> Logos de Gobierno de Tabasco, Obras Públicas y CEAS
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection