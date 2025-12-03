# Script para subir el proyecto TECHNOVA Laravel a GitHub
$ErrorActionPreference = "Continue"

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SUBIR PROYECTO A GITHUB" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$projectPath = $PSScriptRoot
Set-Location $projectPath

# 1. Verificar Git
Write-Host "[1/6] Verificando Git..." -ForegroundColor Yellow
try {
    $gitVersion = git --version 2>&1
    Write-Host "  OK: $gitVersion" -ForegroundColor Green
} catch {
    Write-Host "  ERROR: Git no está instalado" -ForegroundColor Red
    Write-Host "  Instala Git desde: https://git-scm.com/downloads" -ForegroundColor Yellow
    Read-Host "Presiona Enter para salir"
    exit 1
}

# 2. Verificar si ya es un repositorio Git
Write-Host "[2/6] Verificando repositorio Git..." -ForegroundColor Yellow
if (-not (Test-Path ".git")) {
    Write-Host "  Inicializando repositorio Git..." -ForegroundColor Yellow
    git init
    Write-Host "  OK: Repositorio inicializado" -ForegroundColor Green
} else {
    Write-Host "  OK: Repositorio Git ya existe" -ForegroundColor Green
}

# 3. Verificar .gitignore
Write-Host "[3/6] Verificando .gitignore..." -ForegroundColor Yellow
if (-not (Test-Path ".gitignore")) {
    Write-Host "  Creando .gitignore..." -ForegroundColor Yellow
    # Crear .gitignore básico para Laravel
    $gitignore = @"
/node_modules
/public/hot
/public/storage
/storage/*.key
/vendor
.env
.env.backup
.env.production
.phpunit.result.cache
Homestead.json
Homestead.yaml
npm-debug.log
yarn-error.log
/.idea
/.vscode
database/database.sqlite
database/database.sqlite-journal
"@
    $gitignore | Out-File -FilePath ".gitignore" -Encoding UTF8
    Write-Host "  OK: .gitignore creado" -ForegroundColor Green
} else {
    Write-Host "  OK: .gitignore existe" -ForegroundColor Green
}

# 4. Agregar archivos
Write-Host "[4/6] Agregando archivos..." -ForegroundColor Yellow
git add .
$status = git status --short
if ($status) {
    Write-Host "  Archivos a subir:" -ForegroundColor Cyan
    git status --short | ForEach-Object { Write-Host "    $_" -ForegroundColor Gray }
    Write-Host "  OK: Archivos agregados" -ForegroundColor Green
} else {
    Write-Host "  OK: No hay cambios nuevos" -ForegroundColor Green
}

# 5. Hacer commit
Write-Host "[5/6] Haciendo commit..." -ForegroundColor Yellow
$hasChanges = git diff --cached --quiet
if (-not $hasChanges) {
    Write-Host "  No hay cambios para commitear" -ForegroundColor Yellow
} else {
    git commit -m "Initial commit: TECHNOVA Laravel e-commerce project" 2>&1 | Out-Null
    if ($LASTEXITCODE -eq 0) {
        Write-Host "  OK: Commit realizado" -ForegroundColor Green
    } else {
        Write-Host "  ERROR: Fallo al hacer commit" -ForegroundColor Red
    }
}

# 6. Instrucciones para conectar con GitHub
Write-Host "[6/6] Instrucciones para GitHub..." -ForegroundColor Yellow
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  SIGUIENTE PASO: CONECTAR CON GITHUB" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "1. Ve a https://github.com y crea un nuevo repositorio" -ForegroundColor White
Write-Host "   (o usa uno existente)" -ForegroundColor Gray
Write-Host ""
Write-Host "2. Copia la URL del repositorio (ejemplo:)" -ForegroundColor White
Write-Host "   https://github.com/TU_USUARIO/technova-laravel.git" -ForegroundColor Cyan
Write-Host ""
Write-Host "3. Ejecuta estos comandos:" -ForegroundColor White
Write-Host ""
Write-Host "   git remote add origin [URL_DE_TU_REPOSITORIO]" -ForegroundColor Yellow
Write-Host "   git branch -M main" -ForegroundColor Yellow
Write-Host "   git push -u origin main" -ForegroundColor Yellow
Write-Host ""
Write-Host "O si prefieres, puedo ayudarte a hacerlo ahora." -ForegroundColor Cyan
Write-Host ""
$response = Read-Host "¿Quieres que te ayude a conectarlo ahora? (S/N)"

if ($response -eq "S" -or $response -eq "s" -or $response -eq "Y" -or $response -eq "y") {
    Write-Host ""
    $repoUrl = Read-Host "Ingresa la URL de tu repositorio de GitHub"
    
    if ($repoUrl) {
        Write-Host ""
        Write-Host "Conectando con GitHub..." -ForegroundColor Yellow
        
        # Verificar si ya existe el remote
        $existingRemote = git remote get-url origin 2>&1
        if ($LASTEXITCODE -eq 0) {
            Write-Host "  Ya existe un remote 'origin'" -ForegroundColor Yellow
            $update = Read-Host "  ¿Quieres actualizarlo? (S/N)"
            if ($update -eq "S" -or $update -eq "s") {
                git remote set-url origin $repoUrl
                Write-Host "  OK: Remote actualizado" -ForegroundColor Green
            }
        } else {
            git remote add origin $repoUrl
            Write-Host "  OK: Remote agregado" -ForegroundColor Green
        }
        
        # Cambiar a branch main
        git branch -M main 2>&1 | Out-Null
        
        # Hacer push
        Write-Host ""
        Write-Host "Subiendo a GitHub..." -ForegroundColor Yellow
        Write-Host "  (Puede pedirte credenciales de GitHub)" -ForegroundColor Gray
        git push -u origin main
        
        if ($LASTEXITCODE -eq 0) {
            Write-Host ""
            Write-Host "========================================" -ForegroundColor Green
            Write-Host "  ✓ PROYECTO SUBIDO EXITOSAMENTE" -ForegroundColor Green
            Write-Host "========================================" -ForegroundColor Green
            Write-Host ""
            Write-Host "Tu proyecto está disponible en:" -ForegroundColor Cyan
            Write-Host $repoUrl -ForegroundColor White
        } else {
            Write-Host ""
            Write-Host "ERROR: No se pudo subir el proyecto" -ForegroundColor Red
            Write-Host "Verifica:" -ForegroundColor Yellow
            Write-Host "  - Tu conexión a internet" -ForegroundColor White
            Write-Host "  - Tus credenciales de GitHub" -ForegroundColor White
            Write-Host "  - Que el repositorio exista en GitHub" -ForegroundColor White
        }
    }
}

Write-Host ""
Read-Host "Presiona Enter para salir"

