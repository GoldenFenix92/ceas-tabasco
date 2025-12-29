@extends('layouts.app')

@section('title', isset($currentFolder) ? $currentFolder->name : 'Mis Documentos')
@section('page-title', isset($currentFolder) ? $currentFolder->name : 'Mis Documentos')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                @if(isset($currentFolder))
                    <a href="{{ $currentFolder->parent_id ? route('folders.show', $currentFolder->parent_id) : route('documents.index') }}" class="btn btn-outline-secondary me-3">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <h4 class="mb-0">{{ $currentFolder->name }}</h4>
                @else
                    <h4 class="mb-0" data-i18n="documents.title">Gestión de Documentos</h4>
                @endif
            </div>
            <div>
                <a href="{{ route('oficios.oficios.index') }}" class="btn btn-outline-success me-2">
                    <i class="bi bi-file-earmark-text"></i> <span data-i18n="nav.oficios">Oficios</span>
                </a>
                <a href="{{ route('trash.index') }}" class="btn btn-outline-danger me-2">
                    <i class="bi bi-trash"></i> <span data-i18n="nav.trash">Papelera</span>
                </a>
                <button type="button" class="btn btn-outline-primary me-2" data-bs-toggle="modal" data-bs-target="#createFolderModal">
                    <i class="bi bi-folder-plus"></i> <span data-i18n="documents.newFolder">Nueva Carpeta</span>
                </button>
                <a href="{{ route('documents.create', ['folder' => isset($currentFolder) ? $currentFolder->id : null]) }}" class="btn btn-primary">
                    <i class="bi bi-cloud-upload"></i> <span data-i18n="documents.uploadDocument">Subir Documento</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Storage Usage -->
    @if(!isset($currentFolder))
    <div class="card mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between mb-1">
                <span class="fw-bold"><span data-i18n="documents.storage">Almacenamiento</span> ({{ number_format($usedStorage / 1024, 2) }} MB / {{ number_format($totalStorage / 1024 / 1024, 2) }} GB)</span>
                <span class="text-muted">{{ number_format($storagePercentage, 2) }}%</span>
            </div>
            <div class="progress" style="height: 10px;">
                <div class="progress-bar {{ $storagePercentage > 90 ? 'bg-danger' : ($storagePercentage > 70 ? 'bg-warning' : 'bg-success') }}" 
                     role="progressbar" 
                     style="width: {{ $storagePercentage }}%" 
                     aria-valuenow="{{ $storagePercentage }}" 
                     aria-valuemin="0" 
                     aria-valuemax="100"></div>
            </div>
        </div>
    </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            {{ session('info') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Folders & Documents -->
    <div class="card mb-4">
        <div class="card-header">
            <h5 class="mb-0" data-i18n="{{ isset($currentFolder) ? 'documents.content' : 'documents.myFiles' }}">{{ isset($currentFolder) ? 'Contenido' : 'Mis Archivos' }}</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" data-i18n="common.name">Nombre</th>
                            <th data-i18n="table.description">Descripción</th>
                            <th data-i18n="documents.size">Tamaño</th>
                            <th data-i18n="common.date">Fecha</th>
                            <th class="text-end pe-4" data-i18n="common.actions">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Folders -->
                        @if(isset($folders))
                            @foreach($folders as $folder)
                                <tr>
                                    <td class="ps-4">
                                        <a href="{{ route('folders.show', $folder) }}" class="text-decoration-none">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded p-2 bg-warning-subtle text-warning me-3">
                                                    <i class="bi bi-folder-fill fs-4"></i>
                                                </div>
                                                <h6 class="mb-0 fw-bold">{{ $folder->name }}</h6>
                                            </div>
                                        </a>
                                    </td>
                                    <td>-</td>
                                    <td>-</td>
                                    <td>{{ $folder->created_at->format('d/m/Y H:i') }}</td>
                                    <td class="text-end pe-4">
                                        <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal" data-bs-target="#shareFolderModal{{ $folder->id }}">
                                            <i class="bi bi-share"></i>
                                        </button>

                                        <form action="{{ route('folders.destroy', $folder) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('¿Estás seguro de eliminar esta carpeta y todo su contenido?')"
                                                data-i18n-title="actions.delete" title="Eliminar">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                                <!-- Share Folder Modal -->
                                <div class="modal fade" id="shareFolderModal{{ $folder->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" data-i18n="documents.shareFolder">Compartir Carpeta</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('folders.share', $folder) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <p><span data-i18n="documents.shareWith">Compartir carpeta</span> "<strong>{{ $folder->name }}</strong>" con:</p>
                                                    <div class="mb-3">
                                                        <label for="user_id" class="form-label" data-i18n="documents.selectUser">Seleccionar Usuario</label>
                                                        <select class="form-select" name="user_id" required>
                                                            <option value="" data-i18n="documents.selectAUser">Seleccione un usuario...</option>
                                                            @foreach($users as $user)
                                                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="actions.cancel">Cancelar</button>
                                                    <button type="submit" class="btn btn-primary" data-i18n="actions.share">Compartir</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        <!-- Documents -->
                        @forelse($myDocuments ?? $documents as $document)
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
                                <td>
                                    @if($document->description)
                                        {{ Str::limit($document->description, 50) }}
                                    @else
                                        <span class="fst-italic" data-i18n="documents.noComments">Sin Comentarios</span>
                                    @endif
                                </td>
                                <td>{{ number_format($document->size, 2) }} KB</td>
                                <td>{{ $document->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-end pe-4">
                                    @if(in_array($document->mime_type, ['application/pdf', 'image/jpeg', 'image/png', 'image/gif']))
                                        <button type="button" class="btn btn-sm btn-outline-info me-1"
                                            onclick="viewDocument('{{ route('documents.view', $document) }}', '{{ $document->title }}', '{{ $document->mime_type }}', '{{ URL::temporarySignedRoute('documents.publicView', now()->addMinutes(60), ['document' => $document->id]) }}')">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-outline-warning me-1" data-bs-toggle="modal"
                                        data-bs-target="#shareModal{{ $document->id }}">
                                        <i class="bi bi-share"></i>
                                    </button>

                                    <button type="button" class="btn btn-sm btn-outline-secondary me-1" data-bs-toggle="modal"
                                        data-bs-target="#moveModal{{ $document->id }}">
                                        <i class="bi bi-folder-symlink"></i>
                                    </button>

                                    <a href="{{ route('documents.download', $document) }}"
                                        class="btn btn-sm btn-outline-primary me-1" data-i18n-title="actions.download" title="Descargar">
                                        <i class="bi bi-download"></i>
                                    </a>

                                    <form action="{{ route('documents.destroy', $document) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                            onclick="return confirm('¿Estás seguro de eliminar este documento?')"
                                            data-i18n-title="actions.delete" title="Eliminar">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Share Modal -->
                            <div class="modal fade" id="shareModal{{ $document->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" data-i18n="documents.shareDocument">Compartir Documento</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('documents.share', $document) }}" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <p><span data-i18n="documents.shareWith">Compartir</span> "<strong>{{ $document->title }}</strong>" con:</p>
                                                <div class="mb-3">
                                                    <label for="user_id" class="form-label" data-i18n="documents.selectUser">Seleccionar Usuario</label>
                                                    <select class="form-select" name="user_id" required>
                                                        <option value="" data-i18n="documents.selectAUser">Seleccione un usuario...</option>
                                                        @foreach($users as $user)
                                                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="actions.cancel">Cancelar</button>
                                                <button type="submit" class="btn btn-primary" data-i18n="actions.share">Compartir</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Move Modal -->
                            <div class="modal fade" id="moveModal{{ $document->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" data-i18n="documents.moveDocument">Mover Documento</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('documents.move', $document) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p><span data-i18n="documents.moveTo">Mover</span> "<strong>{{ $document->title }}</strong>" a:</p>
                                                <div class="mb-3">
                                                    <label for="folder_id" class="form-label" data-i18n="documents.selectFolder">Seleccionar Carpeta</label>
                                                    <select class="form-select" name="folder_id">
                                                        <option value="" data-i18n="documents.rootDirectory">Directorio Raíz</option>
                                                        @foreach($allFolders as $f)
                                                            @if($f->id !== $document->folder_id)
                                                                <option value="{{ $f->id }}">{{ $f->name }}</option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="actions.cancel">Cancelar</button>
                                                <button type="submit" class="btn btn-primary" data-i18n="actions.move">Mover</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-folder2-open display-4"></i>
                                        <p class="mt-2" data-i18n="documents.noDocuments">No hay documentos en esta carpeta.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Create Folder Modal -->
    <div class="modal fade" id="createFolderModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" data-i18n="documents.newFolder">Nueva Carpeta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('folders.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="parent_id" value="{{ isset($currentFolder) ? $currentFolder->id : '' }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="name" class="form-label" data-i18n="documents.folderNameLabel">Nombre de la Carpeta</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" data-i18n="actions.cancel">Cancelar</button>
                        <button type="submit" class="btn btn-primary" data-i18n="documents.createFolder">Crear Carpeta</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- View Document Modal -->
    <div class="modal fade" id="viewDocumentModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered">
            <div class="modal-content h-100">
                 <div class="modal-header">
                    <h5 class="modal-title" id="viewDocumentTitle" data-i18n="documents.preview">Vista Previa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-0" style="height: 80vh;">
                    <iframe id="viewDocumentFrame" src="" style="width: 100%; height: 100%; border: none;"></iframe>
                </div>
            </div>
        </div>
    </div>

    <script>
        function viewDocument(url, title, mimeType, publicUrl) {
            const modal = new bootstrap.Modal(document.getElementById('viewDocumentModal'));
            const frame = document.getElementById('viewDocumentFrame');
            const titleEl = document.getElementById('viewDocumentTitle');

            titleEl.textContent = title;
            
            if (mimeType === 'application/pdf') {
                frame.src = publicUrl + '#toolbar=0';
            } else {
                frame.src = publicUrl;
            }
            
            modal.show();
        }
    </script>
@endsection
