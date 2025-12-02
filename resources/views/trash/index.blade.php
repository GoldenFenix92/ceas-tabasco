@extends('layouts.app')

@section('title', 'Papelera de Reciclaje')
@section('page-title', 'Papelera de Reciclaje')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <h4 class="mb-0" data-i18n="trash.title">Papelera de Reciclaje</h4>
            <div>
                <a href="{{ route('documents.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="bi bi-arrow-left"></i> <span data-i18n="actions.back">Volver a Documentos</span>
                </a>
                @if($trashedDocuments->count() > 0 || $trashedFolders->count() > 0)
                    <form action="{{ route('trash.empty') }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger"
                            onclick="return confirm('¿Estás seguro de vaciar la papelera? Esta acción no se puede deshacer.')">
                            <i class="bi bi-trash"></i> <span data-i18n="trash.emptyTrash">Vaciar Papelera</span>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" data-i18n="common.name">Nombre</th>
                            <th data-i18n="common.type">Tipo</th>
                            <th data-i18n="trash.deletedAt">Eliminado el</th>
                            <th class="text-end pe-4" data-i18n="common.actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($trashedFolders as $folder)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded p-2 bg-warning-subtle text-warning me-3">
                                            <i class="bi bi-folder-fill fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold">{{ $folder->name }}</h6>
                                        </div>
                                    </div>
                                </td>
                                <td>Carpeta</td>
                                <td>{{ $folder->deleted_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('trash.restore.folder', $folder->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success me-1"
                                            data-i18n-title="actions.restore" title="Restaurar">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('trash.force.folder', $folder->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Eliminar permanentemente?')"
                                            data-i18n-title="trash.permanentlyDelete" title="Eliminar definitivamente">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @foreach($trashedDocuments as $document)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded p-2 bg-body-secondary me-3 {{ $document->color }}">
                                            <i class="bi {{ $document->icon }} fs-4"></i>
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold">{{ $document->title }}</h6>
                                            <small>{{ $document->mime_type }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>Documento</td>
                                <td>{{ $document->deleted_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('trash.restore.document', $document->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success me-1"
                                            data-i18n-title="actions.restore" title="Restaurar">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('trash.force.document', $document->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('¿Eliminar permanentemente?')"
                                            data-i18n-title="trash.permanentlyDelete" title="Eliminar definitivamente">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                        @if($trashedFolders->isEmpty() && $trashedDocuments->isEmpty())
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="bi bi-trash display-4 mb-3 d-block"></i>
                                        <p class="mb-0" data-i18n="trash.noItems">La papelera está vacía.</p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection