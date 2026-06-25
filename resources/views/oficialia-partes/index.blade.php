@extends('layouts.app')

@section('title', 'Oficialía de Partes')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <h2><i class="bi bi-file-earmark-text me-2"></i><span data-i18n="oficialiaPartes.title">Oficialía de Partes</span></h2>
                <p class="text-muted" data-i18n="oficialiaPartes.subtitle">Generar formato de control de correspondencia</p>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 offset-md-3">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-gear me-2"></i><span data-i18n="oficialiaPartes.configTitle">Configuración del Formato</span></h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('correspondencia.oficialia-partes.generate-pdf') }}" method="POST"
                            target="_blank">
                            @csrf

                            <div class="mb-3">
                                <label for="numero_inicial" class="form-label">
                                    <i class="bi bi-hash"></i> <span data-i18n="oficialiaPartes.initialFolio">Número de Folio Inicial</span>
                                </label>
                                <input type="number" class="form-control" id="numero_inicial" name="numero_inicial" min="1"
                                    value="1" required>
                                <small class="form-text text-muted" data-i18n="oficialiaPartes.initialFolioHelp">
                                    Ingrese el número desde el cual comenzará la numeración de folios
                                </small>
                            </div>

                            <div class="mb-3">
                                <label for="cantidad_hojas" class="form-label">
                                    <i class="bi bi-files"></i> <span data-i18n="oficialiaPartes.sheetCount">Cantidad de Hojas</span>
                                </label>
                                <input type="number" class="form-control" id="cantidad_hojas" name="cantidad_hojas" min="1"
                                    max="100" value="14" required>
                                <small class="form-text text-muted" data-i18n="oficialiaPartes.sheetCountHelp">
                                    Ingrese la cantidad de folios a generar (máximo 100)
                                </small>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">
                                    <i class="bi bi-file-pdf me-2"></i><span data-i18n="oficialiaPartes.generatePdf">Generar PDF</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Vista previa de la información -->
                <div class="card mt-3">
                    <div class="card-body">
                        <h6 class="card-title"><i class="bi bi-info-circle me-2"></i><span data-i18n="oficialiaPartes.info">Información</span></h6>
                        <p class="card-text" data-i18n="oficialiaPartes.infoText">
                            El formato generado incluirá una tabla con las siguientes columnas:
                        </p>
                        <ul class="small">
                            <li data-i18n="oficialiaPartes.folioNumber">N° de Folio</li>
                            <li data-i18n="oficialiaPartes.documentDate">Fecha Documento</li>
                            <li data-i18n="oficialiaPartes.documentNumber">N° de documento</li>
                            <li data-i18n="oficialiaPartes.documentType">Tipo de Documento</li>
                            <li data-i18n="oficialiaPartes.receivedDay">Día de Recibido</li>
                            <li data-i18n="oficialiaPartes.sentBy">Enviado por</li>
                            <li data-i18n="oficialiaPartes.position">Cargo o Dpto.</li>
                            <li data-i18n="oficialiaPartes.directedTo">Dirigido a</li>
                            <li data-i18n="oficialiaPartes.subject">Asunto</li>
                            <li data-i18n="oficialiaPartes.turnadoTo">Turnado a</li>
                            <li data-i18n="oficialiaPartes.turnadoDate">Fecha de Turnado</li>
                            <li data-i18n="oficialiaPartes.comments">Comentarios</li>
                        </ul>
                        <p class="mb-0">
                            <strong data-i18n="oficialiaPartes.format">Formato:</strong> <span data-i18n="oficialiaPartes.formatDesc">PDF landscape (horizontal)</span><br>
                            <strong data-i18n="common.header">Encabezado:</strong> <span data-i18n="oficialiaPartes.headerDesc">Logos de Gobierno de Tabasco, Obras Públicas y CEAS</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection