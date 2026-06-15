# Guia para Desarrolladores

## Arquitectura

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/               # Login, registro
│   │   ├── Combustible/        # Modulo de combustible
│   │   ├── Correspondencia/    # Correspondencia recepcionada
│   │   ├── AdminController.php # Dashboard admin
│   │   ├── DatabaseAnalyzerController.php  # Analizador de backups
│   │   ├── DatabaseManagementController.php # Respaldo/restauracion
│   │   ├── DocumentController.php          # Documentos
│   │   ├── FolderController.php            # Carpetas
│   │   ├── ImportController.php            # Importacion Excel
│   │   ├── OficioController.php            # Oficios
│   │   ├── PermissionController.php        # Permisos granulares
│   │   └── ...
│   └── Middleware/
│       └── EnsureUserIsEnabled.php         # Middleware de usuarios habilitados
├── Models/                     # Modelos Eloquent
└── Imports/                    # Clases de importacion Excel
```

## Convenciones

- **PHP**: 8.2+, tipado estricto, named arguments donde sea legible
- **Laravel**: 12, rutas en `routes/web.php`, controladores tipo invocable cuando es una sola accion
- **Frontend**: Bootstrap 5.3, Vanilla JS, Vite 7, Sass
- **BD**: MySQL 8+, migraciones con nombres descriptivos
- **i18n**: Archivo `public/translations.json` con claves anidadas (`nav.dashboard`, `actions.save`)
- **Permisos**: Sistema granular via `PermissionSeeder`, verificado con `@can` y middleware `permission:nombre`

## Configuracion de Entorno

Todas las credenciales se configuran via `.env`:

```env
ADMIN_EMAIL=admin@example.com
TEST_USER_EMAIL=usuario@example.com
APP_DEFAULT_PASSWORD=password_seguro
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_tu_bd
DB_USERNAME=root
DB_PASSWORD=
```

## Comandos Frecuentes

```bash
# Iniciar servidor de desarrollo
php artisan serve

# Compilar assets (dev con hot reload)
npm run dev

# Compilar assets (produccion)
npm run build

# Migraciones + datos iniciales
php artisan migrate:fresh --seed

# Cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Testing
php artisan test
```

## Modulos Principales

### Documentos
- `DocumentController` - CRUD + compartir con otros usuarios
- `FolderController` - Organizacion en carpetas con anidamiento
- Almacenamiento en `storage/app/private/` con `APP_DEFAULT_PASSWORD`

### Combustible
- Controladores en `Controllers/Combustible/`
- Solicitudes con actividades, aprobadores y generacion de PDF
- Catalogos: directivos, choferes, unidades, areas solicitantes

### Base de Datos
- `DatabaseManagementController` - Respaldo/restauracion SQL y CSV
- `DatabaseAnalyzerController` - Analisis de archivos de respaldo
- Los backups se almacenan en `storage/app/private/backups/`

### Reportes
- Importacion de Excel (multi-hoja) con deteccion automatica de estructura
- Edicion inline de datos importados
- Generacion de PDF por hoja o tabla

## Seguridad

- Todas las contraseñas se hashean con Bcrypt (12 rondas)
- CSRF token en todos los formularios
- Las vistas usan `{{ }}` (Blade escapado) para prevenir XSS
- Middleware `user.enabled` verifica que el usuario este habilitado
- Rate limiting en login (5/min), registro (3/hora) y subida de archivos (10/min)
- Permisos granulares por accion y modulo

## Estructura de Vistas

```
resources/views/
├── admin/
│   └── database/
│       ├── index.blade.php      # Gestion de respaldos
│       └── analyzer.blade.php   # Analizador de DB
├── auth/                        # Login, registro
├── combustible/solicitudes/     # Solicitudes de combustible
├── correspondencia/             # Recepcionada, gestion datos
├── documents/                   # Documentos
├── layouts/
│   ├── app.blade.php            # Layout principal (sidebar)
│   └── guest.blade.php          # Layout publico (login)
├── oficios/                     # Oficios
└── reports/                     # Reportes de fallos
```
