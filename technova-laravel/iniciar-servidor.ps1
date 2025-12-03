# Script para iniciar el servidor TECHNOVA Laravel
$ErrorActionPreference = "Continue"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  TECHNOVA LARAVEL - INICIAR SERVIDOR  " -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = $PSScriptRoot
Set-Location $projectPath

# Verificar PHP
Write-Host "Verificando PHP..." -ForegroundColor Yellow
try {
  $phpVersion = php -v 2>&1 | Select-Object -First 1
  Write-Host "  $phpVersion" -ForegroundColor Green
}
catch {
  Write-Host "  ERROR: PHP no encontrado" -ForegroundColor Red
  Read-Host "Presiona Enter para salir"
  exit 1
}

# Verificar que vendor existe
if (-not (Test-Path "vendor")) {
  Write-Host ""
  Write-Host "ERROR: Las dependencias no están instaladas" -ForegroundColor Red
  Write-Host "Ejecuta primero: composer install" -ForegroundColor Yellow
  Read-Host "Presiona Enter para salir"
  exit 1
}

# Verificar .env
if (-not (Test-Path ".env")) {
  Write-Host ""
  Write-Host "ERROR: Archivo .env no encontrado" -ForegroundColor Red
  Write-Host "Ejecuta primero el script de configuración" -ForegroundColor Yellow
  Read-Host "Presiona Enter para salir"
  exit 1
}

# Verificar base de datos
if (-not (Test-Path "database\database.sqlite")) {
  Write-Host ""
  Write-Host "Creando base de datos..." -ForegroundColor Yellow
  if (-not (Test-Path "database")) {
    New-Item -ItemType Directory -Path "database" -Force | Out-Null
  }
  New-Item -ItemType File -Path "database\database.sqlite" -Force | Out-Null
  Write-Host "  ✓ Base de datos creada" -ForegroundColor Green
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  Iniciando servidor..." -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "URL: http://127.0.0.1:8000" -ForegroundColor Cyan
Write-Host "Presiona Ctrl+C para detener el servidor" -ForegroundColor Yellow
Write-Host ""

# Iniciar servidor
php artisan serve --host=127.0.0.1 --port=8000

