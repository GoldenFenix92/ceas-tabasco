@extends('layouts.app')

@section('title', 'Mi Perfil')
@section('page-title', 'Mi Perfil')

@section('content')
<div class="row">
    <div class="col-md-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>
</div>

<div class="row">
    <!-- Profile Information -->
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0" data-i18n="profile.profileInfo">Información del Perfil</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data"
                    id="profileForm">
                    @csrf
                    @method('PATCH')

                    <div class="row mb-4">
                        <div class="col-md-4 text-center">
                            <div class="mb-3">
                                @if($user->profile_photo_path)
                                    <img src="{{ asset('storage/' . $user->profile_photo_path) }}" alt="Foto de perfil"
                                        class="rounded-circle img-thumbnail" id="profileImagePreview"
                                        style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <div class="rounded-circle bg-secondary d-flex align-items-center justify-content-center mx-auto"
                                        id="profileImagePreview" style="width: 150px; height: 150px;">
                                        <span
                                            class="text-white display-4">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($user->profile_photo_path)
                                <button type="button" class="btn btn-sm btn-outline-danger mb-2" id="deletePhotoBtn">
                                    <i class="bi bi-trash"></i> <span data-i18n="profile.deletePhoto">Eliminar Foto</span>
                                </button>
                            @endif
                        </div>

                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="photo" class="form-label" data-i18n="profile.photo">Foto de Perfil</label>
                                <input type="file" class="form-control" id="photoInput" accept="image/*">
                                <input type="hidden" name="photo" id="croppedPhoto">
                                <div class="form-text" data-i18n="profile.photoRequirements">Formatos permitidos: JPG,
                                    PNG. Máximo 10MB. Podrás recortar la imagen después de seleccionarla.</div>
                            </div>

                            <div class="mb-3">
                                <label for="name" class="form-label" data-i18n="common.name">Nombre</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name', $user->name) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label" data-i18n="common.email">Correo
                                    Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email', $user->email) }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="categoria" class="form-label" data-i18n="auth.category">Categoría</label>
                                <input type="text" class="form-control" id="categoria" name="categoria"
                                    value="{{ old('categoria', $user->categoria) }}" style="text-transform: uppercase;">
                            </div>

                            <div class="mb-3">
                                <label for="funciones" class="form-label" data-i18n="auth.jobFunctions">Funciones Laborales</label>
                                <textarea class="form-control" id="funciones" name="funciones"
                                    rows="3" style="text-transform: uppercase;">{{ old('funciones', $user->funciones) }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label for="trash_retention_days" class="form-label"
                                    data-i18n="profile.trashRetention">Días de Retención de Papelera</label>
                                <input type="number" class="form-control" id="trash_retention_days"
                                    name="trash_retention_days" min="1" max="30"
                                    value="{{ old('trash_retention_days', $user->trash_retention_days ?? 7) }}"
                                    required>
                                <div class="form-text" data-i18n="profile.trashRetentionHelp">Los archivos eliminados se
                                    conservarán en la papelera por este número de días (1-30).</div>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> <span data-i18n="profile.updateProfile">Actualizar
                                        Perfil</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Update Password -->
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0" data-i18n="profile.changePassword">Cambiar Contraseña</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="current_password" class="form-label" data-i18n="profile.currentPassword">Contraseña
                            Actual</label>
                        <div class="input-group">
                            <input type="password"
                                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                id="current_password" name="current_password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label" data-i18n="profile.newPassword">Nueva
                            Contraseña</label>
                        <div class="input-group">
                            <input type="password"
                                class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                id="password" name="password" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label"
                            data-i18n="profile.confirmPassword">Confirmar Contraseña</label>
                        <div class="input-group">
                            <input type="password" class="form-control" id="password_confirmation"
                                name="password_confirmation" required>
                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-key"></i> <span data-i18n="profile.updatePassword">Cambiar Contraseña</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Photo Form -->
<form id="deletePhotoForm" action="{{ route('profile.photo.delete') }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Crop Modal -->
<div class="modal fade" id="cropModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Recortar Imagen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="img-container">
                    <img id="imageToCrop" src="" style="max-width: 100%;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="cropButton">Recortar y Guardar</button>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        console.log('DOM cargado, inicializando scripts de perfil...');

        // Verificar dependencias
        if (typeof bootstrap === 'undefined') {
            console.error('Bootstrap no está cargado.');
            return;
        }
        if (typeof Cropper === 'undefined') {
            console.error('Cropper.js no está cargado.');
            alert('Error: La librería de recorte de imágenes no se cargó correctamente. Por favor, recarga la página.');
            return;
        }

        // Eliminar foto
        const deletePhotoBtn = document.getElementById('deletePhotoBtn');
        if (deletePhotoBtn) {
            deletePhotoBtn.addEventListener('click', function () {
                if (confirm('¿Estás seguro de que deseas eliminar tu foto de perfil?')) {
                    document.getElementById('deletePhotoForm').submit();
                }
            });
        }

        // Sistema de recorte
        let cropper = null;
        const photoInput = document.getElementById('photoInput');
        const imageToCrop = document.getElementById('imageToCrop');
        const cropModalElement = document.getElementById('cropModal');
        const croppedPhotoInput = document.getElementById('croppedPhoto');
        
        let cropModal = null;
        if (cropModalElement) {
            cropModal = new bootstrap.Modal(cropModalElement, {
                backdrop: 'static',
                keyboard: false
            });
        }

        if (photoInput) {
            photoInput.addEventListener('change', function (e) {
                console.log('Cambio detectado en input');
                const files = e.target.files;
                if (files && files.length > 0) {
                    const file = files[0];
                    console.log('Archivo:', file.name, file.size, 'bytes');

                    if (file.size > 10 * 1024 * 1024) {
                        alert('La imagen es demasiado grande. Máximo 10MB.');
                        photoInput.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function (event) {
                        console.log('Imagen leída, mostrando modal...');
                        imageToCrop.src = event.target.result;
                        
                        if (cropModal) {
                            cropModal.show();
                        } else {
                            console.error('El modal de recorte no se pudo inicializar.');
                        }

                        // Destruir cropper anterior si existe
                        if (cropper) {
                            cropper.destroy();
                            cropper = null;
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }

        if (cropModalElement) {
            cropModalElement.addEventListener('shown.bs.modal', function () {
                console.log('Modal mostrado, inicializando Cropper...');
                cropper = new Cropper(imageToCrop, {
                    aspectRatio: 1,
                    viewMode: 2,
                    responsive: true,
                    autoCropArea: 1,
                    guides: true,
                    center: true,
                    highlight: true,
                    cropBoxMovable: true,
                    cropBoxResizable: true,
                });
                console.log('Cropper inicializado');
            });

            cropModalElement.addEventListener('hidden.bs.modal', function () {
                console.log('Modal oculto, limpiando...');
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                photoInput.value = '';
                imageToCrop.src = '';
            });
        }

        const cropButton = document.getElementById('cropButton');
        if (cropButton) {
            cropButton.addEventListener('click', function () {
                console.log('Recortando imagen...');
                if (!cropper) {
                    alert('Error: El recortador no está listo.');
                    return;
                }

                cropper.getCroppedCanvas({
                    width: 500,
                    height: 500,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high',
                }).toBlob(function (blob) {
                    const reader = new FileReader();
                    reader.readAsDataURL(blob);
                    reader.onloadend = function () {
                        const base64data = reader.result;
                        croppedPhotoInput.value = base64data;
                        console.log('Imagen guardada en input hidden');

                        const profileImagePreview = document.getElementById('profileImagePreview');
                        if (profileImagePreview) {
                            if (profileImagePreview.tagName === 'IMG') {
                                profileImagePreview.src = base64data;
                            } else {
                                // Si era un div con iniciales, reemplazarlo por img
                                const newImg = document.createElement('img');
                                newImg.src = base64data;
                                newImg.className = 'rounded-circle img-thumbnail';
                                newImg.id = 'profileImagePreview';
                                newImg.style.width = '150px';
                                newImg.style.height = '150px';
                                newImg.style.objectFit = 'cover';
                                profileImagePreview.parentNode.replaceChild(newImg, profileImagePreview);
                            }
                        }
                        cropModal.hide();
                    };
                }, 'image/jpeg', 0.9);
            });
        }
    });
</script>
@endsection