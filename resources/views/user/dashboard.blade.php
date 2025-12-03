@extends('layouts.app')

@section('title', 'Panel de Usuario')
@section('page-title', 'Mi Panel')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-body">
                    <h4 class="card-title"><span data-i18n="dashboard.welcome">Bienvenido</span>, {{ Auth::user()->name }}
                    </h4>
                    <p class="card-text" data-i18n="dashboard.welcomeMessage">Has iniciado sesión correctamente en el
                        sistema del Gobierno de Tabasco.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <i class="bi bi-person-badge display-4 text-primary mb-3"></i>
                    <h5 class="card-title" data-i18n="auth.myProfile">Mi Perfil</h5>
                    <p class="card-text">Gestiona tu información personal y contraseña.</p>
                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-primary"><span
                            data-i18n="actions.view">Ver</span> <span data-i18n="auth.myProfile">Perfil</span></a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <i class="bi bi-file-earmark-text display-4 text-success mb-3"></i>
                    <h5 class="card-title" data-i18n="nav.myDocuments">Mis Trámites</h5>
                    <p class="card-text">Consulta el estado de tus trámites y solicitudes.</p>
                    <a href="{{ route('documents.index') }}" class="btn btn-outline-success"><span
                            data-i18n="actions.view">Ver</span> <span data-i18n="nav.myDocuments">Trámites</span></a>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <i class="bi bi-bell display-4 text-warning mb-3"></i>
                    <h5 class="card-title">Notificaciones</h5>
                    <p class="card-text">Revisa tus mensajes y avisos importantes.</p>
                    <a href="{{ route('combustible.solicitudes.index') }}" class="btn btn-outline-warning">Ver Avisos</a>
                </div>
            </div>
        </div>
    </div>
@endsection