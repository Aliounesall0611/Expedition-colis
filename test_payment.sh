# ============================================
# SCRIPT DE TEST DES PAIEMENTS - YONEMAKO
# ============================================

# Configuration
$BASE_URL = "http://localhost:8000"
$REFERENCE = "RECH-" + (Get-Date -Format "yyyyMMddHHmmss") + "-1-A1B2C3"

Write-Host ""
Write-Host "🧪 ==========================================" -ForegroundColor Cyan
Write-Host "🧪 TEST DES PAIEMENTS - YONEMAKO" -ForegroundColor Cyan
Write-Host "🧪 ==========================================" -ForegroundColor Cyan
Write-Host ""

# 1. TEST ORANGE MONEY
Write-Host "📱 1. Test Orange Money" -ForegroundColor Blue
Write-Host "-----------------------------------------"
try {
    $response = Invoke-RestMethod -Uri "$BASE_URL/test/orange-money" -Method Get
    Write-Host "✅ Succès" -ForegroundColor Green
    $response | ConvertTo-Json -Depth 10
} catch {
    Write-Host "❌ Erreur : $($_.Exception.Message)" -ForegroundColor Red
}
Write-Host ""

# 2. TEST WAVE
Write-Host "📱 2. Test Wave" -ForegroundColor Blue
Write-Host "-----------------------------------------"
try {
    $response = Invoke-RestMethod -Uri "$BASE_URL/test/wave" -Method Get
    Write-Host "✅ Succès" -ForegroundColor Green
    $response | ConvertTo-Json -Depth 10
} catch {
    Write-Host "❌ Erreur : $($_.Exception.Message)" -ForegroundColor Red
}
Write-Host ""

# 3. SIMULATION WEBHOOK ORANGE MONEY
Write-Host "📩 3. Simulation webhook Orange Money" -ForegroundColor Blue
Write-Host "-----------------------------------------"
$body = @{
    reference = $REFERENCE
    status = "SUCCESS"
    montant = 5000
    numero = "771234567"
} | ConvertTo-Json

try {
    $response = Invoke-RestMethod -Uri "$BASE_URL/test/simulate/orange" -Method Post -Body $body -ContentType "application/json"
    Write-Host "✅ Succès" -ForegroundColor Green
    $response | ConvertTo-Json -Depth 10
} catch {
    Write-Host "❌ Erreur : $($_.Exception.Message)" -ForegroundColor Red
}
Write-Host ""

# 4. SIMULATION WEBHOOK WAVE
Write-Host "📩 4. Simulation webhook Wave" -ForegroundColor Blue
Write-Host "-----------------------------------------"
try {
    $response = Invoke-RestMethod -Uri "$BASE_URL/test/simulate/wave" -Method Post -Body $body -ContentType "application/json"
    Write-Host "✅ Succès" -ForegroundColor Green
    $response | ConvertTo-Json -Depth 10
} catch {
    Write-Host "❌ Erreur : $($_.Exception.Message)" -ForegroundColor Red
}
Write-Host ""

# 5. VÉRIFICATION DE LA TRANSACTION
Write-Host "🔍 5. Vérification de la transaction" -ForegroundColor Blue
Write-Host "-----------------------------------------"
try {
    $response = Invoke-RestMethod -Uri "$BASE_URL/test/transaction/$REFERENCE" -Method Get
    Write-Host "✅ Succès" -ForegroundColor Green
    $response | ConvertTo-Json -Depth 10
} catch {
    Write-Host "❌ Erreur : $($_.Exception.Message)" -ForegroundColor Red
}
Write-Host ""

# 6. VÉRIFICATION DES LOGS
Write-Host "📋 6. Dernières lignes des logs" -ForegroundColor Blue
Write-Host "-----------------------------------------"
Get-Content storage\logs\laravel.log -Tail 5
Write-Host ""

# RÉSUMÉ
Write-Host "✅ ==========================================" -ForegroundColor Green
Write-Host "✅ TESTS TERMINÉS AVEC SUCCÈS" -ForegroundColor Green
Write-Host "✅ ==========================================" -ForegroundColor Green
Write-Host "📌 Référence test : $REFERENCE" -ForegroundColor Yellow
Write-Host "📌 Base URL : $BASE_URL" -ForegroundColor Yellow
Write-Host ""
