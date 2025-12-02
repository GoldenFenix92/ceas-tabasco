# Sistema Gobierno de Tabasco

Aplicación web oficial del Gobierno del Estado de Tabasco desarrollada con Laravel, Bootstrap 5 y soporte para temas claro/oscuro.

## Características

- ✅ **Laravel 11** - Framework PHP moderno
- ✅ **Bootstrap 5** - Framework CSS responsive
- ✅ **Tipografía Montserrat** - Fuente oficial del proyecto
- ✅ **Tema Claro/Oscuro** - Cambio dinámico con persistencia en localStorage
- ✅ **Sidebar Colapsable** - Navegación lateral con funcionalidad de ocultar/mostrar
- ✅ **Diseño Responsive** - Adaptable a dispositivos móviles
- ✅ **Autenticación** - Sistema de login y registro
- ✅ **Panel de Administración** - Dashboard con estadísticas

## Colores del Tema

### Tema Claro
- Fondo principal: Blanco (#ffffff)
- Fondo secundario: Gris claro (#f8f9fa)
- Texto: Negro (#212529)

### Tema Oscuro
- Fondo principal: Gris oscuro (#1a1a1a)
- Fondo secundario: Gris medio (#2d2d2d)
- Texto: Blanco (#e0e0e0)

### Colores de Acento (Basados en el logo de Tabasco)
- Burgundy: #8B1538
- Dorado: #C9A961
- Gris oscuro: #3A3A3A

## Requisitos

- PHP >= 8.2
- Composer
- Node.js >= 18
- MySQL/MariaDB

## Instalación

1. **Clonar el repositorio** (si aplica)
   ```bash
   git clone [url-del-repositorio]
   cd tabasco-project
   ```

2. **Instalar dependencias de PHP**
   ```bash
   composer install
   ```

3. **Instalar dependencias de Node**
   ```bash
   npm install
   ```

4. **Configurar el archivo .env**
   - El archivo `.env` ya está configurado
   - Actualiza las credenciales de la base de datos:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=submsap_domcca
   DB_USERNAME=tu_usuario
   DB_PASSWORD=tu_contraseña
   ```

5. **Generar la clave de aplicación** (ya ejecutado)
   ```bash
   php artisan key:generate
   ```

6. **Ejecutar migraciones**
   ```bash
   php artisan migrate
   ```

7. **Compilar assets**
   - Para desarrollo:
   ```bash
   npm run dev
   ```
   - Para producción:
   ```bash
   npm run build
   ```

8. **Iniciar el servidor**
   ```bash
   php artisan serve
   ```

   La aplicación estará disponible en: `http://localhost:8000`

## Estructura de Logos

Los logos deben colocarse en `public/images/`:

- `logo-light.png` - Logo para tema claro
- `logo-dark.png` - Logo para tema oscuro
- `favicon.png` - Icono del navegador

**Nota:** Actualmente se está usando el logo proporcionado como placeholder. Reemplaza estos archivos con los logos oficiales finales.

## Rutas Principales

- `/` - Redirige al login
- `/login` - Página de inicio de sesión
- `/register` - Página de registro
- `/admin/dashboard` - Panel de administración (requiere autenticación)

## Funcionalidades del Tema

### Cambio de Tema
- El botón de cambio de tema se encuentra en la barra de navegación
- El tema seleccionado se guarda en localStorage
- Los logos cambian automáticamente según el tema activo

### Sidebar
- Colapsable mediante el botón de menú
- El estado (colapsado/expandido) se guarda en localStorage
- En dispositivos móviles, el sidebar se oculta por defecto

## Base de Datos

La base de datos `submsap_domcca` debe estar creada previamente. Todas las tablas se crean en español mediante las migraciones de Laravel.

## Próximos Pasos

1. Configurar la base de datos MySQL
2. Reemplazar los logos placeholder con los oficiales
3. Crear las vistas públicas
4. Implementar módulos específicos del sistema
5. Configurar roles y permisos de usuario

## Soporte

Para cualquier duda o problema, contacta al equipo de desarrollo.

---

**Gobierno del Estado de Tabasco**
