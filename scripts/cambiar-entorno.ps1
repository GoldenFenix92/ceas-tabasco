# =====================================================
# Script para cambiar entre entornos
# =====================================================
# Uso: .\cambiar-entorno.ps1 [development|production|testing]
#

param(
    [Parameter(Mandatory=$false)]
    [ValidateSet('development', 'production', 'testing')]
    [string]$Entorno
)

Write-Host "=====================================================" -ForegroundColor Cyan
Write-Host " CAMBIAR ENTORNO - Laravel" -ForegroundColor Cyan
Write-Host "=====================================================" -ForegroundColor Cyan
Write-Host ""

# Si no se proporcionó entorno, preguntar
if (-not $Entorno) {
    Write-Host "Selecciona el entorno:" -ForegroundColor Yellow
    Write-Host "  1. development  - Desarrollo local" -ForegroundColor White
    Write-Host "  2. production   - Producción" -ForegroundColor White
    Write-Host "  3. testing      - Testing/Pruebas" -ForegroundColor White
    Write-Host ""
    
    $opcion = Read-Host "Ingresa el número (1-3)"
    
    switch ($opcion) {
        "1" { $Entorno = "development" }
        "2" { $Entorno = "production" }
        "3" { $Entorno = "testing" }
        default {
            Write-Host "Opción inválida" -ForegroundColor Red
            exit 1
        }
    }
}

# Verificar que el archivo de ejemplo exista
$archivoExample = ".env.$Entorno.example"
if (-not (Test-Path $archivoExample)) {
    Write-Host "Error: El archivo $archivoExample no existe" -ForegroundColor Red
    Write-Host ""
    exit 1
}

# Hacer backup del .env actual si existe
if (Test-Path ".env") {
    Write-Host "Creando backup del .env actual..." -ForegroundColor Yellow
    Copy-Item ".env" ".env.backup" -Force
    Write-Host "Backup creado: .env.backup" -ForegroundColor Green
    Write-Host ""
}

# Copiar el archivo de entorno
Write-Host "Cambiando a entorno: " -NoNewline
Write-Host $Entorno -ForegroundColor Green
Copy-Item $archivoExample ".env" -Force

Write-Host ""
Write-Host "== ARCHIVO .env ACTUALIZADO ==" -ForegroundColor Green
Write-Host ""
Write-Host "IMPORTANTE:" -ForegroundColor Yellow

Write-Host "1. Revisa el archivo .env y configura los valores necesarios"
Write-Host "2. Si es la primera vez, genera la clave: " -NoNewline
Write-Host "php artisan key:generate" -ForegroundColor Cyan

if ($Entorno -eq "development") {
    Write-Host "3. Crea la base de datos: " -NoNewline
    Write-Host "submsap_domcca_dev" -ForegroundColor Cyan
    Write-Host "4. Ejecuta migraciones: " -NoNewline
    Write-Host "php artisan migrate:fresh --seed" -ForegroundColor Cyan
}

if ($Entorno -eq "production") {
    Write-Host "3. Configura las credenciales de producción"
    Write-Host "4. Verifica " -NoNewline
    Write-Host "APP_DEBUG=false" -ForegroundColor Red
    Write-Host "5. Ejecuta: " -NoNewline
    Write-Host "php artisan config:cache" -ForegroundColor Cyan
}

if ($Entorno -eq "testing") {
    Write-Host "3. Los tests usarán SQLite en memoria"
    Write-Host "4. Ejecuta los tests: " -NoNewline
    Write-Host "php artisan test" -ForegroundColor Cyan
}

Write-Host ""
Write-Host "Limpiando cache de configuración..." -ForegroundColor Yellow
try {
    php artisan config:clear | Out-Null
    Write-Host "Cache limpiada correctamente" -ForegroundColor Green
} catch {
    Write-Host "No se pudo limpiar la cache (es normal si Laravel no está inicializado)" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "== ENTORNO CONFIGURADO: $Entorno ==" -ForegroundColor Green -BackgroundColor DarkGreen
Write-Host ""
