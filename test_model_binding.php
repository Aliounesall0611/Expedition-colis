<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST MODEL BINDING ===\n\n";

// Test 1: Vérifier que le model peut être trouvé par ID
$colisId = 4;
$colis = App\Models\coli::find($colisId);

if ($colis) {
    echo "✅ Colis ID $colisId trouvé\n";
    echo "- Référence: {$colis->reference}\n";
    echo "- ID: {$colis->id}\n";
    echo "- Type de ID: " . gettype($colis->id) . "\n\n";
} else {
    echo "❌ Colis ID $colisId NON trouvé\n\n";
}

// Test 2: Tester le model binding simulé
echo "=== SIMULATION MODEL BINDING ===\n";
$routeParam = '4'; // Simule le paramètre de route
echo "Paramètre de route: '$routeParam'\n";

try {
    // Simuler ce que fait Laravel pour le model binding
    $resolvedModel = App\Models\coli::where('id', $routeParam)->first();

    if ($resolvedModel) {
        echo "✅ Model binding réussi\n";
        echo "- ID résolu: {$resolvedModel->id}\n";
        echo "- Référence: {$resolvedModel->reference}\n";
    } else {
        echo "❌ Model binding échoué - model non trouvé\n";
    }
} catch (Exception $e) {
    echo "❌ Erreur lors du model binding: " . $e->getMessage() . "\n";
}

// Test 3: Vérifier tous les colis disponibles
echo "\n=== TOUS LES COLIS ===\n";
$allColis = App\Models\coli::all();
foreach ($allColis as $c) {
    echo "- ID: {$c->id}, Référence: {$c->reference}\n";
}
