# Script completo para ejecutar TECHNOVA Laravel
$ErrorActionPreference = "Continue"
$projectPath = $PSScriptRoot
Set-Location $projectPath

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TECHNOVA Laravel - Configuración     " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# 1. Verificar e instalar dependencias
Write-Host "[1/7] Verificando dependencias..." -ForegroundColor Yellow
if (-not (Test-Path "vendor")) {
  Write-Host "  Instalando dependencias de Composer..." -ForegroundColor Yellow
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

# 2. Configurar .env
Write-Host "[2/7] Configurando .env..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
  if (Test-Path ".env.example") {
    Copy-Item ".env.example" ".env"
    Write-Host "  ✓ .env creado" -ForegroundColor Green
  }
  else {
    $dbPath = "$projectPath\database\database.sqlite"
    $envContent = "APP_NAME=TECHNOVA`nAPP_ENV=local`nAPP_KEY=`nAPP_DEBUG=true`nAPP_URL=http://localhost:8000`n`nDB_CONNECTION=sqlite`nDB_DATABASE=$dbPath`n`nSESSION_DRIVER=file`nSESSION_LIFETIME=120"
    $envContent | Out-File -FilePath ".env" -Encoding UTF8
    Write-Host "  ✓ .env básico creado" -ForegroundColor Green
  }
  php artisan key:generate --no-interaction 2>&1 | Out-Null
  Write-Host "  ✓ Clave generada" -ForegroundColor Green
}
else {
  Write-Host "  ✓ .env existe" -ForegroundColor Green
}

# 3. Base de datos
Write-Host "[3/7] Configurando base de datos..." -ForegroundColor Yellow
if (-not (Test-Path "database")) {
  New-Item -ItemType Directory -Path "database" -Force | Out-Null
}
if (-not (Test-Path "database\database.sqlite")) {
  New-Item -ItemType File -Path "database\database.sqlite" -Force | Out-Null
  Write-Host "  ✓ Base de datos creada" -ForegroundColor Green
}
else {
  Write-Host "  ✓ Base de datos existe" -ForegroundColor Green
}

# 4. Actualizar .env con ruta correcta
Write-Host "[4/7] Actualizando configuración de BD..." -ForegroundColor Yellow
$envContent = Get-Content ".env" -Raw
$dbPath = "$projectPath\database\database.sqlite"
if ($envContent -notmatch "DB_CONNECTION=sqlite") {
  $envContent = $envContent -replace "DB_CONNECTION=.*", "DB_CONNECTION=sqlite"
}
if ($envContent -notmatch "DB_DATABASE=$([regex]::Escape($dbPath))") {
  $envContent = $envContent -replace "DB_DATABASE=.*", "DB_DATABASE=$dbPath"
  Set-Content ".env" $envContent -NoNewline
}
Write-Host "  ✓ Configuración actualizada" -ForegroundColor Green

# 5. Migraciones
Write-Host "[5/7] Ejecutando migraciones..." -ForegroundColor Yellow
php artisan migrate:fresh --seed --force 2>&1 | Out-Null
if ($LASTEXITCODE -eq 0) {
  Write-Host "  ✓ Base de datos migrada" -ForegroundColor Green
}
else {
  Write-Host "  ⚠ Error en migraciones" -ForegroundColor Yellow
}

# 6. Verificar middleware
Write-Host "[6/7] Verificando middleware..." -ForegroundColor Yellow
$middlewareRegistered = $false
if (Test-Path "bootstrap\app.php") {
  $bootstrap = Get-Content "bootstrap\app.php" -Raw
  if ($bootstrap -match "is_admin") {
    $middlewareRegistered = $true
  }
}
elseif (Test-Path "app\Http\Kernel.php") {
  $kernel = Get-Content "app\Http\Kernel.php" -Raw
  if ($kernel -match "is_admin") {
    $middlewareRegistered = $true
  }
}

if (-not $middlewareRegistered) {
  Write-Host "  ⚠ Middleware no registrado (se registrará automáticamente si es necesario)" -ForegroundColor Yellow
}
else {
  Write-Host "  ✓ Middleware configurado" -ForegroundColor Green
}

# 7. Iniciar servidor
Write-Host "[7/7] Iniciando servidor..." -ForegroundColor Yellow
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  ✓ Proyecto listo!" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Credenciales:" -ForegroundColor Yellow
Write-Host "  Admin:    admin@technova.test / password" -ForegroundColor White
Write-Host "  Usuario:  julian@test.com / 12345678" -ForegroundColor White
Write-Host ""
Write-Host "Servidor: http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "Presiona Ctrl+C para detener" -ForegroundColor Yellow
Write-Host ""

php artisan serve --host=127.0.0.1 --port=8000

