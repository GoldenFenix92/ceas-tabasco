@echo off
REM =====================================================
REM Script para cambiar entre entornos
REM =====================================================
REM Uso: cambiar-entorno.bat [development|production|testing]
REM

echo =====================================================
echo  CAMBIAR ENTORNO - Laravel
echo =====================================================
echo.

REM Verificar si se proporcionó un argumento
if "%1"=="" (
    echo Error: Debes especificar un entorno
    echo.
    echo Uso: cambiar-entorno.bat [development^|production^|testing]
    echo.
    echo Entornos disponibles:
    echo   - development  : Desarrollo local
    echo   - production   : Produccion
    echo   - testing      : Testing/Pruebas
    echo.
    pause
    exit /b 1
)

set ENTORNO=%1

REM Verificar que el entorno sea válido
if not "%ENTORNO%"=="development" if not "%ENTORNO%"=="production" if not "%ENTORNO%"=="testing" (
    echo Error: Entorno no valido: %ENTORNO%
    echo.
    echo Entornos validos: development, production, testing
    echo.
    pause
    exit /b 1
)

REM Verificar que el archivo de ejemplo exista
if not exist ".env.%ENTORNO%.example" (
    echo Error: El archivo .env.%ENTORNO%.example no existe
    echo.
    pause
    exit /b 1
)

REM Hacer backup del .env actual si existe
if exist ".env" (
    echo Creando backup del .env actual...
    copy /Y ".env" ".env.backup" >nul
    echo Backup creado: .env.backup
    echo.
)

REM Copiar el archivo de entorno
echo Cambiando a entorno: %ENTORNO%
copy /Y ".env.%ENTORNO%.example" ".env" >nul

echo.
echo ^=^= ARCHIVO .env ACTUALIZADO ^=^=
echo.
echo IMPORTANTE:
echo 1. Revisa el archivo .env y configura los valores necesarios
echo 2. Si es la primera vez, genera la clave: php artisan key:generate

if "%ENTORNO%"=="development" (
    echo 3. Crea la base de datos: submsap_domcca_dev
    echo 4. Ejecuta migraciones: php artisan migrate:fresh --seed
)

if "%ENTORNO%"=="production" (
    echo 3. Configura las credenciales de produccion
    echo 4. Verifica APP_DEBUG=false
    echo 5. Ejecuta: php artisan config:cache
)

if "%ENTORNO%"=="testing" (
    echo 3. Los tests usaran SQLite en memoria
    echo 4. Ejecuta los tests: php artisan test
)

echo.
echo Limpiando cache de configuracion...
php artisan config:clear >nul 2>&1

echo.
echo ^=^= ENTORNO CONFIGURADO: %ENTORNO% ^=^=
echo.
pause
