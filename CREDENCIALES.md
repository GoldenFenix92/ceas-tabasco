# Credenciales por Defecto

## Usuario Administrador

- **Correo**: configurado via `ADMIN_EMAIL` en `.env` (por defecto: `admin@submsap.com`)
- **Contraseña**: configurada via `APP_DEFAULT_PASSWORD` en `.env` (por defecto: `CEAS.DOMCCA`)

## Usuario de Prueba (Deshabilitado)

- **Correo**: configurado via `TEST_USER_EMAIL` en `.env` (por defecto: `usuario@submsap.com`)
- **Contraseña**: usa el mismo valor de `APP_DEFAULT_PASSWORD`
- **Estado**: Deshabilitado (requiere aprobacion del administrador)

## Acceso

1. Ejecuta migraciones y seeders: `php artisan migrate:fresh --seed`
2. Navega a `http://localhost:8000/login`
3. Ingresa las credenciales configuradas

## Notas de Seguridad

> **IMPORTANTE**: Cambia estos valores en `.env` antes de usar en produccion.
> Todas las credenciales se configuran exclusivamente via variables de entorno.
