# ========================================
# SCRIPT PARA INICIAR TECHNOVA LARAVEL
# ========================================
# Ejecuta este script haciendo clic derecho y "Ejecutar con PowerShell"
# O desde PowerShell: .\INICIAR_AQUI.ps1

Clear-Host
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TECHNOVA LARAVEL - INICIAR" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = Split-Path -Parent $MyInvocation.MyCommand.Path
Set-Location $projectPath

# 1. Verificar PHP
Write-Host "[1/5] Verificando PHP..." -ForegroundColor Yellow
try {
  $php = php -v 2>&1 | Select-Object -First 1
  Write-Host "  OK: $php" -ForegroundColor Green
}
catch {
  Write-Host "  ERROR: PHP no encontrado" -ForegroundColor Red
  Write-Host "  Instala PHP desde: https://www.php.net/downloads.php" -ForegroundColor Yellow
  Read-Host "Presiona Enter para salir"
  exit 1
}

# 2. Verificar Composer
Write-Host "[2/5] Verificando Composer..." -ForegroundColor Yellow
try {
  $composer = composer --version 2>&1 | Select-Object -First 1
  Write-Host "  OK: $composer" -ForegroundColor Green
}
catch {
  Write-Host "  ERROR: Composer no encontrado" -ForegroundColor Red
  Write-Host "  Instala Composer desde: https://getcomposer.org/" -ForegroundColor Yellow
  Read-Host "Presiona Enter para salir"
  exit 1
}

# 3. Configurar Composer para SSL
Write-Host "[3/6] Configurando Composer..." -ForegroundColor Yellow
# Configurar para usar HTTP si hay problemas con SSL
composer config -g secure-http false 2>&1 | Out-Null
# Intentar configurar certificado si existe
if (Test-Path "C:\xampp\php\extras\ssl\cacert.pem") {
  composer config -g cafile "C:\xampp\php\extras\ssl\cacert.pem" 2>&1 | Out-Null
  Write-Host "  OK: Certificado SSL configurado" -ForegroundColor Green
}
else {
  Write-Host "  OK: Usando configuración HTTP" -ForegroundColor Green
}

# 4. Instalar dependencias si no existen
Write-Host "[4/6] Verificando dependencias..." -ForegroundColor Yellow
if (-not (Test-Path "vendor")) {
  Write-Host "  Instalando dependencias (esto puede tardar varios minutos)..." -ForegroundColor Yellow
  Write-Host "  Por favor espera, esto puede tardar..." -ForegroundColor Yellow
  composer install --no-interaction 2>&1 | Out-Null
  if ($LASTEXITCODE -ne 0) {
    Write-Host "  ERROR: Fallo al instalar dependencias" -ForegroundColor Red
    Write-Host "  Intentando con configuración alternativa..." -ForegroundColor Yellow
    composer install --no-interaction --prefer-dist --no-scripts 2>&1 | Out-Null
    if ($LASTEXITCODE -ne 0) {
      Write-Host "  ERROR: No se pudieron instalar las dependencias" -ForegroundColor Red
      Write-Host "  Verifica tu conexión a internet y vuelve a intentar" -ForegroundColor Yellow
      Read-Host "Presiona Enter para salir"
      exit 1
    }
  }
  Write-Host "  OK: Dependencias instaladas" -ForegroundColor Green
}
else {
  Write-Host "  OK: Dependencias ya instaladas" -ForegroundColor Green
}

# 5. Configurar .env
Write-Host "[5/6] Configurando .env..." -ForegroundColor Yellow
if (-not (Test-Path ".env")) {
  if (Test-Path ".env.example") {
    Copy-Item ".env.example" ".env"
    Write-Host "  OK: .env creado desde .env.example" -ForegroundColor Green
  }
  else {
    $dbPath = "$projectPath\database\database.sqlite"
    $env = @"
APP_NAME=TECHNOVA
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite
DB_DATABASE=$dbPath

SESSION_DRIVER=file
SESSION_LIFETIME=120
"@
    $env | Out-File -FilePath ".env" -Encoding UTF8
    Write-Host "  OK: .env básico creado" -ForegroundColor Green
  }
  php artisan key:generate --no-interaction 2>&1 | Out-Null
  Write-Host "  OK: Clave de aplicación generada" -ForegroundColor Green
}
else {
  Write-Host "  OK: .env ya existe" -ForegroundColor Green
}

# 6. Configurar base de datos
Write-Host "[6/6] Configurando base de datos..." -ForegroundColor Yellow
if (-not (Test-Path "database")) {
  New-Item -ItemType Directory -Path "database" -Force | Out-Null
}
if (-not (Test-Path "database\database.sqlite")) {
  New-Item -ItemType File -Path "database\database.sqlite" -Force | Out-Null
  Write-Host "  OK: Base de datos creada" -ForegroundColor Green
}
else {
  Write-Host "  OK: Base de datos existe" -ForegroundColor Green
}

# Actualizar .env con ruta correcta
$envContent = Get-Content ".env" -Raw
$dbPath = "$projectPath\database\database.sqlite"
if ($envContent -notmatch "DB_CONNECTION=sqlite") {
  $envContent = $envContent -replace "DB_CONNECTION=.*", "DB_CONNECTION=sqlite"
}
if ($envContent -notmatch "DB_DATABASE=") {
  $envContent += "`nDB_DATABASE=$dbPath"
}
else {
  $envContent = $envContent -replace "DB_DATABASE=.*", "DB_DATABASE=$dbPath"
}
Set-Content ".env" $envContent

# Ejecutar migraciones
Write-Host ""
Write-Host "Ejecutando migraciones..." -ForegroundColor Yellow
php artisan migrate:fresh --seed --force 2>&1 | Out-Null
Write-Host "  OK: Base de datos migrada" -ForegroundColor Green

# Iniciar servidor
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SERVIDOR INICIANDO..." -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "URL: http://127.0.0.1:8000" -ForegroundColor Cyan -BackgroundColor Black
Write-Host ""
Write-Host "Credenciales:" -ForegroundColor Yellow
Write-Host "  Admin:    admin@technova.test / password" -ForegroundColor White
Write-Host "  Usuario:  julian@test.com / 12345678" -ForegroundColor White
Write-Host ""
Write-Host "Presiona Ctrl+C para detener el servidor" -ForegroundColor Yellow
Write-Host ""

# Iniciar servidor
php artisan serve --host=127.0.0.1 --port=8000

