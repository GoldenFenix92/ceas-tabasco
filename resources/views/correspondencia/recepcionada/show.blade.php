@extends('layouts.app')

@section('title', 'Correspondencia #' . $correspondencia->id)
@section('page-title', 'Detalle de Correspondencia')

@section('content')
<div class="row">
    <div class="col-md-10 mx-auto">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Correspondencia: {{ $correspondencia->folio }}</h5>
                <div>
                    <a href="{{ route('correspondencia.recepcionada.edit', $correspondencia->id) }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-pencil"></i> Editar
                    </a>
                    <a href="{{ route('correspondencia.recepcionada.index') }}" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Volver
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold text-muted small">Fecha</label>
                        <p>{{ $correspondencia->fecha->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold text-muted small">Tipo</label>
                        <p>{{ $correspondencia->tipo ?? 'N/A' }}</p>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold text-muted small">Remitente</label>
                        <p>{{ $correspondencia->remitente->nombre ?? 'N/A' }}</p>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold text-muted small">Destinatario</label>
                        <p>{{ $correspondencia->destinatario->nombre ?? 'N/A' }}</p>
                    </div>
                </div>

                @if($correspondencia->asunto)
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="fw-bold text-muted small">Asunto</label>
                        <p>{{ $correspondencia->asunto->nombre }}</p>
                    </div>
                </div>
                @endif

                @if($correspondencia->asunto_texto)
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="fw-bold text-muted small">Texto de Asunto</label>
                        <p>{{ $correspondencia->asunto_texto }}</p>
                    </div>
                </div>
                @endif

                @if($correspondencia->comentario)
                <div class="row mb-3">
                    <div class="col-12">
                        <label class="fw-bold text-muted small">Comentario</label>
                        <p>{{ $correspondencia->comentario }}</p>
                    </div>
                </div>
                @endif

                @if($correspondencia->turnados->count() > 0)
                <div class="row">
                    <div class="col-12">
                        <label class="fw-bold text-muted small mb-2">Turnados</label>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nombre</th>
                                        <th>Atender</th>
                                        <th>Comentar</th>
                                        <th>Conocimiento</th>
                                        <th>Archivar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($correspondencia->turnados as $turnado)
                                    <tr>
                                        <td>{{ $turnado->turnado->nombre ?? $turnado->turnado_nombre }}</td>
                                        <td>{!! $turnado->atender ? '<i class="bi bi-check-lg text-success"></i>' : '<i class="bi bi-x-lg text-muted"></i>' !!}</td>
                                        <td>{!! $turnado->comentar ? '<i class="bi bi-check-lg text-success"></i>' : '<i class="bi bi-x-lg text-muted"></i>' !!}</td>
                                        <td>{!! $turnado->conocimiento ? '<i class="bi bi-check-lg text-success"></i>' : '<i class="bi bi-x-lg text-muted"></i>' !!}</td>
                                        <td>{!! $turnado->archivar ? '<i class="bi bi-check-lg text-success"></i>' : '<i class="bi bi-x-lg text-muted"></i>' !!}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @endif

                <div class="row mt-3">
                    <div class="col-12">
                        <label class="fw-bold text-muted small">Registrado</label>
                        <p class="mb-0">{{ $correspondencia->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
