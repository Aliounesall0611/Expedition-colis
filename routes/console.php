<?php

use App\Models\coli;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//Tache pour la programmation de retour de colis au bout de 7jours
Schedule::call(function () {
    coli::whereIn('statuCourant', ['ARRIVE_AU_BUREAU_DEST', 'PRET_RETRAIT_BUREAU'])
        ->whereDate('dateArriveDest', '<=', now()->subDays(7)->toDateString())
        ->update([
            'statuCourant' => 'EN_RETOUR_ORIGINE',
            'dateRourInitie' => now()->toDateString(),
        ]);
})->daily();