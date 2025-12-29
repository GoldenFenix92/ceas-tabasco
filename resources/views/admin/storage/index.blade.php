@extends('layouts.app')

@section('title', 'Administración de Almacenamiento')
@section('page-title', 'Administración de Almacenamiento')

@section('content')
    <div class="row mb-4">
        <div class="col-md-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">
                <i class="bi bi-hdd"></i> Límites de Almacenamiento por Usuario
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Usuario</th>
                            <th>Email</th>
                            <th>Documentos</th>
                            <th>Usado</th>
                            <th>Límite</th>
                            <th>Uso</th>
                            <th class="text-end pe-4">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        @if($user->profile_photo_path)
                                            <img src="{{ asset('storage/' . $user->profile_photo_path) }}"
                                                class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center me-2"
                                                style="width: 32px; height: 32px;">
                                                <span class="text-white fw-bold">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                            </div>
                                        @endif
                                        <strong>{{ $user->name }}</strong>
                                    </div>
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge bg-info">{{ $user->documents_count }}</span>
                                </td>
                                <td>{{ number_format($user->storage_used_mb, 2) }} MB</td>
                                <td>
                                    <span class="badge bg-primary">
                                        {{ number_format(($user->storage_limit_mb ?? 51200) / 1024, 2) }} GB
                                    </span>
                                </td>
                                <td style="width: 200px;">
                                    <div class="d-flex align-items-center">
                                        <div class="progress flex-grow-1 me-2" style="height: 20px;">
                                            <div class="progress-bar {{ $user->storage_percentage > 90 ? 'bg-danger' : ($user->storage_percentage > 70 ? 'bg-warning' : 'bg-success') }}"
                                                role="progressbar" style="width: {{ min($user->storage_percentage, 100) }}%">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ number_format($user->storage_percentage, 1) }}%</small>
                                    </div>
                                </td>
                                <td class="text-end pe-4">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                        data-bs-target="#editStorageModal{{ $user->id }}">
                                        <i class="bi bi-pencil"></i> Editar
                                    </button>
                                </td>
                            </tr>

                            <!-- Edit Storage Modal -->
                            <div class="modal fade" id="editStorageModal{{ $user->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar Límite de Almacenamiento</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.storage.update', $user) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <p><strong>Usuario:</strong> {{ $user->name }}</p>
                                                <p class="text-muted mb-3">
                                                    Uso actual: {{ number_format($user->storage_used_mb, 2) }} MB
                                                    ({{ number_format($user->storage_used_mb / 1024, 2) }} GB)
                                                </p>

                                                <div class="mb-3">
                                                    <label for="storage_limit_gb{{ $user->id }}" class="form-label">
                                                        Límite de Almacenamiento (GB)
                                                    </label>
                                                    <input type="number" class="form-control"
                                                        id="storage_limit_gb{{ $user->id }}" min="0.1" max="1024" step="0.1"
                                                        value="{{ number_format(($user->storage_limit_mb ?? 51200) / 1024, 2) }}"
                                                        required>
                                                    <input type="hidden" name="storage_limit_mb"
                                                        id="storage_limit_mb{{ $user->id }}"
                                                        value="{{ $user->storage_limit_mb ?? 51200 }}">
                                                    <div class="form-text">
                                                        Equivalente: <span
                                                            id="mb_display{{ $user->id }}">{{ $user->storage_limit_mb ?? 51200 }}</span>
                                                        MB
                                                    </div>
                                                </div>

                                                <div class="alert alert-info">
                                                    <i class="bi bi-info-circle"></i>
                                                    <strong>Nota:</strong> El límite predeterminado es 50 GB (51200 MB).
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancelar</button>
                                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.getElementById('storage_limit_gb{{ $user->id }}').addEventListener('input', function () {
                                    const gb = parseFloat(this.value) || 0;
                                    const mb = Math.round(gb * 1024);
                                    document.getElementById('storage_limit_mb{{ $user->id }}').value = mb;
                                    document.getElementById('mb_display{{ $user->id }}').textContent = mb;
                                });
                            </script>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-people display-4"></i>
                                        <p class="mt-2">No hay usuarios registrados.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection