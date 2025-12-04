@echo off
chcp 65001 >nul
REM =====================================================
REM GUARDAR CONFIGURACIÓN DE PRODUCCIÓN
REM =====================================================
REM Ejecuta este script ANTES de cambiar al entorno de
REM desarrollo para guardar tu configuración actual.
REM =====================================================

color 0E
cls

echo ╔════════════════════════════════════════════════════════════╗
echo ║        GUARDAR CONFIGURACIÓN ACTUAL DE PRODUCCIÓN          ║
echo ╚════════════════════════════════════════════════════════════╝
echo.

REM Verificar que existe .env
if not exist ".env" (
    echo  [91m✗ Error: No existe archivo .env[0m
    echo.
    echo  No hay nada que guardar.
    echo.
    pause
    exit /b 1
)

REM Detectar si es producción
findstr /C:"APP_ENV=production" .env >nul 2>&1
if %errorlevel% equ 0 (
    set IS_PROD=SI
    echo  [92m✓ Configuración de PRODUCCIÓN detectada[0m
) else (
    echo  [93m⚠  Advertencia: No parece ser producción[0m
    set IS_PROD=NO
)

echo.
echo  Se guardará una copia de seguridad de tu archivo .env actual
echo.

REM Crear nombre con timestamp
set TIMESTAMP=%date:~-4,4%%date:~-7,2%%date:~-10,2%_%time:~0,2%%time:~3,2%%time:~6,2%
set TIMESTAMP=%TIMESTAMP: =0%

REM Elegir nombre según entorno
if "%IS_PROD%"=="SI" (
    set BACKUP_FILE=.env.PRODUCCION.backup_%TIMESTAMP%
    echo  Archivo de destino: [92m%BACKUP_FILE%[0m
) else (
    set BACKUP_FILE=.env.backup_%TIMESTAMP%
    echo  Archivo de destino: [93m%BACKUP_FILE%[0m
)

echo.
set /p CONFIRM="  ¿Confirmar guardado? [S/N]: "
if /i not "%CONFIRM%"=="S" (
    echo.
    echo  Operación cancelada.
    timeout /t 2 >nul
    exit /b 0
)

echo.
echo  [94m► Guardando configuración...[0m

REM Copiar archivo
copy /Y ".env" "%BACKUP_FILE%" >nul
if %errorlevel% equ 0 (
    echo  [92m✓ Configuración guardada exitosamente[0m
    echo.
    echo ╔════════════════════════════════════════════════════════════╗
    echo ║                    [92m✓ BACKUP CREADO[0m                         ║
    echo ╚════════════════════════════════════════════════════════════╝
    echo.
    echo  Archivo: [96m%BACKUP_FILE%[0m
    echo.
    echo  [93m► Para restaurar esta configuración más tarde:[0m
    echo    1. Ejecuta: [96mgestor-entornos.bat[0m
    echo    2. Selecciona opción: [96m5. RESTAURAR desde backup[0m
    echo    3. Elige el backup: %BACKUP_FILE%
    echo.
    echo  [93m► O manualmente:[0m
    echo    [96mcopy "%BACKUP_FILE%" ".env"[0m
    echo.
    
    if "%IS_PROD%"=="SI" (
        echo  [92m✓ Ahora puedes cambiar al entorno de desarrollo con seguridad[0m
        echo.
        echo  Ejecuta: [96mgestor-entornos.bat[0m
        echo  Y selecciona: [96m1. DESARROLLO[0m
    )
) else (
    echo  [91m✗ Error al guardar configuración[0m
    echo.
)

echo.
pause
