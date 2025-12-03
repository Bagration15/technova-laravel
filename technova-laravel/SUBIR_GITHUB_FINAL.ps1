# Script final para subir a GitHub
Clear-Host
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SUBIENDO A GITHUB" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = $PSScriptRoot
Set-Location $projectPath

# Verificar Git
Write-Host "Verificando Git..." -ForegroundColor Yellow
git --version
Write-Host ""

# Inicializar si es necesario
if (-not (Test-Path ".git")) {
    Write-Host "Inicializando Git..." -ForegroundColor Yellow
    git init
}

# Agregar archivos
Write-Host "Agregando archivos..." -ForegroundColor Yellow
git add .
Write-Host "✓ Archivos agregados" -ForegroundColor Green
Write-Host ""

# Mostrar estado
Write-Host "Archivos a subir:" -ForegroundColor Cyan
git status --short
Write-Host ""

# Hacer commit
Write-Host "Haciendo commit..." -ForegroundColor Yellow
git commit -m "Initial commit: TECHNOVA Laravel e-commerce project

- Sistema completo de e-commerce
- Panel de administración
- Gestión de productos, carrito y órdenes
- Autenticación de usuarios
- Exportación de órdenes a CSV"
Write-Host "✓ Commit realizado" -ForegroundColor Green
Write-Host ""

# Configurar branch main
Write-Host "Configurando branch main..." -ForegroundColor Yellow
git branch -M main
Write-Host "✓ Branch configurado" -ForegroundColor Green
Write-Host ""

# Conectar con GitHub
Write-Host "Conectando con GitHub..." -ForegroundColor Yellow
git remote remove origin 2>&1 | Out-Null
git remote add origin https://github.com/Bagration15/technova-laravel.git
Write-Host "✓ Repositorio remoto configurado" -ForegroundColor Green
Write-Host ""

# Subir a GitHub
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SUBIENDO A GITHUB..." -ForegroundColor Yellow
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Si te pide credenciales:" -ForegroundColor Yellow
Write-Host "  - Usuario: tu nombre de usuario de GitHub" -ForegroundColor White
Write-Host "  - Contraseña: usa un Personal Access Token (no tu contraseña)" -ForegroundColor White
Write-Host ""
Write-Host "Para crear un token: https://github.com/settings/tokens" -ForegroundColor Cyan
Write-Host ""

git push -u origin main

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Green
    Write-Host "  ✓ PROYECTO SUBIDO EXITOSAMENTE" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Tu proyecto está disponible en:" -ForegroundColor Cyan
    Write-Host "https://github.com/Bagration15/technova-laravel" -ForegroundColor White
} else {
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Red
    Write-Host "  ERROR AL SUBIR" -ForegroundColor Red
    Write-Host "========================================" -ForegroundColor Red
    Write-Host ""
    Write-Host "Posibles soluciones:" -ForegroundColor Yellow
    Write-Host "1. Verifica tu conexión a internet" -ForegroundColor White
    Write-Host "2. Usa un Personal Access Token en lugar de contraseña" -ForegroundColor White
    Write-Host "3. Verifica que el repositorio exista en GitHub" -ForegroundColor White
    Write-Host ""
    Write-Host "Para crear un token:" -ForegroundColor Cyan
    Write-Host "https://github.com/settings/tokens" -ForegroundColor White
    Write-Host "  - Click en 'Generate new token (classic)'" -ForegroundColor Gray
    Write-Host "  - Selecciona scope 'repo'" -ForegroundColor Gray
    Write-Host "  - Copia el token y úsalo como contraseña" -ForegroundColor Gray
}

Write-Host ""
Read-Host "Presiona Enter para salir"

