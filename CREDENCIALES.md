# Credenciales de Administrador

## Usuario Administrador

Para acceder al panel de administración, usa las siguientes credenciales:

- **Nombre**: Administrador
- **Correo**: admin@submsap.com
- **Contraseña**: CEAS.DOMCCA

## Acceso

1. Navega a: `http://localhost:8000/login`
2. Ingresa las credenciales anteriores
3. Serás redirigido al dashboard de administración

## Notas de Seguridad

> **IMPORTANTE**: Estas son las credenciales por defecto. Se recomienda cambiar la contraseña después del primer inicio de sesión en producción.

## Crear el Usuario

Si aún no has ejecutado las migraciones y seeders, ejecuta:

```bash
php artisan migrate:fresh --seed
```

Este comando:
- Eliminará todas las tablas existentes
- Creará las tablas nuevamente
- Ejecutará los seeders (incluyendo el usuario administrador)

## Usuario de Prueba

También se ha creado un usuario de prueba con cuenta **deshabilitada** para demostrar el flujo de aprobación:

- **Nombre**: Usuario
- **Correo**: usuario@submsap.com
- **Contraseña**: CEAS.DOMCCA
- **Estado**: Deshabilitado (requiere aprobación del administrador)

Para habilitar este usuario, inicia sesión como administrador y ve a la sección de gestión de usuarios.
