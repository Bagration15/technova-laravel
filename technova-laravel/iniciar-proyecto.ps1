# Script para iniciar el proyecto TECHNOVA Laravel
# Autor: Asistente AI
# Fecha: 2025

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TECHNOVA Laravel - Iniciar Proyecto  " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = $PSScriptRoot
Set-Location $projectPath

# Verificar si Composer está instalado
Write-Host "[1/7] Verificando Composer..." -ForegroundColor Yellow
try {
    $composerVersion = composer --version 2>&1
    Write-Host "✓ Composer encontrado" -ForegroundColor Green
}
catch {
    Write-Host "✗ Composer no está instalado. Por favor instálalo desde https://getcomposer.org/" -ForegroundColor Red
    exit 1
}

# Verificar si PHP está instalado
Write-Host "[2/7] Verificando PHP..." -ForegroundColor Yellow
try {
    $phpVersion = php -v 2>&1 | Select-Object -First 1
    Write-Host "✓ PHP encontrado: $phpVersion" -ForegroundColor Green
}
catch {
    Write-Host "✗ PHP no está instalado. Por favor instálalo desde https://www.php.net/" -ForegroundColor Red
    exit 1
}

# Instalar dependencias de Composer
Write-Host "[3/7] Instalando dependencias de Composer..." -ForegroundColor Yellow
if (Test-Path "vendor") {
    Write-Host "✓ Dependencias ya instaladas" -ForegroundColor Green
}
else {
    composer install
    if ($LASTEXITCODE -ne 0) {
        Write-Host "✗ Error al instalar dependencias" -ForegroundColor Red
        exit 1
    }
    Write-Host "✓ Dependencias instaladas correctamente" -ForegroundColor Green
}

# Configurar archivo .env
Write-Host "[4/7] Configurando archivo .env..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
    if (Test-Path ".env.example") {
        Copy-Item ".env.example" ".env"
        Write-Host "✓ Archivo .env creado desde .env.example" -ForegroundColor Green
    }
    else {
        Write-Host "⚠ Archivo .env.example no encontrado. Creando .env básico..." -ForegroundColor Yellow
        # Crear .env básico
        $envContent = @"
APP_NAME=TECHNOVA
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=sqlite
DB_DATABASE=$($projectPath)\database\database.sqlite

SESSION_DRIVER=file
SESSION_LIFETIME=120

MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS=hello@example.com
MAIL_FROM_NAME=TECHNOVA
"@
        $envContent | Out-File -FilePath ".env" -Encoding UTF8
    }
    
    # Generar clave de aplicación
    php artisan key:generate
    Write-Host "✓ Clave de aplicación generada" -ForegroundColor Green
}
else {
    Write-Host "✓ Archivo .env ya existe" -ForegroundColor Green
}

# Configurar base de datos SQLite
Write-Host "[5/7] Configurando base de datos SQLite..." -ForegroundColor Yellow
if (-not (Test-Path "database")) {
    New-Item -ItemType Directory -Path "database" | Out-Null
}
if (-not (Test-Path "database\database.sqlite")) {
    New-Item -ItemType File -Path "database\database.sqlite" | Out-Null
    Write-Host "✓ Archivo database.sqlite creado" -ForegroundColor Green
}
else {
    Write-Host "✓ Base de datos SQLite ya existe" -ForegroundColor Green
}

# Actualizar .env para usar SQLite
$envContent = Get-Content ".env" -Raw
if ($envContent -notmatch "DB_CONNECTION=sqlite") {
    $envContent = $envContent -replace "DB_CONNECTION=.*", "DB_CONNECTION=sqlite"
    $dbPath = "$projectPath\database\database.sqlite"
    $envContent = $envContent -replace "DB_DATABASE=.*", "DB_DATABASE=$dbPath"
    Set-Content ".env" $envContent
    Write-Host "✓ Configuración de base de datos actualizada" -ForegroundColor Green
}

# Ejecutar migraciones y seeders
Write-Host "[6/7] Ejecutando migraciones y seeders..." -ForegroundColor Yellow
php artisan migrate:fresh --seed
if ($LASTEXITCODE -eq 0) {
    Write-Host "✓ Base de datos migrada y poblada con datos de ejemplo" -ForegroundColor Green
}
else {
    Write-Host "⚠ Error al ejecutar migraciones. Intentando continuar..." -ForegroundColor Yellow
}

# Iniciar servidor
Write-Host "[7/7] Iniciando servidor de desarrollo..." -ForegroundColor Yellow
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  ✓ Proyecto configurado correctamente  " -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Credenciales de acceso:" -ForegroundColor Yellow
Write-Host "  Admin:    admin@technova.test / password" -ForegroundColor White
Write-Host "  Usuario:  julian@test.com / 12345678" -ForegroundColor White
Write-Host ""
Write-Host "El servidor se iniciará en: http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "Presiona Ctrl+C para detener el servidor" -ForegroundColor Yellow
Write-Host ""

php artisan serve

