# Solución para el problema de SSL con Composer
Write-Host "Configurando Composer para resolver problema SSL..." -ForegroundColor Yellow

# Opción 1: Deshabilitar verificación SSL (temporal, solo para desarrollo)
composer config -g secure-http false
Write-Host "✓ Configurado para usar HTTP" -ForegroundColor Green

# Opción 2: Intentar descargar certificado actualizado
Write-Host "Intentando descargar certificado SSL actualizado..." -ForegroundColor Yellow
$certPath = "$env:TEMP\cacert.pem"
try {
  Invoke-WebRequest -Uri "https://curl.se/ca/cacert.pem" -OutFile $certPath -UseBasicParsing -ErrorAction Stop
  composer config -g cafile $certPath
  Write-Host "✓ Certificado descargado y configurado" -ForegroundColor Green
}
catch {
  Write-Host "⚠ No se pudo descargar certificado, usando HTTP" -ForegroundColor Yellow
}

Write-Host ""
Write-Host "Ahora ejecuta: .\INICIAR_AQUI.ps1" -ForegroundColor Cyan

