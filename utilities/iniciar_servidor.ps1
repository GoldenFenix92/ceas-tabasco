Write-Host "Iniciando servidor Laravel..."
$ProjectRoot = Split-Path -Parent $PSScriptRoot

$build = Read-Host "Deseas ejecutar npm run build? (S/N)"
if ($build -eq 'S' -or $build -eq 's') {
    Write-Host "Ejecutando npm run build..."
    Start-Process "npm" -ArgumentList "run build" -WorkingDirectory "$ProjectRoot" -Wait -NoNewWindow
}
Start-Process "php" -ArgumentList "artisan serve --host=0.0.0.0 --port=8000" -WorkingDirectory "$ProjectRoot"
Write-Host "Esperando a que el servidor inicie..."
Start-Sleep -Seconds 3
Write-Host "Abriendo navegador..."
Start-Process "http://127.0.0.1:8000"
Write-Host "Listo!"
