Write-Host "====================================" -ForegroundColor Cyan
Write-Host " SERVIDOR LARAVEL - MODO RED LOCAL" -ForegroundColor Cyan
Write-Host "====================================" -ForegroundColor Cyan
Write-Host ""

# Obtener IP local
Write-Host "Obteniendo tu IP local..." -ForegroundColor Yellow
$ip = (Get-NetIPAddress -AddressFamily IPv4 | Where-Object { $_.InterfaceAlias -notlike "*Loopback*" -and $_.IPAddress -notlike "169.254.*" } | Select-Object -First 1).IPAddress

if ($ip) {
    Write-Host "Tu IP local es: " -NoNewline
    Write-Host $ip -ForegroundColor Green
    Write-Host ""
    Write-Host "Los dispositivos en tu red pueden acceder en:" -ForegroundColor Yellow
    Write-Host "http://$ip:8000" -ForegroundColor Green
}
else {
    Write-Host "No se pudo detectar la IP automáticamente." -ForegroundColor Red
    Write-Host "Ejecuta 'ipconfig' manualmente para obtenerla." -ForegroundColor Yellow
}
Write-Host ""

$build = Read-Host "Deseas ejecutar npm run build? (S/N)"
if ($build -eq 'S' -or $build -eq 's') {
    Write-Host "Ejecutando npm run build..." -ForegroundColor Yellow
    npm run build
    Write-Host ""
}

Write-Host "Iniciando servidor Laravel en modo red..." -ForegroundColor Green
Write-Host "Presiona Ctrl+C para detener el servidor" -ForegroundColor Yellow
Write-Host ""

# Ejecutar servidor
php artisan serve --host=0.0.0.0 --port=8000
