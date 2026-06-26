# Sistema de Gestión Administrativa

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?style=for-the-badge&logo=php&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-5.7-3178C6?style=for-the-badge&logo=typescript&logoColor=white)
![Filament](https://img.shields.io/badge/Filament-5.6-EBB304?style=for-the-badge&logo=filament&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**Sistema integral de gestión administrativa del Gobierno del Estado de Tabasco**

[Instalación](#-instalación) • [Características](#-características) • [Tecnologías](#-tecnologías) • [Desarrollo](#-desarrollo) • [Documentación](#-documentación)

</div>

---

## Demo / Portafolio

> **Enlace directo:** [github.com/GoldenFenix92/ceas-tabasco](https://github.com/GoldenFenix92/ceas-tabasco)

Esta versión incluye datos demo precargados (correspondencias, oficios, documentos, solicitudes de combustible, catálogos) para que puedas explorar todas las funcionalidades del sistema sin necesidad de configurar una base de datos MySQL.

### Requisitos
- **PHP** >= 8.2 (compatible con 8.5+)
- **Composer** >= 2.0
- **Node.js** >= 18.x + NPM

### Setup (3 minutos)

```bash
# 1. Clonar
git clone https://github.com/GoldenFenix92/ceas-tabasco.git
cd ceas-tabasco

# 2. Copiar configuración demo
copy .env.example .env

# 3. Generar key
php artisan key:generate

# 4. Crear base de datos SQLite
type nul > database\database.sqlite

# 5. Instalar dependencias
composer install
npm install && npm run build

# 6. Migrar + seed (crea tablas + datos demo)
php artisan migrate:fresh --seed

# 7. Iniciar servidor
php artisan serve
```

Luego abre **http://localhost:8000** e inicia sesión con:

| Rol | Email | Contraseña |
|---|---|---|
| **Administrador** | `admin@ceas-demo.com` | `password123` |
| **Usuario de prueba** | `usuario@ceas-demo.com` | `password123` |

> El usuario de prueba está deshabilitado por defecto. Para habilitarlo, cambia `enabled = true` en la tabla `users` o usa el administrador.

### Lo que incluye la demo
- **Correspondencia oficial**: 10 registros con turnados múltiples y tipos de acción
- **Oficios**: 5 oficios (día extraordinario, pase de salida, vacaciones)
- **Documentos**: 5 archivos organizados en 3 carpetas
- **Solicitudes de combustible**: 3 solicitudes con actividades
- **Catálogos**: turnados, remitentes, destinatarios, asuntos, unidades, choferes, directivos
- **Panel Filament**: CRUD completo en `/admin`
- **Internacionalización ES/EN**: cambio de idioma en tiempo real

## Descripción

Aplicación web para la Contraloría del Estado de Tabasco que integra gestión de documentos, solicitudes de combustible, oficios, correspondencia oficial, importación de datos, y un panel administrativo moderno con Filament.

## Características

### Panel Administrativo (Filament)
- CRUD completo para 15+ modelos con generación automática
- Tablas con búsqueda, filtros y ordenamiento
- Notificaciones en base de datos con polling en tiempo real
- Panel en `/admin` con autenticación separada

### Gestión de Documentos
- Creación y organización de documentos por carpetas
- Compartición entre usuarios
- Papelera con restauración
- Control de almacenamiento por usuario (cuotas)

### Solicitudes de Combustible
- Catálogos: áreas solicitantes, unidades, choferes, directivos
- Solicitudes con actividades detalladas y aprobadores
- Generación de PDF con formato oficial

### Correspondencia Oficial
- Recepción, turnado y gestión de correspondencia
- Catálogos de remitentes, destinatarios, asuntos y turnados
- Generación de PDF para oficialía de partes

### Oficios
- Control de oficios con tipos (pase de salida, día extraordinario, vacaciones)
- Cálculo automático de días/horas disponibles por usuario

### Importación de Datos
- Importación multi-hoja desde Excel (.xlsx)
- Importación por pegado de datos (desde Excel/Google Sheets)
- Edición inline de datos importados
- Generación de reportes en PDF por hoja

### Internacionalización (i18n)
- Sistema completo de traducciones ES/EN
- Cambio de idioma en tiempo real
- Claves anidadas en `translations.json`
- Soporte para notificaciones flash traducidas desde el backend

### Autenticación y Permisos
- Roles y permisos granulares con asignación flexible
- Middleware `permission:nombre` y `@can` en vistas
- Cache de permisos por usuario (role + directos + revocados)
- Rate limiting en login (5/min), registro (3/hora), subidas (10/min)

### Procesos Asíncronos (Jobs)
- Importación de Excel en segundo plano
- Backup de base de datos (SQL/CSV) en cola
- Importación por pegado de datos asíncrona
- Notificaciones al usuario al completar/fallar (Filament database notifications)

### Interfaz de Usuario
- Tema claro/oscuro con persistencia
- Sidebar colapsable con estado recordado
- Diseño responsive y mobile-friendly
- Tipografía Montserrat (identidad visual)

## Tecnologías

### Backend
| Tecnología | Versión | Propósito |
|---|---|---|
| **Laravel** | 12.0 | Framework PHP |
| **PHP** | 8.5+ | Lenguaje de programación |
| **MySQL** | 8.0+ | Base de datos |
| **Filament** | 5.6 | Panel administrativo CRUD |
| **Larastan** | 3.10 | Static analysis (PHPStan) |
| **Laravel Telescope** | 5.20 | Debugging y monitoreo |
| **Spatie Backup** | 10.3 | Backup de base de datos |
| **Laravel IDE Helper** | 3.7 | Autocompletado IDE |
| **Laravel DomPDF** | — | Generación de PDFs |
| **Maatwebsite Excel** | — | Importación/exportación Excel |
| **Laravel Tinker** | — | REPL interactivo |
| **Laravel Pail** | — | Logs en tiempo real |

### Frontend
| Tecnología | Versión | Propósito |
|---|---|---|
| **TypeScript** | 5.7 | Lenguaje tipado |
| **Bootstrap** | 5.3 | Framework CSS |
| **Vite** | 7 | Build tool |
| **Sass** | — | Preprocesador CSS |

### Desarrollo y DevOps
| Herramienta | Propósito |
|---|---|
| **PHPStan** | Análisis estático (nivel 5) |
| **Laravel Pint** | Code style fixer |
| **PHPUnit** | Testing framework |
| **GitHub Actions** | CI automatizado |
| **Composer** | Gestor de dependencias PHP |
| **NPM** | Gestor de paquetes JavaScript |

## Requisitos del Sistema

- **PHP**: >= 8.2 (compatible con PHP 8.5)
- **Composer**: >= 2.0
- **Node.js**: >= 18.x
- **NPM**: >= 9.x
- **MySQL/MariaDB**: >= 8.0 / 10.x
- **XAMPP** (recomendado para desarrollo local en Windows)

### Extensiones PHP Requeridas
- PDO MySQL (`ext-pdo_mysql`)
- mbstring (`ext-mbstring`)
- OpenSSL (`ext-openssl`)
- Fileinfo (`ext-fileinfo`)
- GD (`ext-gd`)
- Ctype (`ext-ctype`)
- JSON (`ext-json`)
- BCMath (`ext-bcmath`)
- ZIP (`ext-zip`)
- PDO SQLite (`ext-pdo_sqlite`)

> Versiones recientes de PHP (8.4+) pueden requerir habilitar `ext-zip` y `ext-pdo_sqlite` manualmente en `php.ini`.

## Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/GoldenFenix92/ceas-tabasco.git
cd ceas-tabasco
```

### 2. Instalar Dependencias

```bash
# PHP
composer install

# Node.js
npm install
```

Si usas PHP 8.5+, añade `--ignore-platform-req=php` a `composer install`.

### 3. Configurar Variables de Entorno

```bash
cp .env.example .env
```

Edita `.env` con tus credenciales. Ver `.env.example` para todas las variables disponibles.

```env
APP_NAME="Sistema de Gestion"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ceas_tabasco
DB_USERNAME=root
DB_PASSWORD=

ADMIN_EMAIL=admin@example.com
APP_DEFAULT_PASSWORD=password_seguro
```

### 4. Generar Clave de Aplicación

```bash
php artisan key:generate
```

### 5. Crear la Base de Datos

```sql
CREATE DATABASE ceas_tabasco CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Ejecutar Migraciones y Seeders

```bash
php artisan migrate:fresh --seed
```

Esto crea todas las tablas, usuario administrador, usuario de prueba, roles y permisos.

### 7. Compilar Assets

```bash
# Desarrollo (hot reload)
npm run dev

# Producción
npm run build
```

### 8. Publicar Assets de Filament (opcional)

Si los assets de Filament no se cargan:

```bash
php artisan filament:install --panels
```

### 9. Iniciar el Servidor

```bash
php artisan serve
# Disponible en http://localhost:8000
```

Usa `composer dev` para iniciar servidor + queue + Vite + logs simultáneamente.

## Acceso en Red Local

```bash
# Obtén tu IP
ipconfig

# Inicia con bind 0.0.0.0
php artisan serve --host=0.0.0.0 --port=8000

# Firewall (PowerShell Admin)
New-NetFirewallRule -DisplayName "Laravel Dev Server" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow

# Accede desde otros dispositivos
http://[TU_IP]:8000
```

## Estructura del Proyecto

```
ceas-tabasco/
├── app/
│   ├── Filament/                    # Recursos Filament (CRUD admin)
│   │   └── Resources/               # OficioResource, UserResource, etc.
│   ├── Http/
│   │   ├── Controllers/             # Controladores por módulo
│   │   │   ├── Auth/                # Login, registro
│   │   │   ├── Combustible/         # Solicitudes de combustible
│   │   │   ├── Correspondencia/     # Correspondencia oficial
│   │   │   ├── OficialiaPartes/     # Oficialía de partes
│   │   │   ├── HealthController.php # Health check (/health)
│   │   │   └── ...
│   │   ├── Middleware/              # EnsureUserIsEnabled
│   │   └── Requests/               # 27 Form Request classes
│   │       ├── Auth/
│   │       ├── Combustible/
│   │       ├── Correspondencia/
│   │       └── ...
│   ├── Jobs/                        # Queue jobs asíncronos
│   │   ├── ProcessExcelImport.php
│   │   ├── ProcessDatabaseBackup.php
│   │   └── ProcessPasteImport.php
│   ├── Models/                      # 21 modelos Eloquent
│   └── Providers/
│       └── Filament/
│           └── AdminPanelProvider.php
├── bootstrap/
│   └── providers.php                # Service providers registrados
├── config/
│   ├── filament.php                 # Configuración Filament
│   └── telescope.php                # Configuración Telescope
├── database/
│   ├── factories/                   # UserFactory, DocumentFactory, FolderFactory
│   ├── migrations/                  # Migraciones con índices y FKs
│   └── seeders/                     # Datos iniciales
├── public/
│   ├── build/                       # Vite manifest (ignorado)
│   ├── images/                      # Logos
│   └── translations.json            # Archivo de traducciones
├── resources/
│   ├── js/                          # TypeScript
│   │   ├── app.ts
│   │   ├── bootstrap.ts
│   │   ├── language.ts
│   │   ├── theme.ts
│   │   └── translations.json
│   └── views/                       # Vistas Blade
├── routes/
│   └── web.php                      # Rutas de la aplicación
├── storage/                         # Archivos generados (ignorado)
├── tests/
│   ├── Feature/                     # 22 tests funcionales
│   └── Unit/
├── .env.example
├── composer.json
├── package.json
├── tsconfig.json                    # Configuración TypeScript
├── phpstan.neon                     # Configuración PHPStan
├── deploy.ps1                       # Script de deploy
└── vite.config.js                   # Configuración Vite
```

## Credenciales de Prueba

| Variable | Valor por defecto | Descripción |
|---|---|---|
| `ADMIN_EMAIL` | `admin@submsap.com` | Correo del administrador |
| `TEST_USER_EMAIL` | `usuario@submsap.com` | Correo del usuario de prueba |
| `APP_DEFAULT_PASSWORD` | `CEAS.DOMCCA` | Contraseña para ambos usuarios |

> Cambia estos valores antes de producción. Ver `CREDENCIALES.md`.

## Comandos Útiles

### Desarrollo
```bash
php artisan serve                          # Servidor de desarrollo
npm run dev                                # Assets con hot reload
composer dev                               # Todos los servicios (serve, queue, vite, logs)
php artisan queue:work                     # Procesar jobs en cola
php artisan tinker                         # REPL interactivo
```

### Base de Datos
```bash
php artisan migrate                        # Ejecutar migraciones
php artisan migrate:fresh --seed           # Resetear + seeders
php artisan db:seed                        # Solo seeders
php artisan migrate:rollback               # Revertir última migración
```

### Filament
```bash
php artisan make:filament-resource Modelo --generate   # Crear CRUD
php artisan filament:install --panels                  # Publicar assets
```

### Static Analysis
```bash
./vendor/bin/phpstan analyse                      # PHPStan (nivel 5)
./vendor/bin/phpstan analyse app/Models --level 7 # Por directorio
```

### IDE Helper
```bash
php artisan ide-helper:generate                   # _ide_helper.php
php artisan ide-helper:meta                       # .phpstorm.meta.php
php artisan ide-helper:models                     # PHPDoc en modelos
```

### Testing
```bash
php artisan test                                  # Todas las pruebas
php artisan test --coverage                       # Con cobertura
```

### Producción / Deploy
```bash
npm run build                                    # Compilar assets
composer install --optimize-autoloader --no-dev   # Sin dev
php artisan config:cache                         # Cachear config
php artisan route:cache                          # Cachear rutas
php artisan view:cache                           # Cachear vistas
php artisan event:cache                          # Cachear eventos
php artisan queue:restart                        # Reiniciar queue
```

O usa el script automatizado:

```powershell
.\deploy.ps1 -Environment production
```

### Health Check
```http
GET /health
```
Endpoint público que verifica: conexión BD, cache, storage y failed jobs.

## CI/CD

El proyecto incluye integración continua con GitHub Actions (`.github/workflows/ci.yml`):

| Paso | Herramienta |
|---|---|
| Code style | Laravel Pint |
| Static analysis | PHPStan (nivel 5) |
| Tests | PHPUnit |

Se ejecuta automáticamente en cada `push` a `main` y en Pull Requests.

## Seguridad

- Autenticación y CSRF en todos los formularios
- Contraseñas hasheadas con Bcrypt (12 rondas)
- Middleware `user.enabled` — verifica usuarios habilitados
- Permisos granulares por acción y módulo
- Rate limiting: login (5/min), registro (3/hora), subidas (10/min)
- Prevención XSS (Blade escapado `{{ }}`)
- SQL injection prevenido por Eloquent ORM

> **Producción**: `APP_DEBUG=false`, HTTPS, firewall, rate limiting, backups automáticos.

## Solución de Problemas

### "No application encryption key has been specified"
```bash
php artisan key:generate
```

### "Unable to locate file in Vite manifest: resources/js/app.js"
Ejecuta `npm run build` para regenerar el manifest, o verifica que `@vite(['resources/js/app.ts', ...])` apunte a los archivos `.ts`.

### Filament assets no cargan
```bash
php artisan vendor:publish --tag=filament-assets --force
```

### Error de conexión a BD
- Verifica que MySQL esté corriendo
- Confirma credenciales en `.env`
- Asegura que la base de datos exista

### Permisos storage/
```bash
# Windows
icacls "storage" /grant Users:F /t
icacls "bootstrap/cache" /grant Users:F /t

# Linux/Mac
chmod -R 775 storage bootstrap/cache
```

## Documentación

- **[DEVELOPER.md](DEVELOPER.md)** — Guía técnica para desarrolladores
- **[CREDENCIALES.md](CREDENCIALES.md)** — Credenciales de prueba y seguridad
- **[Laravel Documentation](https://laravel.com/docs)**
- **[Filament Documentation](https://filamentphp.com/docs)**

## Licencia

MIT. Ver `LICENSE`.

---

<div align="center">
Sistema de Gestión Administrativa &mdash; Contraloría del Estado de Tabasco
</div>
