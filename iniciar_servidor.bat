@echo off
cd /d "%~dp0"
echo Iniciando servidor Laravel...
@echo off
cd /d "%~dp0"
echo Iniciando servidor Laravel...

set /p build="Deseas ejecutar npm run build? (S/N): "
if /i "%build%"=="S" (
    echo Ejecutando npm run build...
    call npm run build
)
start "Laravel Server" php artisan serve --host=0.0.0.0 --port=8000
echo Esperando a que el servidor inicie...
timeout /t 3 >nul
echo Abriendo navegador...
start http://127.0.0.1:8000
echo Listo!
pause
