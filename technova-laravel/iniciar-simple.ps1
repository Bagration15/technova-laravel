# Script simplificado para iniciar TECHNOVA Laravel
$ErrorActionPreference = "Continue"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TECHNOVA Laravel - Iniciar Proyecto  " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

Set-Location $PSScriptRoot

# 1. Verificar Composer
Write-Host "[1/6] Verificando Composer..." -ForegroundColor Yellow
try {
  composer --version | Out-Null
  Write-Host "✓ Composer encontrado" -ForegroundColor Green
}
catch {
  Write-Host "✗ Composer no encontrado" -ForegroundColor Red
  exit 1
}

# 2. Instalar dependencias si no existen
Write-Host "[2/6] Verificando dependencias..." -ForegroundColor Yellow
if (-not (Test-Path "vendor")) {
  Write-Host "Instalando dependencias de Composer..." -ForegroundColor Yellow
  composer install
  if ($LASTEXITCODE -ne 0) {
    Write-Host "✗ Error al instalar dependencias" -ForegroundColor Red
    exit 1
  }
  Write-Host "✓ Dependencias instaladas" -ForegroundColor Green
}
else {
  Write-Host "✓ Dependencias ya instaladas" -ForegroundColor Green
}

# 3. Configurar .env
Write-Host "[3/6] Configurando .env..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
  if (Test-Path ".env.example") {
    Copy-Item ".env.example" ".env"
    Write-Host "✓ .env creado desde .env.example" -ForegroundColor Green
  }
  else {
    # Crear .env básico
    $envText = "APP_NAME=TECHNOVA`nAPP_ENV=local`nAPP_KEY=`nAPP_DEBUG=true`nAPP_URL=http://localhost`n`nDB_CONNECTION=sqlite`nDB_DATABASE=$PSScriptRoot\database\database.sqlite`n`nSESSION_DRIVER=file`nSESSION_LIFETIME=120"
    $envText | Out-File -FilePath ".env" -Encoding ASCII
    Write-Host "✓ .env básico creado" -ForegroundColor Green
  }
  php artisan key:generate | Out-Null
  Write-Host "✓ Clave de aplicación generada" -ForegroundColor Green
}
else {
  Write-Host "✓ .env ya existe" -ForegroundColor Green
}

# 4. Configurar base de datos SQLite
Write-Host "[4/6] Configurando base de datos..." -ForegroundColor Yellow
if (-not (Test-Path "database")) {
  New-Item -ItemType Directory -Path "database" | Out-Null
}
if (-not (Test-Path "database\database.sqlite")) {
  New-Item -ItemType File -Path "database\database.sqlite" | Out-Null
  Write-Host "✓ Base de datos SQLite creada" -ForegroundColor Green
}
else {
  Write-Host "✓ Base de datos ya existe" -ForegroundColor Green
}

# 5. Ejecutar migraciones
Write-Host "[5/6] Ejecutando migraciones..." -ForegroundColor Yellow
php artisan migrate:fresh --seed
if ($LASTEXITCODE -eq 0) {
  Write-Host "✓ Base de datos migrada" -ForegroundColor Green
}
else {
  Write-Host "⚠ Error en migraciones" -ForegroundColor Yellow
}

# 6. Iniciar servidor
Write-Host "[6/6] Iniciando servidor..." -ForegroundColor Yellow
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

php artisan serve

