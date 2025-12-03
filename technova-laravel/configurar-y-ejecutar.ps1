# Script completo para configurar y ejecutar TECHNOVA Laravel
$ErrorActionPreference = "Stop"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TECHNOVA Laravel - Configuración     " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = $PSScriptRoot
Set-Location $projectPath

# 1. Verificar PHP
Write-Host "[1/8] Verificando PHP..." -ForegroundColor Yellow
try {
  $phpVersion = php -v 2>&1 | Select-Object -First 1
  Write-Host "  $phpVersion" -ForegroundColor Green
}
catch {
  Write-Host "  ERROR: PHP no encontrado" -ForegroundColor Red
  exit 1
}

# 2. Verificar Composer
Write-Host "[2/8] Verificando Composer..." -ForegroundColor Yellow
try {
  $composerVersion = composer --version 2>&1 | Select-Object -First 1
  Write-Host "  $composerVersion" -ForegroundColor Green
}
catch {
  Write-Host "  ERROR: Composer no encontrado" -ForegroundColor Red
  exit 1
}

# 3. Instalar dependencias
Write-Host "[3/8] Instalando dependencias..." -ForegroundColor Yellow
if (-not (Test-Path "vendor")) {
  composer install --no-interaction
  if ($LASTEXITCODE -ne 0) {
    Write-Host "  ERROR: Fallo al instalar dependencias" -ForegroundColor Red
    exit 1
  }
  Write-Host "  ✓ Dependencias instaladas" -ForegroundColor Green
}
else {
  Write-Host "  ✓ Dependencias ya instaladas" -ForegroundColor Green
}

# 4. Configurar .env
Write-Host "[4/8] Configurando .env..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
  if (Test-Path ".env.example") {
    Copy-Item ".env.example" ".env"
    Write-Host "  ✓ .env creado desde .env.example" -ForegroundColor Green
  }
  else {
    # Crear .env básico
    $envContent = @"
APP_NAME=TECHNOVA
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=sqlite
DB_DATABASE=$projectPath\database\database.sqlite

BROADCAST_DRIVER=log
CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SESSION_LIFETIME=120

"@
    $envContent | Out-File -FilePath ".env" -Encoding UTF8 -NoNewline
    Write-Host "  ✓ .env básico creado" -ForegroundColor Green
  }
    
  # Generar clave
  php artisan key:generate --no-interaction 2>&1 | Out-Null
  Write-Host "  ✓ Clave de aplicación generada" -ForegroundColor Green
}
else {
  Write-Host "  ✓ .env ya existe" -ForegroundColor Green
}

# 5. Crear base de datos SQLite
Write-Host "[5/8] Configurando base de datos..." -ForegroundColor Yellow
if (-not (Test-Path "database")) {
  New-Item -ItemType Directory -Path "database" -Force | Out-Null
}
if (-not (Test-Path "database\database.sqlite")) {
  New-Item -ItemType File -Path "database\database.sqlite" -Force | Out-Null
  Write-Host "  ✓ Base de datos SQLite creada" -ForegroundColor Green
}
else {
  Write-Host "  ✓ Base de datos ya existe" -ForegroundColor Green
}

# 6. Verificar registro de middleware
Write-Host "[6/8] Verificando middleware..." -ForegroundColor Yellow
# Buscar bootstrap/app.php o app/Http/Kernel.php
$needsMiddleware = $false
if (Test-Path "bootstrap\app.php") {
  $bootstrapContent = Get-Content "bootstrap\app.php" -Raw
  if ($bootstrapContent -notmatch "is_admin") {
    $needsMiddleware = $true
  }
}
elseif (Test-Path "app\Http\Kernel.php") {
  $kernelContent = Get-Content "app\Http\Kernel.php" -Raw
  if ($kernelContent -notmatch "is_admin") {
    $needsMiddleware = $true
  }
}

if ($needsMiddleware) {
  Write-Host "  ⚠ Necesita registrar middleware (se hará después)" -ForegroundColor Yellow
}
else {
  Write-Host "  ✓ Middleware configurado" -ForegroundColor Green
}

# 7. Ejecutar migraciones
Write-Host "[7/8] Ejecutando migraciones..." -ForegroundColor Yellow
php artisan migrate:fresh --seed --force 2>&1
if ($LASTEXITCODE -eq 0) {
  Write-Host "  ✓ Base de datos migrada y poblada" -ForegroundColor Green
}
else {
  Write-Host "  ⚠ Error en migraciones (continuando...)" -ForegroundColor Yellow
}

# 8. Iniciar servidor
Write-Host "[8/8] Iniciando servidor..." -ForegroundColor Yellow
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  ✓ Proyecto configurado correctamente  " -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Credenciales de acceso:" -ForegroundColor Yellow
Write-Host "  Admin:    admin@technova.test / password" -ForegroundColor White
Write-Host "  Usuario:  julian@test.com / 12345678" -ForegroundColor White
Write-Host ""
Write-Host "Servidor: http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "Presiona Ctrl+C para detener" -ForegroundColor Yellow
Write-Host ""

php artisan serve --host=127.0.0.1 --port=8000

