#!/bin/bash

# ============================================
# SCRIPT DE TEST DES PAIEMENTS - YONEMAKO
# Version Windows (sans jq)
# ============================================

# Configuration
BASE_URL="http://localhost:8000"
REFERENCE="RECH-$(date +%Y%m%d%H%M%S)-1-A1B2C3"

echo ""
echo "🧪 TEST DES PAIEMENTS - YONEMAKO"
echo "=================================="
echo ""

# 1. Test Orange Money
echo "📱 1. Test Orange Money"
echo "-----------------------------------------"
curl -s "${BASE_URL}/test/orange-money"
echo ""
echo ""

# 2. Test Wave
echo "📱 2. Test Wave"
echo "-----------------------------------------"
curl -s "${BASE_URL}/test/wave"
echo ""
echo ""

# 3. Simulation webhook Orange Money
echo "📩 3. Simulation webhook Orange Money"
echo "-----------------------------------------"
curl -s -X POST "${BASE_URL}/test/simulate/orange" \
    -H "Content-Type: application/json" \
    -d "{
        \"reference\": \"${REFERENCE}\",
        \"status\": \"SUCCESS\",
        \"montant\": 5000,
        \"numero\": \"771234567\"
    }"
echo ""
echo ""

# 4. Simulation webhook Wave
echo "📩 4. Simulation webhook Wave"
echo "-----------------------------------------"
curl -s -X POST "${BASE_URL}/test/simulate/wave" \
    -H "Content-Type: application/json" \
    -d "{
        \"reference\": \"${REFERENCE}\",
        \"status\": \"SUCCESS\",
        \"montant\": 5000,
        \"numero\": \"771234567\"
    }"
echo ""
echo ""

# 5. Vérification de la transaction
echo "🔍 5. Vérification de la transaction"
echo "-----------------------------------------"
curl -s "${BASE_URL}/test/transaction/${REFERENCE}"
echo ""
echo ""

# 6. Vérification des logs
echo "📋 6. Dernières lignes des logs"
echo "-----------------------------------------"
tail -5 storage/logs/laravel.log 2>/dev/null || echo "Logs non disponibles"
echo ""

# RÉSUMÉ
echo "✅ TESTS TERMINÉS"
echo "📌 Référence test : ${REFERENCE}"
echo ""
