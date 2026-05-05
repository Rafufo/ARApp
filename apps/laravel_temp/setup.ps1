# AR Beni Culturali — Setup script
# Run from: C:\...\detectImage\apps\laravel_temp

param(
    [string]$DbPassword = ""
)

$mysql = "C:\Program Files\MySQL\MySQL Server 8.0\bin\mysql.exe"
$artisan = ".\artisan"
$envFile = ".\.env"

Write-Host "`n=== AR Beni Culturali — Setup ===" -ForegroundColor Cyan

# 1. Get MySQL password if not provided
if ([string]::IsNullOrEmpty($DbPassword)) {
    $secPwd = Read-Host "MySQL root password" -AsSecureString
    $DbPassword = [Runtime.InteropServices.Marshal]::PtrToStringAuto(
        [Runtime.InteropServices.Marshal]::SecureStringToBSTR($secPwd)
    )
}

# 2. Update .env password
(Get-Content $envFile) -replace "DB_PASSWORD=.*", "DB_PASSWORD=$DbPassword" |
    Set-Content $envFile
Write-Host "[1/5] .env aggiornato" -ForegroundColor Green

# 3. Create database
Write-Host "[2/5] Creazione database ar_beni_culturali..." -ForegroundColor Yellow
$sql = "CREATE DATABASE IF NOT EXISTS ar_beni_culturali CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
& $mysql -u root -h 127.0.0.1 -P 3036 "-p$DbPassword" -e $sql 2>&1
if ($LASTEXITCODE -eq 0) {
    Write-Host "      Database creato/verificato." -ForegroundColor Green
} else {
    Write-Host "      ERRORE creazione database." -ForegroundColor Red
    exit 1
}

# 4. Run migrations
Write-Host "[3/5] Esecuzione migration..." -ForegroundColor Yellow
php $artisan migrate --force --no-interaction
if ($LASTEXITCODE -ne 0) { Write-Host "      ERRORE migration." -ForegroundColor Red; exit 1 }
Write-Host "      Migration completate." -ForegroundColor Green

# 5. Run seeder
Write-Host "[4/5] Esecuzione seeder demo..." -ForegroundColor Yellow
php $artisan db:seed --class=ArDemoSeeder --no-interaction
if ($LASTEXITCODE -ne 0) { Write-Host "      ERRORE seeder." -ForegroundColor Red; exit 1 }
Write-Host "      Seeder completato." -ForegroundColor Green

# 6. Storage link
Write-Host "[5/5] Storage symlink..." -ForegroundColor Yellow
php $artisan storage:link --no-interaction 2>&1
Write-Host "      Storage link creato." -ForegroundColor Green

Write-Host "`n=== Setup completato! ===" -ForegroundColor Cyan
Write-Host "Avvia il server con:  php artisan serve" -ForegroundColor White
Write-Host "API:  http://127.0.0.1:8000/api/sites" -ForegroundColor White
