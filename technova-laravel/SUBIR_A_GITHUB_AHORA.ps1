# Script para subir el proyecto a GitHub
Clear-Host
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SUBIENDO TECHNOVA A GITHUB" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = $PSScriptRoot
Set-Location $projectPath

# Paso 1: Inicializar Git
Write-Host "[1/6] Inicializando Git..." -ForegroundColor Yellow
if (-not (Test-Path ".git")) {
    git init
    Write-Host "  ✓ Git inicializado" -ForegroundColor Green
} else {
    Write-Host "  ✓ Git ya estaba inicializado" -ForegroundColor Green
}
Write-Host ""

# Paso 2: Agregar archivos
Write-Host "[2/6] Agregando archivos al staging..." -ForegroundColor Yellow
git add .
$fileCount = (git status --short | Measure-Object -Line).Lines
Write-Host "  ✓ $fileCount archivos agregados" -ForegroundColor Green
Write-Host ""

# Paso 3: Hacer commit
Write-Host "[3/6] Haciendo commit..." -ForegroundColor Yellow
$commitMessage = "Initial commit: TECHNOVA Laravel e-commerce project

- Sistema completo de e-commerce
- Panel de administración
- Gestión de productos, carrito y órdenes
- Autenticación de usuarios
- Exportación de órdenes a CSV"

git commit -m $commitMessage
if ($LASTEXITCODE -eq 0) {
    Write-Host "  ✓ Commit realizado exitosamente" -ForegroundColor Green
} else {
    Write-Host "  ⚠ No hay cambios nuevos para commitear" -ForegroundColor Yellow
}
Write-Host ""

# Paso 4: Configurar branch main
Write-Host "[4/6] Configurando branch main..." -ForegroundColor Yellow
git branch -M main 2>&1 | Out-Null
Write-Host "  ✓ Branch configurado como 'main'" -ForegroundColor Green
Write-Host ""

# Paso 5: Conectar con GitHub
Write-Host "[5/6] Conectando con GitHub..." -ForegroundColor Yellow
git remote remove origin 2>&1 | Out-Null
git remote add origin https://github.com/Bagration15/technova-laravel.git
$remote = git remote get-url origin
Write-Host "  ✓ Repositorio remoto configurado: $remote" -ForegroundColor Green
Write-Host ""

# Paso 6: Subir a GitHub
Write-Host "[6/6] Subiendo a GitHub..." -ForegroundColor Yellow
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  IMPORTANTE: CREDENCIALES" -ForegroundColor Yellow
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "Cuando te pida credenciales:" -ForegroundColor White
Write-Host "  Username: Bagration15" -ForegroundColor Cyan
Write-Host "  Password: Usa un Personal Access Token (NO tu contraseña)" -ForegroundColor Cyan
Write-Host ""
Write-Host "Si no tienes un token, créalo aquí:" -ForegroundColor Yellow
Write-Host "  https://github.com/settings/tokens" -ForegroundColor White
Write-Host ""
Write-Host "Instrucciones para crear token:" -ForegroundColor Yellow
Write-Host "  1. Click en 'Generate new token (classic)'" -ForegroundColor Gray
Write-Host "  2. Nombre: 'technova-laravel'" -ForegroundColor Gray
Write-Host "  3. Selecciona scope 'repo' (marca toda la casilla)" -ForegroundColor Gray
Write-Host "  4. Click 'Generate token'" -ForegroundColor Gray
Write-Host "  5. COPIA el token y úsalo como contraseña" -ForegroundColor Gray
Write-Host ""
Write-Host "Presiona Enter cuando estés listo para subir..." -ForegroundColor Cyan
Read-Host | Out-Null
Write-Host ""

# Intentar hacer push
git push -u origin main

Write-Host ""
if ($LASTEXITCODE -eq 0) {
    Write-Host "========================================" -ForegroundColor Green
    Write-Host "  ✓ PROYECTO SUBIDO EXITOSAMENTE" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "Tu proyecto está disponible en:" -ForegroundColor Cyan
    Write-Host "  https://github.com/Bagration15/technova-laravel" -ForegroundColor White
    Write-Host ""
    Write-Host "Puedes verificar abriendo ese enlace en tu navegador." -ForegroundColor Yellow
} else {
    Write-Host "========================================" -ForegroundColor Red
    Write-Host "  ERROR AL SUBIR" -ForegroundColor Red
    Write-Host "========================================" -ForegroundColor Red
    Write-Host ""
    Write-Host "Posibles causas:" -ForegroundColor Yellow
    Write-Host "  - Credenciales incorrectas" -ForegroundColor White
    Write-Host "  - No usaste un Personal Access Token" -ForegroundColor White
    Write-Host "  - Problema de conexión" -ForegroundColor White
    Write-Host ""
    Write-Host "Intenta nuevamente ejecutando:" -ForegroundColor Cyan
    Write-Host "  git push -u origin main" -ForegroundColor White
}

Write-Host ""
Read-Host "Presiona Enter para salir"

