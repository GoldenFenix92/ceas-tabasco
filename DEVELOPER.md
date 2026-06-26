# Guía para Desarrolladores

## Arquitectura del Proyecto

```
ceas-tabasco/
└── app/
    ├── Filament/
    │   └── Resources/                    # CRUD Filament (15+ recursos)
    │       ├── Oficios/                  #   OficioResource
    │       ├── SolicitudCombustibles/    #   SolicitudCombustibleResource
    │       ├── CorrespondenciaRecepcionadas/
    │       ├── Users/                    #   UserResource
    │       └── ...                       #   Autoridad, Chofer, Directivo, etc.
    ├── Http/
    │   ├── Controllers/
    │   │   ├── Auth/                     # LoginController, RegisterController
    │   │   ├── Combustible/              # SolicitudCombustibleController, etc.
    │   │   ├── Correspondencia/          # CorrespondenciaRecepcionadaController, GestionDatosController
    │   │   ├── OficialiaPartes/          # OficialiaPartesController
    │   │   ├── HealthController.php      # GET /health
    │   │   └── ...                       # Document, Folder, Oficio, Reporte, etc.
    │   ├── Middleware/
    │   │   └── EnsureUserIsEnabled.php   # Verifica usuario habilitado
    │   └── Requests/                     # 27 Form Requests con validación encapsulada
    │       ├── Auth/                     # LoginRequest, RegisterRequest
    │       ├── Combustible/              # Store/Update para cada entidad
    │       ├── Correspondencia/          # Store/Update correspondencia y gestión datos
    │       └── ...                       # Document, Folder, Oficio, Profile, etc.
    ├── Jobs/                             # Queue jobs asíncronos
    │   ├── ProcessExcelImport.php        # Importación Excel en cola
    │   ├── ProcessDatabaseBackup.php     # Backup SQL/CSV en cola
    │   └── ProcessPasteImport.php        # Importación por pegado en cola
    ├── Models/                           # 21 modelos Eloquent
    ├── Providers/
    │   └── Filament/
    │       └── AdminPanelProvider.php     # Config panel /admin
    └── Imports/                          # Clases de importación Excel
```

## Convenciones

### PHP / Laravel
- **PHP 8.2+**, tipado estricto, named arguments donde sea legible
- Controladores tipo invocable para acciones únicas
- Rutas en `routes/web.php` con nombres descriptivos (`combustible.solicitudes.index`)
- Migraciones con nombres descriptivos y sufijo de fecha

### Form Requests
- **Toda validación** encapsulada en Form Request classes, no en controladores
- Método `authorize()` retorna `true` (autorización manejada por middleware)
- Método `rules()` con reglas condicionales donde aplica
- Ubicación: `app/Http/Requests/` por dominio (`Auth/`, `Combustible/`, `Correspondencia/`)

### Filament (Panel Admin)
- Recurso por modelo en `app/Filament/Resources/<Modelo>/`
- Cada recurso con Tabla, Formulario, Páginas (List, Create, Edit) separados
- `--generate` para escaneo automático de columnas de BD
- `AdminPanelProvider` registra recursos via `discoverResources()`
- Notificaciones habilitadas con `->databaseNotifications()`
- Panel en ruta `/admin`

### TypeScript
- Archivos fuente en `resources/js/*.ts`
- `tsconfig.json` con strict mode, ES2020 target, DOM lib
- Vite como transpilador (`noEmit: true`)
- Tipos definidos para: `Window.i18n`, `ThemeManager`, `TranslationSystem`
- Compilación: `npm run dev` / `npm run build`

### Internacionalización (i18n)
- Archivo fuente: `resources/js/translations.json`
- Archivo público: `public/translations.json` (copia servida estáticamente)
- Claves anidadas: `nav.dashboard`, `actions.save`, `notifications.import_success`
- Cambio de idioma en tiempo real via `window.applyTranslations()`
- Notificaciones flash del backend:
  - Mensajes **estáticos** (sin variables): controlador pasa una clave `->with('success', 'notifications.xxx')`
  - Mensajes **dinámicos** (con variables): controlador pasa texto plano `->with('success', "Archivo {$name} procesado")`
  - `app.blade.php` detecta automáticamente si es clave (usa `data-i18n`) o texto plano

### Base de Datos
- MySQL 8+, charset `utf8mb4`
- Migraciones con `->constrained()` para foreign keys
- Tablas soft-delete tienen índice en `deleted_at`
- `created_at` indexado en todas las tablas principales
- Polimórficos: índices compuestos (`[*_tipo, *_id]`)

### Jobs (Cola)
- Todos los jobs usan `database` queue connection
- Aceptan `?int $userId = null` en constructor
- Envían `Filament\Notifications\Notification::sendToDatabase()` al completar o fallar
- Disparados desde controladores con `ProcessX::dispatch(..., userId: auth()->id())`
- Worker: `php artisan queue:work`

### Notificaciones
- Usan `Illuminate\Notifications\DatabaseNotification` (tabla `notifications`)
- Habilitadas en el panel Filament con `->databaseNotifications()`
- Polling automático cada 30s para notificaciones nuevas

## Configuración de Entorno

Variables clave en `.env`:

```env
APP_NAME="Sistema de Gestion"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ceas_tabasco
DB_USERNAME=root
DB_PASSWORD=

ADMIN_EMAIL=admin@submsap.com
TEST_USER_EMAIL=usuario@submsap.com
APP_DEFAULT_PASSWORD=CEAS.DOMCCA

QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=log

TELESCOPE_ENABLED=false          # Deshabilitar en producción
BACKUP_ENABLED=true              # Habilitar backups automáticos
BACKUP_DISK=local
```

## Comandos Esenciales

```bash
# === DESARROLLO ===
php artisan serve                       # Servidor (puerto 8000)
npm run dev                             # Vite hot reload
composer dev                            # Todos: serve + queue + vite + pail

# === QUEUE WORKER ===
php artisan queue:work                  # Procesar jobs (en otra terminal)
php artisan queue:restart               # Reiniciar worker después de deploy

# === FILAMENT ===
php artisan make:filament-resource Modelo --generate   # Nuevo CRUD
php artisan filament:install --panels                  # Publicar assets

# === STATIC ANALYSIS ===
./vendor/bin/phpstan analyse            # PHPStan nivel 5

# === IDE HELPER ===
php artisan ide-helper:generate         # _ide_helper.php
php artisan ide-helper:meta             # .phpstorm.meta.php
php artisan ide-helper:models           # PHPDoc en modelos

# === TESTING ===
php artisan test                        # Todas las pruebas
php artisan test --parallel             # (requiere paratest)

# === MIGRACIONES ===
php artisan migrate:fresh --seed        # Resetear BD + datos iniciales
php artisan make:migration descripcion  # Nueva migración

# === DEPLOY ===
.\deploy.ps1 -Environment production    # Script automatizado
# O manual:
npm run build
composer install --optimize-autoloader --no-dev
php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
php artisan queue:restart
```

## Módulos Principales

### Panel Administrativo (Filament)
- Ruta: `/admin`
- CRUD generados para: Oficio, Autoridad, Chofer, Directivo, Unidad, AreaSolicitante, SolicitudCombustible, CorrespondenciaRecepcionada, Remitente, Destinatario, Asunto, Document, Folder, User
- Cada recurso tiene: Resource + Table + Form + Pages (List, Create, Edit)
- Auto-descubrimiento desde `App\Filament\Resources`

### Documentos
- `DocumentController` — CRUD + compartir con otros usuarios
- `FolderController` — Organización en carpetas con anidamiento
- Almacenamiento en `storage/app/private/`
- Cuota de almacenamiento configurable por usuario
- Papelera con restauración y eliminación forzosa

### Combustible
- Controladores en `Controllers/Combustible/`
- Catálogos: Directivos, Choferes, Unidades, Áreas Solicitantes
- Solicitudes con actividades, aprobadores y generación de PDF
- `SolicitudCombustible` con relaciones polimórficas (`solicita`/`recibe`)
- Folio autogenerado: `COMB-YYYY-NNNN`

### Correspondencia Oficial
- `CorrespondenciaRecepcionada` con catálogos de remitentes, destinatarios, asuntos
- Turnado múltiple con tipos de acción (atender, comentar, conocimiento, archivar)
- Folio autogenerado: `COR-YYYY-NNNN`
- PDF para oficialía de partes con formato oficial

### Oficios
- Tipos: pase de salida, día extraordinario, vacaciones
- Cálculo automático de días/horas disponibles
- Límite: 8 días/año para extraordinarios, 8 horas/mes para pases
- PDF generado dinámicamente con datos del oficio

### Reportes / Importación
- `ProcessExcelImport` (Job) — Importación multi-hoja asíncrona
- `ProcessPasteImport` (Job) — Importación por pegado asíncrona
- Edición inline de filas
- Generación de PDF por hoja o tabla completa

### Base de Datos
- `ProcessDatabaseBackup` (Job) — Backup en SQL o CSV asíncrono
- `DatabaseAnalyzerController` — Análisis de archivos de respaldo
- Backups almacenados en `storage/app/backups/`
- Programación diaria via `routes/console.php`

### Health Check
- `GET /health` — Endpoint público
- Verifica: conexión BD, cache, storage writable, failed jobs
- Retorna `200` si todo OK, `503` si degradado

## Roles y Permisos

El sistema usa un modelo híbrido (roles + permisos directos):

1. **Usuario** → tiene un **Role** → tiene **Permisos**
2. **Usuario** → puede tener **Permisos directos** (granted/revoked)
3. `getAllPermissions()` mergea role + directos - revocados
4. Cache por request (`$_allPermissions`)
5. Admin configurado en `ADMIN_EMAIL` tiene acceso total

Permisos evaluados via:
- `@can('permission_name')` en Blade
- `middleware('permission:name')` en rutas
- `$user->hasPermission('name')` en controladores

## Internacionalización

### Estructura de Claves
```json
{
  "es": {
    "nav": { "dashboard": "Panel" },
    "notifications": { "import_success": "Importación exitosa" }
  },
  "en": {
    "nav": { "dashboard": "Dashboard" },
    "notifications": { "import_success": "Import successful" }
  }
}
```

### Agregar Nuevas Traducciones
1. Añadir claves en `resources/js/translations.json` (ES y EN)
2. Ejecutar `npm run build` para copiar a `public/translations.json`
3. En vistas: usar atributo `data-i18n="nav.dashboard"`
4. En controladores para flashes: retornar clave `'notifications.xxx'`

### Flujo de Notificaciones Flash
```
Controlador: return back()->with('success', 'notifications.import_success')
  ↓
app.blade.php: session('success') → <div data-i18n="notifications.import_success">
  ↓
language.ts: applyTranslations() → reemplaza con texto traducido
  ↓
Si empieza con 'notifications.': usa data-i18n, si no: texto plano directo
```

## Base de Datos

### Convenciones de Migraciones
- Nombres descriptivos: `add_user_id_to_documents_table`
- Foreign keys siempre con `->constrained()`
- Índices en: `deleted_at`, `created_at`, foreign keys, columnas de filtro
- Índices compuestos en columnas polimórficas

### Modelos: Casts Recomendados
```php
protected $casts = [
    'boolean_column' => 'boolean',
    'integer_column' => 'integer',
    'decimal_column' => 'decimal:2',
    'date_column' => 'date',
    'deleted_at' => 'datetime',
];
```

### Soft Deletes
Tablas con soft-delete: oficios, documentos, folders, unidades, choferes, directivos, solicitudes_combustible, autoridades.
Todas tienen índice en `deleted_at`.

## Pruebas

22 tests funcionales en `tests/Feature/`:

| Archivo | Tests | Cobertura |
|---|---|---|
| `AuthTest.php` | 6 | Login, registro, logout, acceso |
| `ProfileTest.php` | 4 | Edición perfil, cambio password |
| `FolderTest.php` | 6 | CRUD carpetas, permisos |
| `DocumentTest.php` | 5 | Subida, movimiento, eliminación |
| `ExampleTest.php` | 1 | Smoke test |

Todas usan `RefreshDatabase` + SQLite in-memory + factories.

## CI/CD

`.github/workflows/ci.yml` se ejecuta en cada `push` a `main` y PRs:

```yaml
jobs:
  lint:
    - Laravel Pint (code style)
  static-analysis:
    - PHPStan (nivel 5)
  test:
    - PHPUnit (22 tests)
```

## Deploy

### Script Automatizado
```powershell
.\deploy.ps1 -Environment production
```

Pasos del script:
1. Copia `.env.production` → `.env`
2. `composer install --optimize-autoloader --no-dev`
3. `npm ci && npm run build`
4. `php artisan migrate --force`
5. `php artisan config:cache`, `route:cache`, `view:cache`, `event:cache`
6. `php artisan queue:restart`

### Requisitos del Servidor
- PHP 8.2+ con extensiones: pdo_mysql, mbstring, openssl, fileinfo, gd, ctype, json, bcmath, zip, pdo_sqlite
- Composer, Node.js 18+, NPM
- MySQL 8.0+ o MariaDB 10.x
- Cola de trabajos activa: `php artisan queue:work --daemon`

### Post-Deploy
- Verificar `GET /health` retorna `200`
- Monitorear `failed_jobs` y Telescope
- Configurar backup automático via `routes/console.php` (01:30 daily)

## Troubleshooting

### Filament no encuentra modelos
Regenera el autoloader: `composer dump-autoload`

### Vite manifest desactualizado
```bash
npm run build
# O limpia: rm public/build/manifest.json && npm run build
```

### Telescope causa lentitud
En producción, deshabilitar con `TELESCOPE_ENABLED=false` en `.env`.

### Jobs fallan
```bash
php artisan queue:failed                # Listar fallidos
php artisan queue:retry all             # Reintentar todos
```

### Permisos de almacenamiento
```bash
# Windows
icacls "storage" /grant Users:F /t
# Linux/Mac
chmod -R 775 storage bootstrap/cache
```
