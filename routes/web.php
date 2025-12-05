<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DatabaseManagementController;

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Admin Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard')->middleware('permission:view_dashboard_admin');
    Route::get('/users', [AdminController::class, 'users'])->name('users')->middleware('permission:manage_users');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle')->middleware('permission:manage_users');

    // Permission management routes
    Route::get('/users/{user}/permissions', [\App\Http\Controllers\PermissionController::class, 'getUserPermissions'])->name('users.permissions.get')->middleware('permission:manage_permissions');
    Route::post('/users/{user}/permissions', [\App\Http\Controllers\PermissionController::class, 'updateUserPermissions'])->name('users.permissions.update')->middleware('permission:manage_permissions');
    Route::post('/users/{user}/level', [\App\Http\Controllers\PermissionController::class, 'updateUserLevel'])->name('users.level.update')->middleware('permission:manage_permissions');
    Route::get('/users/{user}/audit-logs', [\App\Http\Controllers\AdminController::class, 'getUserAuditLogs'])->name('users.audit-logs')->middleware('permission:manage_users');
    Route::delete('/users/{user}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('users.destroy')->middleware('permission:manage_users');


    // Database Management
    Route::get('/database', [DatabaseManagementController::class, 'index'])->name('database.index')->middleware('permission:manage_database');
    Route::post('/database/backup', [DatabaseManagementController::class, 'backup'])->name('database.backup')->middleware('permission:manage_database');
    Route::post('/database/backup-env', [DatabaseManagementController::class, 'backupEnv'])->name('database.backup-env')->middleware('permission:manage_database');
    Route::post('/database/restore', [DatabaseManagementController::class, 'restore'])->name('database.restore')->middleware('permission:manage_database');
    Route::delete('/database/reset', [DatabaseManagementController::class, 'reset'])->name('database.reset')->middleware('permission:manage_database');
});

// User Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\UserController::class, 'dashboard'])->name('dashboard');
});

// Profile Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/photo', [\App\Http\Controllers\ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
});

// Document Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->group(function () {
    Route::get('/documents', [\App\Http\Controllers\DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [\App\Http\Controllers\DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [\App\Http\Controllers\DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}/download', [\App\Http\Controllers\DocumentController::class, 'download'])->name('documents.download');
    Route::get('/documents/{document}/view', [\App\Http\Controllers\DocumentController::class, 'view'])->name('documents.view');
    Route::get('/documents/{document}/public-view', [\App\Http\Controllers\DocumentController::class, 'publicView'])->name('documents.publicView')->middleware('signed');
    Route::post('/documents/{document}/share', [\App\Http\Controllers\DocumentController::class, 'share'])->name('documents.share');
    Route::put('/documents/{document}/move', [\App\Http\Controllers\DocumentController::class, 'move'])->name('documents.move');
    Route::delete('/documents/{document}', [\App\Http\Controllers\DocumentController::class, 'destroy'])->name('documents.destroy');

    // Folder Routes
    Route::resource('folders', \App\Http\Controllers\FolderController::class)->except(['index', 'create', 'edit']);
    Route::post('/folders/{folder}/share', [\App\Http\Controllers\FolderController::class, 'share'])->name('folders.share');

    // Trash Routes
    Route::get('/trash', [\App\Http\Controllers\TrashController::class, 'index'])->name('trash.index');
    Route::put('/trash/document/{id}/restore', [\App\Http\Controllers\TrashController::class, 'restoreDocument'])->name('trash.restore.document');
    Route::put('/trash/folder/{id}/restore', [\App\Http\Controllers\TrashController::class, 'restoreFolder'])->name('trash.restore.folder');
    Route::delete('/trash/document/{id}/force', [\App\Http\Controllers\TrashController::class, 'forceDeleteDocument'])->name('trash.force.document');
    Route::delete('/trash/folder/{id}/force', [\App\Http\Controllers\TrashController::class, 'forceDeleteFolder'])->name('trash.force.folder');
    Route::delete('/trash/empty', [\App\Http\Controllers\TrashController::class, 'emptyTrash'])->name('trash.empty');
});


// Combustible Routes
Route::middleware(['auth', 'user.enabled'])->prefix('combustible')->name('combustible.')->group(function () {
    // Admin only routes (validation will be in controllers)
    Route::resource('directivos', \App\Http\Controllers\Combustible\DirectivoController::class)->middleware('permission:manage_executives');
    Route::resource('choferes', \App\Http\Controllers\Combustible\ChoferController::class)->middleware('permission:manage_drivers');
    Route::resource('unidades', \App\Http\Controllers\Combustible\UnidadController::class)->middleware('permission:manage_units');
    Route::resource('areas-solicitantes', \App\Http\Controllers\Combustible\AreaSolicitanteController::class)->middleware('permission:manage_departments');

    // Solicitudes - All authenticated users
    Route::resource('solicitudes', \App\Http\Controllers\Combustible\SolicitudCombustibleController::class);
    Route::get('solicitudes/{id}/pdf', [\App\Http\Controllers\Combustible\SolicitudCombustibleController::class, 'generatePdf'])->name('solicitudes.pdf');
    // API Endpoints for dynamic dropdowns
    Route::get('api/directivos', [\App\Http\Controllers\Combustible\DirectivoController::class, 'getAll'])->name('api.directivos');
    Route::get('api/choferes', [\App\Http\Controllers\Combustible\ChoferController::class, 'getAll'])->name('api.choferes');
    Route::get('api/unidades', [\App\Http\Controllers\Combustible\UnidadController::class, 'getAll'])->name('api.unidades');
    Route::get('api/areas', [\App\Http\Controllers\Combustible\AreaSolicitanteController::class, 'getAll'])->name('api.areas');
    Route::get('api/directivos/{id}/cargo', [\App\Http\Controllers\Combustible\DirectivoController::class, 'getCargo'])->name('api.directivos.cargo');
    Route::get('api/choferes/{id}/cargo', [\App\Http\Controllers\Combustible\ChoferController::class, 'getCargo'])->name('api.choferes.cargo');
    Route::get('api/unidades/{inventario}/details', [\App\Http\Controllers\Combustible\UnidadController::class, 'getDetails'])->name('api.unidades.details');
});

// Correspondencia Routes
Route::middleware(['auth', 'user.enabled'])->prefix('correspondencia')->name('correspondencia.')->group(function () {
    Route::get('/gestion-datos', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'index'])
        ->name('gestion-datos');
    Route::post('/gestion-datos', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'store'])
        ->name('gestion-datos.store');
    Route::put('/gestion-datos/{tipo}/{id}', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'update'])
        ->name('gestion-datos.update');
    Route::delete('/gestion-datos/{tipo}/{id}', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'destroy'])
        ->name('gestion-datos.destroy');
});

// Excel to PDF Reports Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('reportes')->name('reportes.')->group(function () {
    Route::get('/', [\App\Http\Controllers\ReporteController::class, 'index'])->name('index')->middleware('permission:view_reports');
    Route::post('/importar', [\App\Http\Controllers\ReporteController::class, 'importarExcel'])->name('importar')->middleware('permission:import_excel');
    Route::get('/pdf', [\App\Http\Controllers\ReporteController::class, 'generarPdf'])->name('pdf')->middleware('permission:generate_reports');
    Route::get('/pdf/{hoja}', [\App\Http\Controllers\ReporteController::class, 'generarPdfHoja'])->name('pdf_hoja')->middleware('permission:generate_reports');
    Route::delete('/limpiar', [\App\Http\Controllers\ReporteController::class, 'eliminarDatos'])->name('limpiar')->middleware('permission:manage_database');
});

// Import Demo Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/import-demo', [\App\Http\Controllers\ImportController::class, 'index'])->name('import.index');
    Route::post('/import-demo/analyze', [\App\Http\Controllers\ImportController::class, 'analyze'])->name('import.analyze');
    Route::post('/import-demo/process', [\App\Http\Controllers\ImportController::class, 'process'])->name('import.process');
    Route::post('/import-demo/paste', [\App\Http\Controllers\ImportController::class, 'processPaste'])->name('import.paste');
    Route::delete('/import-demo/delete', [\App\Http\Controllers\ImportController::class, 'destroy'])->name('import.destroy');

    // Failure Reports Routes
    Route::get('/reports', [\App\Http\Controllers\ImportController::class, 'dashboard'])->name('reports.index');
    Route::get('/reports/fetch/{table}', [\App\Http\Controllers\ImportController::class, 'fetchTable'])->name('reports.fetch');
    Route::get('/reports/pdf/{table}', [\App\Http\Controllers\ImportController::class, 'downloadPdf'])->name('reports.pdf');
});

// Correspondencia Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('correspondencia')->name('correspondencia.')->group(function () {
    // Gestión de Datos
    Route::get('/gestion-datos', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'index'])->name('gestion-datos');
    Route::post('/gestion-datos', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'store'])->name('gestion-datos.store');
    Route::put('/gestion-datos/{tipo}/{id}', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'update'])->name('gestion-datos.update');
    Route::delete('/gestion-datos/{tipo}/{id}', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'destroy'])->name('gestion-datos.destroy');

    // Correspondencia Recepcionada
    Route::resource('recepcionada', \App\Http\Controllers\Correspondencia\CorrespondenciaRecepcionadaController::class);
    Route::get('/recepcionada/{id}/pdf/{tipo?}', [\App\Http\Controllers\Correspondencia\CorrespondenciaRecepcionadaController::class, 'generatePdf'])->name('recepcionada.pdf');

    // Oficialía de Partes
    Route::prefix('oficialia-partes')->name('oficialia-partes.')->group(function () {
        Route::get('/', [\App\Http\Controllers\OficialiaPartes\OficialiaPartesController::class, 'index'])
            ->name('index')
            ->middleware('permission:view_oficialia_partes');

        Route::post('/generar-pdf', [\App\Http\Controllers\OficialiaPartes\OficialiaPartesController::class, 'generatePdf'])
            ->name('generate-pdf')
            ->middleware('permission:generate_oficialia_partes_pdf');
    });
});


