$ErrorActionPreference = 'Stop'
$projectDir = $PSScriptRoot

# --- UTILIDADES GENERALES ---
function Write-Header ($Title) {
    Clear-Host
    Write-Host "==============================================================================" -ForegroundColor Cyan
    Write-Host "                      CEAS TABASCO - $Title" -ForegroundColor Cyan
    Write-Host "==============================================================================" -ForegroundColor Cyan
    Write-Host ""
}

function Suspend-Action {
    Write-Host "`nPresiona cualquier tecla para continuar..." -ForegroundColor Yellow
    $null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")
}

function Get-EnvVar ($Key) {
    $envPath = Join-Path $projectDir ".env"
    if (-not (Test-Path $envPath)) { return $null }
    $match = Select-String -Path $envPath -Pattern "^$Key=(.*)$"
    if ($match) { return $match.Matches.Groups[1].Value }
    return $null
}

# --- SERVICIOS DE BD ---
function Find-MysqlBinaries {
    $mysql = Get-Command mysql -ErrorAction SilentlyContinue
    $mysqldump = Get-Command mysqldump -ErrorAction SilentlyContinue
    if ($mysql -and $mysqldump) { return @{ "mysql" = $mysql.Source; "mysqldump" = $mysqldump.Source } }
    
    $locations = @("C:\xampp\mysql\bin", "C:\wamp64\bin\mysql\mysql*\bin", "C:\Program Files\MySQL\MySQL Server *\bin")
    foreach ($loc in $locations) {
        $resolved = Resolve-Path $loc -ErrorAction SilentlyContinue | Select-Object -ExpandProperty Path -First 1
        if ($resolved) {
            $m = Join-Path $resolved "mysql.exe"
            $md = Join-Path $resolved "mysqldump.exe"
            if ((Test-Path $m) -and (Test-Path $md)) {
                $env:PATH += ";$resolved"
                return @{ "mysql" = $m; "mysqldump" = $md }
            }
        }
    }
    return $null
}

function Get-DbServiceInfo {
    $port = Get-EnvVar "DB_PORT"
    if (-not $port) { $port = "3306" }
    $proc = Get-NetTCPConnection -LocalPort $port -ErrorAction SilentlyContinue | Where-Object State -EQ 'Listen' | Select-Object -First 1
    if (-not $proc) { return "Ningun servicio detectado (Puerto $port)" }
    $process = Get-Process -Id $proc.OwningProcess -ErrorAction SilentlyContinue
    if ($process.Name -match "mysqld") {
        if ($process.Path -match "xampp") { return "XAMPP MySQL (PID: $($process.Id))" }
        return "MySQL Local (PID: $($process.Id))"
    }
    if ($process.Name -match "docker") { return "Docker MySQL (PID: $($process.Id))" }
    return "Desconocido ($($process.Name))"
}

function Get-Databases ($mysqlExe, $user, $pass, $dbHost, $port) {
    try {
        $cmd = "& `"$mysqlExe`" -h $dbHost -P $port -u $user "
        if ($pass) { $cmd += "-p`"$pass`" " }
        $cmd += "-e `"SHOW DATABASES;`" -s"
        $dbs = Invoke-Expression $cmd 2>$null
        return $dbs | Where-Object { $_ -notmatch "information_schema|performance_schema|mysql|sys" -and $_ -notmatch '^\s*$' }
    } catch { return $null }
}

function Get-Tables ($mysqlExe, $user, $pass, $dbHost, $port, $dbName) {
    try {
        $cmd = "& `"$mysqlExe`" -h $dbHost -P $port -u $user "
        if ($pass) { $cmd += "-p`"$pass`" " }
        $cmd += "-e `"SHOW TABLES IN $dbName;`" -s"
        $tables = Invoke-Expression $cmd 2>$null
        return $tables | Where-Object { $_ -notmatch '^\s*$' }
    } catch { return $null }
}

# --- ACCIONES ENTORNO ---
function Start-Server {
    Write-Header "SERVIDOR LOCAL"
    Write-Host "Compilando assets..." -ForegroundColor Yellow
    npm run build
    Write-Host "Levantando servidor..." -ForegroundColor Yellow
    Start-Process "http://127.0.0.1:8000"
    php artisan serve --host=127.0.0.1 --port=8000
    Suspend-Action
}
function Start-Docker {
    Write-Header "DOCKER UP"
    $docker = Get-Command docker -ErrorAction SilentlyContinue
    if (-not $docker) { Write-Host "[ERROR] Docker no esta instalado." -ForegroundColor Red; Suspend-Action; return }
    docker compose up -d
    if ($?) { Write-Host "[OK] Contenedores levantados." -ForegroundColor Green; Start-Process "http://localhost" }
    Suspend-Action
}
function Stop-Docker { Write-Header "DOCKER DOWN"; docker compose down; Suspend-Action }

# --- ACCIONES BASE DE DATOS ---
function Start-Migrations { Write-Header "MIGRACIONES"; php artisan migrate --force; Suspend-Action }
function Reset-Database {
    Write-Header "RESET Y DATOS DEMO"
    $confirm = Read-Host "Esto ELIMINARA TODO. Continuar? (S/N)"
    if ($confirm -notmatch "^(?i)s") { return }
    php artisan migrate:fresh --seed --force
    if ($?) {
        Write-Host "`n[OK] Base de datos restablecida." -ForegroundColor Green
        Write-Host "--- CREDENCIALES DE DEMO ---" -ForegroundColor Cyan
        Write-Host "Admin: admin@ceas-demo.com / password123"
    }
    Suspend-Action
}

function Backup-Database {
    Write-Header "RESPALDO DE BD"
    $binaries = Find-MysqlBinaries
    if (-not $binaries) { Write-Host "[ERROR] MySQL tools no encontradas." -ForegroundColor Red; Suspend-Action; return }
    
    $hostName = Get-EnvVar "DB_HOST"; $port = Get-EnvVar "DB_PORT"; $user = Get-EnvVar "DB_USERNAME"; $pass = Get-EnvVar "DB_PASSWORD"
    $dbs = Get-Databases $binaries.mysql $user $pass $hostName $port
    if (-not $dbs) { Write-Host "[ERROR] Falla al conectar." -ForegroundColor Red; Suspend-Action; return }
    
    Write-Host "Bases de datos disponibles:" -ForegroundColor Cyan
    for ($i = 0; $i -lt $dbs.Count; $i++) { Write-Host "  $($i + 1). $($dbs[$i])" }
    $selInt = [int](Read-Host "`nSelecciona la BD (0 para cancelar)")
    if ($selInt -eq 0 -or $selInt -gt $dbs.Count) { return }
    $selectedDb = $dbs[$selInt - 1]
    
    $tables = Get-Tables $binaries.mysql $user $pass $hostName $port $selectedDb
    $tablesToExport = ""
    if ($tables) {
        Write-Host "`nOpciones de respaldo:" -ForegroundColor Cyan
        Write-Host "  1. Base de datos completa ($($tables.Count) tablas)"
        Write-Host "  2. Seleccionar tablas especificas"
        $tOpt = Read-Host "Opcion (1-2)"
        if ($tOpt -eq "2") {
            Write-Host "`nTablas en ${selectedDb}:" -ForegroundColor Cyan
            for ($i = 0; $i -lt $tables.Count; $i++) { Write-Host "  $($i + 1). $($tables[$i])" }
            $tSel = Read-Host "`nIngresa los numeros separados por coma (ej. 1,4,5)"
            $selectedTableNames = @()
            foreach ($n in $tSel.Split(",")) {
                $idx = [int]$n.Trim() - 1
                if ($idx -ge 0 -and $idx -lt $tables.Count) { $selectedTableNames += $tables[$idx] }
            }
            if ($selectedTableNames.Count -eq 0) { Write-Host "Ninguna seleccionada. Cancelando."; Suspend-Action; return }
            $tablesToExport = $selectedTableNames -join " "
        }
    }
    
    Add-Type -AssemblyName System.Windows.Forms
    $f = New-Object System.Windows.Forms.SaveFileDialog
    $f.Filter = "SQL (*.sql)|*.sql"
    $f.FileName = "${selectedDb}_backup.sql"
    if ($f.ShowDialog() -ne 'OK') { return }
    
    Write-Host "`nGenerando respaldo..." -ForegroundColor Cyan
    $dumpExe = $binaries.mysqldump
    $cmd = "& `"$dumpExe`" -h $hostName -P $port -u $user "
    if ($pass) { $cmd += "-p`"$pass`" " }
    $cmd += "$selectedDb $tablesToExport > `"$($f.FileName)`""
    Invoke-Expression $cmd
    if ($?) { Write-Host "[OK] Guardado en: $($f.FileName)" -ForegroundColor Green } else { Write-Host "[ERROR]" -ForegroundColor Red }
    Suspend-Action
}

function Restore-Database {
    Write-Header "RESTAURAR BD"
    $binaries = Find-MysqlBinaries
    if (-not $binaries) { Write-Host "[ERROR] MySQL tools no encontradas." -ForegroundColor Red; Suspend-Action; return }
    
    $hostName = Get-EnvVar "DB_HOST"; $port = Get-EnvVar "DB_PORT"; $user = Get-EnvVar "DB_USERNAME"; $pass = Get-EnvVar "DB_PASSWORD"
    $dbs = Get-Databases $binaries.mysql $user $pass $hostName $port
    if (-not $dbs) { Write-Host "[ERROR] Falla al conectar." -ForegroundColor Red; Suspend-Action; return }
    
    Write-Host "Bases de datos destino:" -ForegroundColor Cyan
    for ($i = 0; $i -lt $dbs.Count; $i++) { Write-Host "  $($i + 1). $($dbs[$i])" }
    $selInt = [int](Read-Host "`nSelecciona BD a SOBRESCRIBIR (0 cancelar)")
    if ($selInt -eq 0 -or $selInt -gt $dbs.Count) { return }
    $selectedDb = $dbs[$selInt - 1]
    
    Add-Type -AssemblyName System.Windows.Forms
    $f = New-Object System.Windows.Forms.OpenFileDialog
    $f.Filter = "SQL (*.sql)|*.sql"
    if ($f.ShowDialog() -ne 'OK') { return }
    
    Write-Host "`n[ADVERTENCIA] Vas a inyectar datos en '$selectedDb'." -ForegroundColor Red
    $confirm = Read-Host "Seguro? (S/N)"
    if ($confirm -notmatch "^(?i)s") { return }
    
    $mysqlExe = $binaries.mysql
    $cmd = "& `"$mysqlExe`" -h $hostName -P $port -u $user "
    if ($pass) { $cmd += "-p`"$pass`" " }
    $cmd += "$selectedDb < `"$($f.FileName)`""
    Invoke-Expression $cmd
    if ($?) { Write-Host "[OK] Restaurada." -ForegroundColor Green } else { Write-Host "[ERROR]" -ForegroundColor Red }
    Suspend-Action
}

function Inspect-SQL {
    Write-Header "INSPECCIONAR ARCHIVO SQL"
    Add-Type -AssemblyName System.Windows.Forms
    $f = New-Object System.Windows.Forms.OpenFileDialog
    $f.Filter = "SQL (*.sql)|*.sql"
    if ($f.ShowDialog() -ne 'OK') { return }
    
    Write-Host "Analizando $($f.FileName)..." -ForegroundColor Cyan
    $sqlMatches = Select-String -Path $f.FileName -Pattern "(?i)CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?\x60?([a-zA-Z0-9_]+)\x60?" -AllMatches
    $tables = $sqlMatches | ForEach-Object { $_.Matches.Groups[1].Value } | Select-Object -Unique
    
    if ($tables) {
        while ($true) {
            Write-Host "`n[OK] Tablas detectadas en el archivo:" -ForegroundColor Green
            for ($i = 0; $i -lt $tables.Count; $i++) {
                Write-Host "  $($i + 1). $($tables[$i])" -ForegroundColor Yellow
            }
            Write-Host "`nTotal: $($tables.Count) tablas encontradas." -ForegroundColor Cyan
            
            $tSel = Read-Host "`nDeseas inspeccionar los datos de alguna tabla? Ingresa su numero (0 para terminar la inspeccion)"
            if ($tSel -eq "0") { break }
            
            $tIdx = [int]$tSel - 1
            if ($tIdx -ge 0 -and $tIdx -lt $tables.Count) {
                $selTable = $tables[$tIdx]
                Write-Host "`n--- PREVISION DE DATOS: $selTable ---" -ForegroundColor Cyan
                $inserts = Select-String -Path $f.FileName -Pattern "(?i)INSERT\s+INTO\s+\x60?$selTable\x60?\s+" -SimpleMatch:$false
                
                if ($inserts) {
                    foreach ($insert in $inserts | Select-Object -First 5) {
                        $line = $insert.Line
                        if ($line.Length -gt 800) { $line = $line.Substring(0, 800) + " ... [TRUNCADO POR SEGURIDAD]" }
                        Write-Host $line -ForegroundColor Gray
                    }
                } else {
                    Write-Host "No se encontraron datos (INSERTs) para la tabla '$selTable'." -ForegroundColor Yellow
                }
                Write-Host "`n[Presiona Enter para continuar con el listado]" -ForegroundColor Yellow
                $null = Read-Host
                Clear-Host
            } else {
                Write-Host "Seleccion no valida." -ForegroundColor Red
            }
        }
    } else {
        Write-Host "`n[INFO] No se detectaron comandos CREATE TABLE en este archivo." -ForegroundColor Yellow
        Write-Host "Es posible que solo contenga datos (INSERTs) o que la estructura este ofuscada."
    }
    Suspend-Action
}

# --- ACCIONES SISTEMA ---
function Clear-SystemCache { Write-Header "LIMPIAR CACHES"; php artisan cache:clear; php artisan config:clear; php artisan route:clear; php artisan view:clear; Suspend-Action }
function Install-Dependencies { Write-Header "INSTALAR DEPENDENCIAS"; composer install; npm install; Suspend-Action }

# --- MENUS ---
function Show-MenuEntorno {
    while ($true) {
        Write-Header "ENTORNO LOCAL"
        Write-Host "  1. Iniciar Servidor (Artisan + NPM)"
        Write-Host "  2. Iniciar Docker Desktop"
        Write-Host "  3. Detener Docker"
        Write-Host "  0. Volver"
        $opt = Read-Host "`nOpcion (0-3)"
        switch ($opt) { "1"{Start-Server} "2"{Start-Docker} "3"{Stop-Docker} "0"{return} }
    }
}

function Show-MenuBD {
    while ($true) {
        Write-Header "BASE DE DATOS"
        Write-Host "  1. Ejecutar Migraciones"
        Write-Host "  2. Reset y Datos Demo"
        Write-Host "  3. Respaldar BD (Completa o por Tablas)"
        Write-Host "  4. Restaurar Backup"
        Write-Host "  5. Inspeccionar archivo .sql"
        Write-Host "  0. Volver"
        $opt = Read-Host "`nOpcion (0-5)"
        switch ($opt) { "1"{Start-Migrations} "2"{Reset-Database} "3"{Backup-Database} "4"{Restore-Database} "5"{Inspect-SQL} "0"{return} }
    }
}

function Show-MenuSistema {
    while ($true) {
        Write-Header "MANTENIMIENTO"
        Write-Host "  1. Limpiar Caches"
        Write-Host "  2. Instalar Dependencias (Composer/NPM)"
        Write-Host "  0. Volver"
        $opt = Read-Host "`nOpcion (0-2)"
        switch ($opt) { "1"{Clear-SystemCache} "2"{Install-Dependencies} "0"{return} }
    }
}

# --- BUCLE PRINCIPAL ---
while ($true) {
    Write-Header "MENU PRINCIPAL"
    Write-Host " DB DETECTADA: " -NoNewline -ForegroundColor Cyan; Write-Host (Get-DbServiceInfo) -ForegroundColor Yellow
    Write-Host "------------------------------------------------------------------------------"
    Write-Host "  1. [ENTORNO]  Servidor Local y Docker"
    Write-Host "  2. [DATOS]    Operaciones, Respaldos e Inspeccion SQL"
    Write-Host "  3. [SISTEMA]  Mantenimiento y Dependencias"
    Write-Host "  0. [SALIR]    Cerrar Gestor"
    Write-Host "------------------------------------------------------------------------------"
    
    $opt = Read-Host "`nSelecciona una categoria (0-3)"
    switch ($opt) {
        "1" { Show-MenuEntorno }
        "2" { Show-MenuBD }
        "3" { Show-MenuSistema }
        "0" { exit }
    }
}
