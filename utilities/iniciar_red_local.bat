@echo off
echo ====================================
echo  SERVIDOR LARAVEL - MODO RED LOCAL
echo ====================================
echo.

cd /d "%~dp0"

REM Obtener IP local
echo Obteniendo tu IP local...
for /f "tokens=2 delims=:" %%a in ('ipconfig ^| findstr /C:"Dirección IPv4"') do (
    set IP=%%a
    goto :found
)
:found
set IP=%IP:~1%
echo Tu IP local es: %IP%
echo.
echo Los dispositivos en tu red pueden acceder en:
echo http://%IP%:8000
echo.

set /p build="Deseas ejecutar npm run build? (S/N): "
if /i "%build%"=="S" (
    echo Ejecutando npm run build...
    call npm run build
    echo.
)

echo Iniciando servidor Laravel en modo red...
echo Presiona Ctrl+C para detener el servidor
echo.
php artisan serve --host=0.0.0.0 --port=8000
