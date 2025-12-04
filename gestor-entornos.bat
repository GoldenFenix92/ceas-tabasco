@echo off
chcp 65001 >nul 2>&1
setlocal enabledelayedexpansion

REM =====================================================
REM GESTOR DE ENTORNOS - Sistema Gobierno de Tabasco
REM =====================================================

REM Asegurarse de estar en el directorio del script
cd /d "%~dp0"

cls

:MENU
cls
echo.
echo ============================================================
echo      GESTOR DE ENTORNOS - Sistema Gobierno de Tabasco
echo ============================================================
echo.
echo  Directorio actual: %CD%
echo  ------------------------------------------------------------
echo  Entorno actual detectado:
echo  ------------------------------------------------------------

REM Detectar entorno actual
if exist ".env" (
    findstr /C:"APP_ENV=production" .env >nul 2>&1
    if !errorlevel! equ 0 (
        echo  ^>^> PRODUCCION
        set CURRENT_ENV=production
    ) else (
        findstr /C:"APP_ENV=local" .env >nul 2>&1
        if !errorlevel! equ 0 (
            echo  ^>^> DESARROLLO
            set CURRENT_ENV=development
        ) else (
            findstr /C:"APP_ENV=testing" .env >nul 2>&1
            if !errorlevel! equ 0 (
                echo  ^>^> TESTING
                set CURRENT_ENV=testing
            ) else (
                echo  ^>^> No identificado
                set CURRENT_ENV=unknown
            )
        )
    )
) else (
    echo  ^>^> No configurado (sin archivo .env)
    set CURRENT_ENV=none
)

echo  ------------------------------------------------------------
echo.
echo  Archivos .example disponibles:
if exist ".env.production.example" (
    echo  [OK] .env.production.example
) else (
    echo  [X] Falta: .env.production.example
)
if exist ".env.development.example" (
    echo  [OK] .env.development.example
) else (
    echo  [X] Falta: .env.development.example
)
if exist ".env.testing.example" (
    echo  [OK] .env.testing.example
) else (
    echo  [X] Falta: .env.testing.example
)
echo  ------------------------------------------------------------
echo.
echo  +-- OPCIONES DE ENTORNO ---------------------------------+
echo  ^|                                                        ^|
echo  ^|  1. DESARROLLO (Local)                                ^|
echo  ^|     - Debug activado                                  ^|
echo  ^|     - Base de datos: submsap_domcca_dev               ^|
echo  ^|     - Correos en logs                                 ^|
echo  ^|                                                        ^|
echo  ^|  2. PRODUCCION                                        ^|
echo  ^|     - Debug desactivado (seguro)                      ^|
echo  ^|     - Base de datos: submsap_domcca (tus datos)       ^|
echo  ^|     - Correos por SMTP                                ^|
echo  ^|                                                        ^|
echo  ^|  3. TESTING                                           ^|
echo  ^|     - Para pruebas automatizadas                      ^|
echo  ^|     - Base de datos en memoria                        ^|
echo  ^|                                                        ^|
echo  ^|  4. GUARDAR configuracion actual                      ^|
echo  ^|     - Respaldar .env actual con nombre descriptivo    ^|
echo  ^|                                                        ^|
echo  ^|  5. RESTAURAR desde backup                            ^|
echo  ^|     - Listar y restaurar backups previos              ^|
echo  ^|                                                        ^|
echo  ^|  0. SALIR                                             ^|
echo  ^|                                                        ^|
echo  +--------------------------------------------------------+
echo.
set /p OPCION="  Selecciona una opcion [0-5]: "

if "%OPCION%"=="1" goto DEVELOPMENT
if "%OPCION%"=="2" goto PRODUCTION
if "%OPCION%"=="3" goto TESTING
if "%OPCION%"=="4" goto SAVE_CONFIG
if "%OPCION%"=="5" goto RESTORE_CONFIG
if "%OPCION%"=="0" goto EXIT
echo.
echo  X Opcion no valida
timeout /t 2 >nul
goto MENU

:DEVELOPMENT
set TARGET_ENV=development
set ENV_NAME=DESARROLLO
goto CONFIRM_CHANGE

:PRODUCTION
set TARGET_ENV=production
set ENV_NAME=PRODUCCION
goto CONFIRM_CHANGE

:TESTING
set TARGET_ENV=testing
set ENV_NAME=TESTING
goto CONFIRM_CHANGE

:CONFIRM_CHANGE
cls
echo.
echo ============================================================
echo              CONFIRMAR CAMBIO DE ENTORNO
echo ============================================================
echo.
echo  Cambiaras de: %CURRENT_ENV%
echo           a: %ENV_NAME%
echo.

REM Verificar que existe el archivo example
echo  Verificando archivo: .env.%TARGET_ENV%.example
if not exist ".env.%TARGET_ENV%.example" (
    echo.
    echo  X Error: No existe .env.%TARGET_ENV%.example
    echo.
    echo  Directorio actual: %CD%
    echo  Archivos disponibles:
    dir /b .env*.example
    echo.
    pause
    goto MENU
)

echo  [OK] Archivo encontrado
echo.

REM Advertencia especial para producción
if "%CURRENT_ENV%"=="production" (
    if not "%TARGET_ENV%"=="production" (
        echo  ============================================================
        echo    ^^!^^!  ADVERTENCIA: ESTAS EN PRODUCCION ACTUALMENTE  ^^!^^!
        echo  ============================================================
        echo.
        echo  Se recomienda GUARDAR la configuracion de produccion antes
        echo  de cambiar a otro entorno. ¿Quieres hacerlo ahora?
        echo.
        set /p BACKUP="  [S]i / [N]o / [C]ancelar: "
        if /i "!BACKUP!"=="S" goto SAVE_CONFIG_AUTO
        if /i "!BACKUP!"=="C" goto MENU
    )
)

echo.
set /p CONFIRM="  ¿Continuar? [S/N]: "
if /i not "%CONFIRM%"=="S" goto MENU

REM Hacer backup automático
echo.
echo  ^>^> Creando backup automatico...
if exist ".env" (
    for /f "tokens=1-3 delims=/ " %%a in ('date /t') do set FECHA=%%c%%b%%a
    for /f "tokens=1-2 delims=:." %%a in ('time /t') do set HORA=%%a%%b
    set TIMESTAMP=!FECHA!_!HORA: =0!
    copy /Y ".env" ".env.backup.!TIMESTAMP!" >nul 2>&1
    echo  [OK] Backup creado: .env.backup.!TIMESTAMP!
) else (
    echo  - No hay .env previo para respaldar
)

REM Copiar nueva configuración
echo  ^>^> Aplicando configuracion de %ENV_NAME%...
copy /Y ".env.%TARGET_ENV%.example" ".env" >nul
echo  [OK] Archivo .env actualizado

REM Limpiar cache
echo  ^>^> Limpiando cache de Laravel...
php artisan config:clear >nul 2>&1
if !errorlevel! equ 0 (
    echo  [OK] Cache limpiada
) else (
    echo  - Laravel no disponible (normal si no esta configurado)
)

echo.
echo ============================================================
echo                  [OK] CAMBIO COMPLETADO
echo ============================================================
echo.
echo  Entorno configurado: %ENV_NAME%
echo.
echo  -- PROXIMOS PASOS:
echo.

if "%TARGET_ENV%"=="development" (
    echo  1. Edita .env si necesitas ajustar credenciales
    echo  2. Si es la primera vez: php artisan key:generate
    echo  3. Asegurate de tener la BD: submsap_domcca_dev
    echo  4. Ejecuta: php artisan migrate:fresh --seed
    echo  5. Inicia servidor: php artisan serve
)

if "%TARGET_ENV%"=="production" (
    echo  ^^!^^! CONFIGURACION DE PRODUCCION:
    echo  1. Verifica .env - Deberia tener tus datos actuales
    echo  2. Verifica que APP_DEBUG=false
    echo  3. Base de datos: submsap_domcca (tus datos reales)
    echo  4. Si es necesario: php artisan migrate --force
    echo  5. Cachea config: php artisan config:cache
)

if "%TARGET_ENV%"=="testing" (
    echo  1. Configuracion lista para tests
    echo  2. Ejecuta: php artisan test
)

echo.
pause
goto MENU

:SAVE_CONFIG
cls
echo.
echo ============================================================
echo              GUARDAR CONFIGURACION ACTUAL
echo ============================================================
echo.

if not exist ".env" (
    echo  X No existe archivo .env para guardar
    echo.
    pause
    goto MENU
)

echo  Configuracion actual: %CURRENT_ENV%
echo.
echo  Ingresa un nombre descriptivo para el backup:
echo  (Ej: produccion_antes_cambio, config_estable, etc.)
echo.
set /p BACKUP_NAME="  Nombre: "

if "%BACKUP_NAME%"=="" (
    echo.
    echo  X Debes ingresar un nombre
    timeout /t 2 >nul
    goto MENU
)

REM Crear nombre de archivo
for /f "tokens=1-3 delims=/ " %%a in ('date /t') do set FECHA=%%c%%b%%a
for /f "tokens=1-2 delims=:." %%a in ('time /t') do set HORA=%%a%%b
set TIMESTAMP=!FECHA!_!HORA: =0!
set BACKUP_FILE=.env.backup_%BACKUP_NAME%_!TIMESTAMP!

echo.
echo  ^>^> Guardando configuracion...
copy /Y ".env" "%BACKUP_FILE%" >nul
echo  [OK] Configuracion guardada como:
echo    %BACKUP_FILE%
echo.
pause
goto MENU

:SAVE_CONFIG_AUTO
REM Guardar configuración de producción automáticamente
for /f "tokens=1-3 delims=/ " %%a in ('date /t') do set FECHA=%%c%%b%%a
for /f "tokens=1-2 delims=:." %%a in ('time /t') do set HORA=%%a%%b
set TIMESTAMP=!FECHA!_!HORA: =0!
set BACKUP_FILE=.env.backup_produccion_!TIMESTAMP!
copy /Y ".env" "%BACKUP_FILE%" >nul
echo.
echo  [OK] Configuracion de produccion guardada
timeout /t 2 >nul
goto CONFIRM_CHANGE

:RESTORE_CONFIG
cls
echo.
echo ============================================================
echo            RESTAURAR DESDE BACKUP
echo ============================================================
echo.

REM Listar backups disponibles
set COUNT=0
for %%F in (.env.backup*) do (
    set /a COUNT+=1
    set "BACKUP_!COUNT!=%%F"
    echo  !COUNT!. %%F
)

if %COUNT%==0 (
    echo  - No hay backups disponibles
    echo.
    pause
    goto MENU
)

echo.
echo  0. Cancelar
echo.
set /p RESTORE_CHOICE="  Selecciona que backup restaurar [0-%COUNT%]: "

if "%RESTORE_CHOICE%"=="0" goto MENU
if %RESTORE_CHOICE% GTR %COUNT% (
    echo  X Opcion no valida
    timeout /t 2 >nul
    goto RESTORE_CONFIG
)

set RESTORE_FILE=!BACKUP_%RESTORE_CHOICE%!

echo.
echo  ^>^> Restaurando: %RESTORE_FILE%
echo.
set /p CONFIRM="  ¿Confirmar restauracion? [S/N]: "
if /i not "%CONFIRM%"=="S" goto MENU

REM Backup del .env actual antes de restaurar
if exist ".env" (
    for /f "tokens=1-3 delims=/ " %%a in ('date /t') do set FECHA=%%c%%b%%a
    for /f "tokens=1-2 delims=:." %%a in ('time /t') do set HORA=%%a%%b
    set TIMESTAMP=!FECHA!_!HORA: =0!
    copy /Y ".env" ".env.backup_antes_restaurar_!TIMESTAMP!" >nul 2>&1
    echo  [OK] Backup de seguridad del .env actual creado
)

copy /Y "%RESTORE_FILE%" ".env" >nul
echo  [OK] Configuracion restaurada

php artisan config:clear >nul 2>&1
echo  [OK] Cache limpiada
echo.
pause
goto MENU

:EXIT
cls
echo.
echo  Saliendo del gestor de entornos...
echo.
timeout /t 1 >nul
exit /b 0
