@echo off
chcp 65001 >nul 2>&1
REM =====================================================
REM Configurador Completo de Entornos
REM =====================================================

cls
echo.
echo ============================================================
echo       CONFIGURADOR DE ENTORNOS - Primera Configuracion
echo ============================================================
echo.
echo  Este script te ayudara a configurar todo correctamente.
echo.
pause

REM ===============================================
REM PASO 1: Verificar archivos .example
REM ===============================================
cls
echo.
echo ============================================================
echo  PASO 1: Verificando archivos de configuracion
echo ============================================================
echo.

set MISSING=0

if not exist ".env.production.example" (
    echo  X Falta: .env.production.example
    set MISSING=1
)

if not exist ".env.development.example" (
    echo  X Falta: .env.development.example
    set MISSING=1
)

if not exist ".env.testing.example" (
    echo  X Falta: .env.testing.example
    set MISSING=1
)

if %MISSING%==1 (
    echo.
    echo  ERROR: Faltan archivos .example
    echo  Por favor ejecuta primero los scripts de configuracion.
    pause
    exit /b 1
)

echo  [OK] Todos los archivos .example existen
echo.
pause

REM ===============================================
REM PASO 2: Guardar .env actual si existe
REM ===============================================
cls
echo.
echo ============================================================
echo  PASO 2: Respaldo de configuracion actual
echo ============================================================
echo.

if exist ".env" (
    echo  Se encontro un archivo .env actual.
    echo  ¿Quieres guardarlo antes de continuar?
    echo.
    set /p BACKUP="  [S]i / [N]o: "
    
    if /i "!BACKUP!"=="S" (
        for /f "tokens=1-3 delims=/ " %%a in ('date /t') do set FECHA=%%c%%b%%a
        for /f "tokens=1-2 delims=:." %%a in ('time /t') do set HORA=%%a%%b
        set TIMESTAMP=!FECHA!_!HORA: =0!
        copy /Y ".env" ".env.backup.original_!TIMESTAMP!" >nul
        echo.
        echo  [OK] Backup creado: .env.backup.original_!TIMESTAMP!
    )
) else (
    echo  No existe .env actual. Se creara uno nuevo.
)

echo.
pause

REM ===============================================
REM PASO 3: Crear bases de datos
REM ===============================================
cls
echo.
echo ============================================================
echo  PASO 3: Crear bases de datos
echo ============================================================
echo.
echo  Necesitas crear las siguientes bases de datos en MySQL:
echo.
echo  1. submsap_domcca_dev  (para desarrollo)
echo  2. submsap_domcca      (para produccion - probablemente ya existe)
echo.
echo  Opciones:
echo  [A] Abrir el script SQL para ejecutarlo manualmente
echo  [M] Ejecutar automaticamente (necesitas credenciales MySQL)
echo  [S] Saltar (ya cree las bases de datos)
echo.
set /p DB_OPTION="  Selecciona una opcion [A/M/S]: "

if /i "%DB_OPTION%"=="A" (
    if exist "crear-bases-datos.sql" (
        notepad crear-bases-datos.sql
        echo.
        echo  Ejecuta ese script en tu cliente MySQL (phpMyAdmin, HeidiSQL, etc.)
        pause
    )
)

if /i "%DB_OPTION%"=="M" (
    echo.
    set /p MYSQL_USER="  Usuario MySQL [root]: "
    if "!MYSQL_USER!"=="" set MYSQL_USER=root
    
    echo  Creando bases de datos...
    mysql -u !MYSQL_USER! -p < crear-bases-datos.sql
    
    if !errorlevel! equ 0 (
        echo  [OK] Bases de datos creadas
    ) else (
        echo  [!] Hubo un problema. Verificalo manualmente.
    )
    pause
)

REM ===============================================
REM PASO 4: Configurar entorno inicial
REM ===============================================
cls
echo.
echo ============================================================
echo  PASO 4: Configurar entorno inicial
echo ============================================================
echo.
echo  ¿Que entorno quieres configurar primero?
echo.
echo  [1] DESARROLLO - Para trabajar localmente
echo  [2] PRODUCCION - Para servidor en vivo
echo.
set /p ENV_CHOICE="  Selecciona [1/2]: "

if "%ENV_CHOICE%"=="1" (
    set ENV_FILE=development
    set ENV_NAME=DESARROLLO
)
if "%ENV_CHOICE%"=="2" (
    set ENV_FILE=production
    set ENV_NAME=PRODUCCION
)

echo.
echo  Copiando configuracion de %ENV_NAME%...
copy /Y ".env.%ENV_FILE%.example" ".env" >nul
echo  [OK] Archivo .env creado

REM ===============================================
REM PASO 5: Generar clave
REM ===============================================
cls
echo.
echo ============================================================
echo  PASO 5: Generar clave de aplicacion
echo ============================================================
echo.
php artisan key:generate

if !errorlevel! neq 0 (
    echo.
    echo  [!] Error al generar clave.
    echo  Ejecuta manualmente: php artisan key:generate
)

REM ===============================================
REM PASO 6: Instrucciones finales
REM ===============================================
cls
echo.
echo ============================================================
echo             [OK] CONFIGURACION INICIAL COMPLETA
echo ============================================================
echo.
echo  Entorno configurado: %ENV_NAME%
echo.
echo  PROXIMOS PASOS:
echo.

if "%ENV_FILE%"=="development" (
    echo  1. Edita .env si necesitas ajustar credenciales
    echo  2. Ejecuta: php artisan migrate:fresh --seed
    echo  3. Inicia servidor: php artisan serve
    echo.
    echo  Para cambiar a PRODUCCION despues:
    echo  - Ejecuta: gestor-entornos.bat
    echo  - Selecciona opcion 2
)

if "%ENV_FILE%"=="production" (
    echo  1. IMPORTANTE: Edita .env con credenciales REALES
    echo  2. Verifica que APP_DEBUG=false
    echo  3. Ejecuta: php artisan migrate --force
    echo  4. Ejecuta: php artisan config:cache
    echo.
    echo  Para cambiar a DESARROLLO despues:
    echo  - Ejecuta: gestor-entornos.bat
    echo  - Selecciona opcion 1
)

echo.
echo  Ahora puedes usar el gestor de entornos:
echo  - Ejecuta: gestor-entornos.bat
echo.
pause
