<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST DES COLIS ===\n\n";

// Test 1: Compter les colis
$count = App\Models\coli::count();
echo "Nombre total de colis: $count\n\n";

// Test 2: Lister tous les colis
$colis = App\Models\coli::all();
echo "Liste des colis:\n";
foreach($colis as $c) {
    echo "- ID: {$c->id}, Référence: {$c->reference}, Statut: {$c->statuCourant}\n";
}
echo "\n";

// Test 3: Tester un colis spécifique (ID 4)
$colis4 = App\Models\coli::find(4);
if($colis4) {
    echo "Colis ID 4 trouvé:\n";
    echo "- Référence: {$colis4->reference}\n";
    echo "- Contenu: {$colis4->contenu}\n";
    echo "- Poids: {$colis4->poids}\n";
    echo "- Nature: {$colis4->natureColis}\n";
    echo "- Statut: {$colis4->statuCourant}\n";
    echo "- Destinataire: {$colis4->destinataire_prenom} {$colis4->destinataire_nom}\n";
    echo "- Téléphone: {$colis4->destinataire_telephone}\n";
    echo "- Bureau origine: " . optional($colis4->bureauOrigine)->nom . "\n";
    echo "- Bureau dest: " . optional($colis4->bureauDestinataire)->nom . "\n";
} else {
    echo "Colis ID 4 NON trouvé!\n";
}
