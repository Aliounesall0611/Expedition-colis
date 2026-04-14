<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

$colis = App\Models\coli::first();
if($colis) {
    echo 'Premier colis ID: ' . $colis->id . ', Référence: ' . $colis->reference . PHP_EOL;
} else {
    echo 'Aucun colis trouvé' . PHP_EOL;
}
