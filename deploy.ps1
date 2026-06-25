param(
    [string]$Environment = "production",
    [switch]$NoBuild,
    [switch]$NoMigrations
)

$ErrorActionPreference = "Stop"
$start = Get-Date

Write-Host "=== Deploying to $Environment ===" -ForegroundColor Cyan

# 1. Load environment file
$envFile = ".env.$Environment"
if (Test-Path $envFile) {
    Write-Host "Using environment file: $envFile" -ForegroundColor Yellow
    Copy-Item -Path $envFile -Destination ".env" -Force
} else {
    Write-Host "No .env.$Environment found, using existing .env" -ForegroundColor Yellow
}

# 2. Install PHP dependencies
Write-Host "Installing Composer dependencies..." -ForegroundColor Green
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev
if ($LASTEXITCODE -ne 0) { throw "Composer install failed" }

# 3. Install Node dependencies and build
if (-not $NoBuild) {
    Write-Host "Installing NPM dependencies..." -ForegroundColor Green
    npm ci --no-audit --no-fund
    if ($LASTEXITCODE -ne 0) { throw "npm ci failed" }

    Write-Host "Building frontend assets..." -ForegroundColor Green
    npm run build
    if ($LASTEXITCODE -ne 0) { throw "npm run build failed" }
}

# 4. Run migrations
if (-not $NoMigrations) {
    Write-Host "Running database migrations..." -ForegroundColor Green
    php artisan migrate --force
    if ($LASTEXITCODE -ne 0) { throw "Migrations failed" }
}

# 5. Cache Laravel config
Write-Host "Caching configuration..." -ForegroundColor Green
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# 6. Restart queue worker
Write-Host "Restarting queue worker..." -ForegroundColor Green
php artisan queue:restart

$elapsed = ((Get-Date) - $start).TotalSeconds
Write-Host "=== Deploy completed in ${elapsed}s ===" -ForegroundColor Green
