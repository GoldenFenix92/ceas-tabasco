# 🏛️ Sistema de Gestión - Gobierno de Tabasco

<div align="center">

![Laravel](https://img.shields.io/badge/Laravel-12.0-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=for-the-badge)

**Sistema integral de gestión administrativa para el Gobierno del Estado de Tabasco**

[Instalación](#-instalación) • [Características](#-características) • [Tecnologías](#-tecnologías) • [Configuración](#-configuración) • [Documentación](#-documentación)

</div>

---

## 📖 Descripción

Aplicación web oficial del Gobierno del Estado de Tabasco desarrollada con Laravel 12 y Bootstrap 5. Sistema integral que incluye gestión de documentos, solicitudes de combustible, sistema de permisos granular, importación de datos desde Excel y generación de reportes en PDF.

## ✨ Características

### 🔐 Autenticación y Permisos
- Sistema de login y registro de usuarios
- **Roles y permisos granulares** con asignación flexible
- Aprobación de usuarios por administradores
- Gestión completa de usuarios y permisos
- Registro de auditoría de acciones críticas

### 📄 Gestión de Documentos
- Creación y organización de documentos por carpetas
- Sistema de compartir documentos entre usuarios
- **Papelera con restauración** de documentos y carpetas
- Búsqueda y filtrado avanzado
- Control de versiones y seguimiento

### ⛽ Solicitudes de Combustible
- Gestión de áreas solicitantes
- Registro de unidades y choferes
- Control de directivos aprobadores
- Solicitudes con actividades detalladas
- **Generación de PDFs** profesionales con formato específico

### 📊 Importación y Datos
- **Importación multi-hoja desde Excel** (.xlsx)
- Detección automática de estructura de hojas
- Almacenamiento de datos con encabezados dinámicos
- Visualización de datos importados
- Exportación y reportes

### 🎨 Interfaz de Usuario
- **Tema claro/oscuro** con cambio dinámico
- Diseño responsive y mobile-friendly
- Sidebar colapsable con persistencia
- Tipografía Montserrat (oficial del proyecto)
- Colores basados en la identidad del Gobierno de Tabasco

### 📈 Panel de Administración
- Dashboard con estadísticas en tiempo real
- Gestión centralizada de todos los módulos
- Reportes y analytics
- Configuración del sistema

## 🚀 Tecnologías

### Backend
- **Laravel 12** - Framework PHP moderno y robusto
- **PHP 8.2+** - Lenguaje de programación
- **MySQL** - Sistema de gestión de base de datos

### Frontend
- **Bootstrap 5.3** - Framework CSS responsive
- **Vite** - Build tool y bundler moderno
- **Sass** - Preprocesador CSS
- **JavaScript Vanilla** - Interactividad del lado del cliente

### Paquetes Principales
- **Laravel DomPDF** (`barryvdh/laravel-dompdf`) - Generación de PDFs
- **Maatwebsite Excel** (`maatwebsite/excel`) - Importación/exportación de Excel
- **Laravel Tinker** - REPL para Laravel
- **Concurrently** - Ejecución paralela de procesos de desarrollo

### Herramientas de Desarrollo
- **Laravel Pail** - Visualización de logs en tiempo real
- **Laravel Pint** - Code style fixer
- **PHPUnit** - Testing framework
- **Composer** - Gestor de dependencias PHP
- **NPM** - Gestor de paquetes JavaScript

## 📋 Requisitos del Sistema

- **PHP**: >= 8.2
- **Composer**: >= 2.0
- **Node.js**: >= 18.x
- **NPM**: >= 9.x
- **MySQL/MariaDB**: >= 8.0 / 10.x
- **XAMPP** (recomendado para desarrollo local en Windows)

### Extensiones PHP Requeridas
- PDO MySQL
- mbstring
- OpenSSL
- Fileinfo
- GD
- Ctype
- JSON
- BCMath

## 🔧 Instalación

### 1. Clonar el Repositorio

```bash
git clone https://github.com/tu-usuario/tabasco-project.git
cd tabasco-project
```

### 2. Instalar Dependencias

```bash
# Instalar dependencias de PHP
composer install

# Instalar dependencias de Node.js
npm install
```

### 3. Configurar Variables de Entorno

```bash
# Copiar el archivo de ejemplo
cp .env.example .env
```

Edita el archivo `.env` y configura las credenciales de tu base de datos:

```env
APP_NAME="Sistema Gobierno de Tabasco"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=submsap_domcca
DB_USERNAME=root
DB_PASSWORD=tu_contraseña_mysql
```

### 4. Generar Clave de Aplicación

```bash
php artisan key:generate
```

### 5. Crear la Base de Datos

Crea una base de datos llamada `submsap_domcca` en MySQL:

```sql
CREATE DATABASE submsap_domcca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Ejecutar Migraciones y Seeders

```bash
# Ejecutar migraciones y poblar con datos iniciales
php artisan migrate:fresh --seed
```

Esto creará:
- Todas las tablas necesarias
- Usuario administrador por defecto
- Usuario de prueba
- Roles y permisos predefinidos
- Áreas solicitantes iniciales

### 7. Compilar Assets

```bash
# Para desarrollo (con hot reload)
npm run dev

# Para producción (optimizado)
npm run build
```

### 8. Iniciar el Servidor

```bash
# Servidor de desarrollo de Laravel
php artisan serve
```

O utiliza el script incluido para iniciar todos los servicios:

```bash
# Windows PowerShell
.\iniciar_servidor.ps1

# Windows CMD
iniciar_servidor.bat
```

La aplicación estará disponible en: **http://localhost:8000**

## 🌐 Acceso en Red Local

Para acceder al sistema desde otros dispositivos en tu red local (teléfonos, tablets, otras computadoras):

### Configuración Rápida

1. **Obtén tu IP local**:
```bash
ipconfig
```
Anota tu dirección IPv4 (ej: `192.168.1.100`)

2. **Inicia el servidor en modo red**:
```bash
php artisan serve --host=0.0.0.0 --port=8000
```

3. **Configura el firewall de Windows** (PowerShell como administrador):
```powershell
New-NetFirewallRule -DisplayName "Laravel Dev Server" -Direction Inbound -Protocol TCP -LocalPort 8000 -Action Allow
```

4. **Accede desde otros dispositivos**:
```
http://[TU_IP]:8000
```
Ejemplo: `http://192.168.1.100:8000`

> [!NOTE]
> Para una guía completa y detallada, consulta **[INSTRUCCIONES_RED_LOCAL.md](INSTRUCCIONES_RED_LOCAL.md)**

## 🔄 Workflow Git y Entornos

### Estrategia de Branching

Este proyecto usa **GitFlow Simplificado** para separar desarrollo de producción:

- **`main`** - Código en producción (estable, protegida)
- **`develop`** - Código de desarrollo activo
- **`feature/*`** - Nuevas funcionalidades
- **`bugfix/*`** - Corrección de bugs
- **`hotfix/*`** - Correcciones urgentes en producción

```
main (producción)
  └── develop (desarrollo)
       ├── feature/nueva-funcionalidad
       ├── bugfix/correccion-bug
       └── hotfix/urgente (desde main)
```

**Para desarrollar una nueva funcionalidad:**
```bash
git checkout develop
git pull
git checkout -b feature/nombre-descriptivo
# ... hacer cambios ...
git push -u origin feature/nombre-descriptivo
# Crear Pull Request: feature/nombre-descriptivo -> develop
```

> [!IMPORTANT]
> **Documentación completa**: Ver **[WORKFLOW_GIT.md](WORKFLOW_GIT.md)** para workflows detallados

### Múltiples Entornos

El proyecto soporta múltiples entornos para separar desarrollo de producción:

- **Development** (`local`) - Desarrollo en tu máquina
- **Production** (`production`) - Sistema en vivo
- **Testing** (`testing`) - Tests automatizados

**Cambiar entre entornos:**
```bash
# Windows
cd scripts
cambiar-entorno.bat development

# PowerShell
.\scripts\cambiar-entorno.ps1 development
```

**Archivos de configuración:**
- `.env.development.example` - Plantilla para desarrollo
- `.env.production.example` - Plantilla para producción
- `.env.testing.example` - Plantilla para testing

> [!IMPORTANT]
> **Documentación completa**: Ver **[ENTORNOS.md](ENTORNOS.md)** para configuración detallada

**Bases de datos recomendadas:**
- Development: `submsap_domcca_dev`
- Production: `submsap_domcca_prod`
- Testing: SQLite en memoria

## 🗂️ Estructura del Proyecto

```
tabasco-project/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/                      # Autenticación
│   │       ├── Combustible/               # Módulo de combustible
│   │       ├── AdminController.php        # Panel de administración
│   │       ├── DocumentController.php     # Gestión de documentos
│   │       ├── FolderController.php       # Gestión de carpetas
│   │       ├── ImportController.php       # Importación Excel
│   │       ├── PermissionController.php   # Permisos
│   │       ├── UserController.php         # Usuarios
│   │       └── ...
│   ├── Imports/                           # Clases de importación Excel
│   └── Models/                            # Modelos Eloquent
├── database/
│   ├── migrations/                        # Migraciones de BD
│   └── seeders/                           # Datos iniciales
├── public/
│   ├── images/                            # Logos e imágenes
│   └── ...
├── resources/
│   ├── css/                               # Estilos SASS
│   ├── js/                                # JavaScript
│   └── views/                             # Vistas Blade
├── routes/
│   └── web.php                            # Rutas de la aplicación
├── storage/                               # Archivos generados
├── .env.example                           # Ejemplo de configuración
├── composer.json                          # Dependencias PHP
├── package.json                           # Dependencias Node.js
├── CREDENCIALES.md                        # Credenciales de prueba
└── README.md                              # Este archivo
```

## 👤 Credenciales de Prueba

### Usuario Administrador

```
Email:    admin@submsap.com
Password: CEAS.DOMCCA
```

### Usuario de Prueba (Deshabilitado)

```
Email:    usuario@submsap.com
Password: CEAS.DOMCCA
Estado:   Requiere aprobación del administrador
```

> [!CAUTION]
> **IMPORTANTE**: Estas son credenciales de desarrollo. **NUNCA** las uses en producción.
> 
> Cambia las contraseñas inmediatamente después del primer inicio de sesión.
> 
> Para más información, consulta **[CREDENCIALES.md](CREDENCIALES.md)**

## 🎨 Personalización

### Colores del Tema

#### Tema Claro
- Fondo principal: `#ffffff`
- Fondo secundario: `#f8f9fa`
- Texto: `#212529`

#### Tema Oscuro
- Fondo principal: `#1a1a1a`
- Fondo secundario: `#2d2d2d`
- Texto: `#e0e0e0`

#### Colores de Acento (Identidad Tabasco)
- Burgundy: `#8B1538`
- Dorado: `#C9A961`
- Gris oscuro: `#3A3A3A`

### Logos

Coloca tus logos en `public/images/`:
- `logo-light.png` - Logo para tema claro
- `logo-dark.png` - Logo para tema oscuro
- `favicon.png` - Icono del navegador

## 🛠️ Comandos Útiles

### Desarrollo

```bash
# Iniciar servidor de desarrollo
php artisan serve

# Compilar assets con hot reload
npm run dev

# Ejecutar todos los servicios (servidor, queue, logs, vite)
composer dev

# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Base de Datos

```bash
# Ejecutar migraciones
php artisan migrate

# Revertir última migración
php artisan migrate:rollback

# Resetear base de datos y poblar con datos iniciales
php artisan migrate:fresh --seed

# Ejecutar solo los seeders
php artisan db:seed
```

### Testing

```bash
# Ejecutar todas las pruebas
php artisan test

# Ejecutar pruebas con cobertura
php artisan test --coverage
```

### Producción

```bash
# Compilar assets para producción
npm run build

# Optimizar autoloader
composer install --optimize-autoloader --no-dev

# Cachear configuración
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 📚 Documentación

- **[INSTRUCCIONES_RED_LOCAL.md](INSTRUCCIONES_RED_LOCAL.md)** - Guía completa para acceso en red local
- **[CREDENCIALES.md](CREDENCIALES.md)** - Credenciales de prueba y seguridad
- **[Laravel Documentation](https://laravel.com/docs)** - Documentación oficial de Laravel
- **[Bootstrap Documentation](https://getbootstrap.com/docs)** - Documentación de Bootstrap

## 🔐 Seguridad

- ✅ Autenticación y autorización robusta
- ✅ Protección CSRF en todos los formularios
- ✅ Validación de datos en servidor
- ✅ Encriptación de contraseñas con bcrypt
- ✅ Sesiones seguras
- ✅ Prevención de SQL injection (Eloquent ORM)
- ✅ Protección XSS (Blade templating)

> [!WARNING]
> **Recomendaciones para Producción**:
> - Establece `APP_DEBUG=false` en `.env`
> - Usa HTTPS (SSL/TLS)
> - Configura firewall y reglas de seguridad
> - Implementa rate limiting
> - Realiza backups regulares de la base de datos
> - Mantén Laravel y dependencias actualizadas

## 🐛 Solución de Problemas

### Error: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Error de permisos en storage/
```bash
# Linux/Mac
chmod -R 775 storage bootstrap/cache

# Windows (ejecutar como administrador)
icacls "storage" /grant Users:F /t
icacls "bootstrap/cache" /grant Users:F /t
```

### Error de conexión a la base de datos
- Verifica que MySQL esté corriendo en XAMPP
- Confirma las credenciales en `.env`
- Asegúrate de que la base de datos exista

### Assets no cargan después de compilar
```bash
php artisan config:clear
npm run build
```

## 📝 Contribuir

Si deseas contribuir al proyecto:

1. Fork el repositorio
2. Crea una rama para tu feature (`git checkout -b feature/AmazingFeature`)
3. Commit tus cambios (`git commit -m 'Add some AmazingFeature'`)
4. Push a la rama (`git push origin feature/AmazingFeature`)
5. Abre un Pull Request

## 📄 Licencia

Este proyecto está bajo la Licencia MIT. Ver el archivo `LICENSE` para más detalles.

## 👥 Soporte

Para soporte técnico o consultas:
- **Email**: soporte@submsap.com
- **Documentación**: Consulta los archivos .md en el repositorio

---

<div align="center">

**Desarrollado para el Gobierno del Estado de Tabasco**

🏛️ **Sistema de Gestión Gubernamental** 🏛️

</div>
