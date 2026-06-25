<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DatabaseManagementController;
use App\Http\Controllers\DatabaseAnalyzerController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FolderController;
use App\Http\Controllers\TrashController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\OficioController;
use App\Http\Controllers\AutoridadController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\Combustible\DirectivoController;
use App\Http\Controllers\Combustible\ChoferController;
use App\Http\Controllers\Combustible\UnidadController;
use App\Http\Controllers\Combustible\AreaSolicitanteController;
use App\Http\Controllers\Combustible\SolicitudCombustibleController;

// Public Routes
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/health', [App\Http\Controllers\HealthController::class, 'index']);

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:3,60');

// Admin Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard')->middleware('permission:view_dashboard_admin');
    Route::get('/users', [AdminController::class, 'users'])->name('users')->middleware('permission:manage_users');
    Route::post('/users/{user}/toggle', [AdminController::class, 'toggleUser'])->name('users.toggle')->middleware('permission:manage_users');
    Route::patch('/users/{user}/update', [AdminController::class, 'updateUser'])->name('users.update')->middleware('permission:manage_users');

    // Permission management routes
    Route::get('/users/{user}/permissions', [PermissionController::class, 'getUserPermissions'])->name('users.permissions.get')->middleware('permission:manage_permissions');
    Route::post('/users/{user}/permissions', [PermissionController::class, 'updateUserPermissions'])->name('users.permissions.update')->middleware('permission:manage_permissions');
    Route::post('/users/{user}/level', [PermissionController::class, 'updateUserLevel'])->name('users.level.update')->middleware('permission:manage_permissions');
    Route::get('/users/{user}/audit-logs', [AdminController::class, 'getUserAuditLogs'])->name('users.audit-logs')->middleware('permission:manage_users');
    Route::delete('/users/{user}', [AdminController::class, 'destroy'])->name('users.destroy')->middleware('permission:manage_users');
    Route::post('/users/{user}/reset-password', [AdminController::class, 'resetPassword'])->name('users.reset-password');


    // Database Management
    Route::get('/database', [DatabaseManagementController::class, 'index'])->name('database.index')->middleware('permission:manage_database');
    Route::post('/database/backup', [DatabaseManagementController::class, 'backup'])->name('database.backup')->middleware('permission:manage_database');
    Route::post('/database/restore', [DatabaseManagementController::class, 'restore'])->name('database.restore')->middleware('permission:manage_database');
    Route::delete('/database/reset', [DatabaseManagementController::class, 'reset'])->name('database.reset')->middleware('permission:manage_database');

    // Database Analyzer
    Route::get('/database/analyzer', [DatabaseAnalyzerController::class, 'index'])->name('database.analyzer')->middleware('permission:manage_database');
    Route::post('/database/analyzer/scan', [DatabaseAnalyzerController::class, 'scan'])->name('database.analyzer.scan')->middleware('permission:manage_database');
    Route::get('/database/analyzer/browse', [DatabaseAnalyzerController::class, 'browse'])->name('database.analyzer.browse')->middleware('permission:manage_database');
    Route::post('/database/analyzer/analyze', [DatabaseAnalyzerController::class, 'analyze'])->name('database.analyzer.analyze')->middleware('permission:manage_database');

    // Storage Management
    Route::get('/storage', [\App\Http\Controllers\UserStorageController::class, 'index'])->name('storage.index');
    Route::put('/storage/{user}', [\App\Http\Controllers\UserStorageController::class, 'update'])->name('storage.update');
});

// User Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('user')->name('user.')->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
});

// Profile Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
});

// Document Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->group(function () {
    Route::get('/documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('/documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('/documents', [DocumentController::class, 'store'])->name('documents.store')->middleware('throttle:10,1');
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::get('/documents/{document}/view', [DocumentController::class, 'view'])->name('documents.view');
    Route::get('/documents/{document}/public-view', [DocumentController::class, 'publicView'])->name('documents.publicView')->middleware('signed');
    Route::post('/documents/{document}/share', [DocumentController::class, 'share'])->name('documents.share');
    Route::put('/documents/{document}/move', [DocumentController::class, 'move'])->name('documents.move');
    Route::delete('/documents/{document}', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Folder Routes
    Route::resource('folders', FolderController::class)->except(['index', 'create', 'edit']);
    Route::post('/folders/{folder}/share', [FolderController::class, 'share'])->name('folders.share');

    // Trash Routes
    Route::get('/trash', [TrashController::class, 'index'])->name('trash.index');
    Route::put('/trash/document/{id}/restore', [TrashController::class, 'restoreDocument'])->name('trash.restore.document');
    Route::put('/trash/folder/{id}/restore', [TrashController::class, 'restoreFolder'])->name('trash.restore.folder');
    Route::delete('/trash/document/{id}/force', [TrashController::class, 'forceDeleteDocument'])->name('trash.force.document');
    Route::delete('/trash/folder/{id}/force', [TrashController::class, 'forceDeleteFolder'])->name('trash.force.folder');
    Route::delete('/trash/empty', [TrashController::class, 'emptyTrash'])->name('trash.empty');
});


// Combustible Routes
Route::middleware(['auth', 'user.enabled'])->prefix('combustible')->name('combustible.')->group(function () {
    // Admin only routes (validation will be in controllers)
    Route::resource('directivos', DirectivoController::class)->middleware('permission:manage_executives');
    Route::resource('choferes', ChoferController::class)->middleware('permission:manage_drivers');
    Route::resource('unidades', UnidadController::class)->middleware('permission:manage_units');
    Route::resource('areas-solicitantes', AreaSolicitanteController::class)->middleware('permission:manage_departments');

    // Solicitudes - All authenticated users
    Route::resource('solicitudes', SolicitudCombustibleController::class);
    Route::get('solicitudes/{id}/pdf', [SolicitudCombustibleController::class, 'generatePdf'])->name('solicitudes.pdf');
    // API Endpoints for dynamic dropdowns
    Route::get('api/directivos', [DirectivoController::class, 'getAll'])->name('api.directivos');
    Route::get('api/choferes', [ChoferController::class, 'getAll'])->name('api.choferes');
    Route::get('api/unidades', [UnidadController::class, 'getAll'])->name('api.unidades');
    Route::get('api/areas', [AreaSolicitanteController::class, 'getAll'])->name('api.areas');
    Route::get('api/directivos/{id}/cargo', [DirectivoController::class, 'getCargo'])->name('api.directivos.cargo');
    Route::get('api/choferes/{id}/cargo', [ChoferController::class, 'getCargo'])->name('api.choferes.cargo');
    Route::get('api/unidades/{inventario}/details', [UnidadController::class, 'getDetails'])->name('api.unidades.details');
});

// Excel to PDF Reports Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('reportes')->name('reportes.')->group(function () {
    Route::get('/', [ReporteController::class, 'index'])->name('index')->middleware('permission:view_reports');
    Route::post('/importar', [ReporteController::class, 'importarExcel'])->name('importar')->middleware('permission:import_excel');
    Route::get('/pdf', [ReporteController::class, 'generarPdf'])->name('pdf')->middleware('permission:generate_reports');
    Route::get('/pdf/{hoja}', [ReporteController::class, 'generarPdfHoja'])->name('pdf_hoja')->middleware('permission:generate_reports');
    Route::delete('/limpiar', [ReporteController::class, 'eliminarDatos'])->name('limpiar')->middleware('permission:manage_database');
    Route::post('/renombrar-hoja', [ReporteController::class, 'renombrarHoja'])->name('renombrar_hoja')->middleware('permission:manage_database');
    Route::delete('/eliminar-hoja/{hoja}', [ReporteController::class, 'eliminarHoja'])->name('eliminar_hoja')->middleware('permission:manage_database');
    Route::put('/row/update/{id}', [ReporteController::class, 'actualizarFila'])->name('row.update')->middleware('permission:manage_database');
    Route::delete('/row/delete/{id}', [ReporteController::class, 'eliminarFila'])->name('row.delete')->middleware('permission:manage_database');
});

// Oficios Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('oficios')->name('oficios.')->group(function () {
    Route::get('/dias-usados-anio', [OficioController::class, 'getDiasUsadosAnio'])->name('dias-usados-anio');
    Route::get('/horas-usadas-mes', [OficioController::class, 'getHorasUsadasMes'])->name('horas-usadas-mes');
    Route::get('/autoridades-pdf', [OficioController::class, 'getAutoridadesParaPDF'])->name('autoridades-pdf');
    Route::get('/{oficio}/generar-pdf', [OficioController::class, 'generarPDF'])->name('generar-pdf');
    Route::get('/', [OficioController::class, 'index'])->name('index');
    Route::get('/create', [OficioController::class, 'create'])->name('create');
    Route::post('/', [OficioController::class, 'store'])->name('store');
    Route::get('/{oficio}', [OficioController::class, 'show'])->name('show');
    Route::get('/{oficio}/edit', [OficioController::class, 'edit'])->name('edit');
    Route::put('/{oficio}', [OficioController::class, 'update'])->name('update');
    Route::delete('/{oficio}', [OficioController::class, 'destroy'])->name('destroy');
});

// Autoridades Routes (Protected)
Route::middleware(['auth', 'user.enabled'])->prefix('autoridades')->name('autoridades.')->group(function () {
    Route::get('/', [AutoridadController::class, 'index'])->name('index');
    Route::post('/', [AutoridadController::class, 'store'])->name('store');
    Route::put('/{autoridad}', [AutoridadController::class, 'update'])->name('update');
    Route::delete('/{autoridad}', [AutoridadController::class, 'destroy'])->name('destroy');
});

// Import Demo Routes
Route::middleware(['auth', 'user.enabled'])->group(function () {
    Route::get('/import-demo', [ImportController::class, 'index'])->name('import.index');
    Route::post('/import-demo/paste', [ImportController::class, 'processPaste'])->name('import.paste');
    Route::delete('/import-demo/delete', [ImportController::class, 'destroy'])->name('import.destroy');

    // Failure Reports Routes
    Route::get('/reports', [ImportController::class, 'dashboard'])->name('reports.index');
    Route::get('/reports/fetch/{table}', [ImportController::class, 'fetchTable'])->name('reports.fetch');
    Route::get('/reports/pdf/{table}', [ImportController::class, 'downloadPdf'])->name('reports.pdf');
    Route::post('/reports/rename', [ImportController::class, 'renameTable'])->name('reports.rename');
    Route::put('/reports/row/update/{table}', [ImportController::class, 'updateRow'])->name('reports.row.update');
    Route::delete('/reports/row/delete/{table}', [ImportController::class, 'deleteRow'])->name('reports.row.delete');
});

// Correspondencia Routes
Route::middleware(['auth', 'user.enabled'])->prefix('correspondencia')->name('correspondencia.')->group(function () {
    // Gestión de Datos
    Route::get('/gestion-datos', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'index'])->name('gestion-datos');
    Route::post('/gestion-datos', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'store'])->name('gestion-datos.store');
    Route::post('/gestion-datos/reorder', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'reorder'])->name('gestion-datos.reorder');
    Route::post('/gestion-datos/sort-by-id', [\App\Http\Controllers\Correspondencia\GestionDatosController::class, 'sortById'])->name('gestion-datos.sort-by-id');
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
