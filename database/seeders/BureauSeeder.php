<?php

namespace Database\Seeders;

use App\Models\Bureau;
use App\Models\Departement;
use App\Models\tarif_zone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BureauSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Éviter les doublons si le seeder est relancé
        if (Bureau::count() > 0) {
            return;
        }

        // Récupération des zones
        $zoneDakar      = tarif_zone::where('nomZone', 'Dakar')->first();
        $zoneThiesMbour = tarif_zone::where('nomZone', 'Thies-Mbour')->first();
        $zoneAutresGV   = tarif_zone::where('nomZone', 'Autres grandes villes')->first();
        $zoneReste      = tarif_zone::where('nomZone', 'Reste du territoire')->first();

        // Récupération des départements (créés dans DepartementSeeder)
        $depDakar  = Departement::where('nom', 'Dakar')->first();
        $depBambey = Departement::where('nom', 'Bambey')->first();
        $depThies  = Departement::where('nom', 'Thiès')->first();

        // 1) Bureau de Dakar (zone Dakar)
        Bureau::create([
            'nom'          => 'Bureau de Dakar',
            'adresse'      => 'Centre-ville, Dakar',
            'departement_id'  => $depDakar?->id,
            'codeInterne'  => 'DK-001',
            'actif'        => true,
            'tarif_zone_id'=> $zoneDakar?->id,
        ]);

        // 2) Bureau de Bambey (par ex. autres grandes villes)
        Bureau::create([
            'nom'          => 'Bureau de Bambey',
            'adresse'      => 'Centre-ville, Bambey',
            'departement_id'  => $depBambey?->id,
            'codeInterne'  => 'BBY-001',
            'actif'        => true,
            'tarif_zone_id'=> $zoneAutresGV?->id ?? $zoneReste?->id,
        ]);

        // 3) Bureau de Thiès (zone Thies-Mbour)
        Bureau::create([
            'nom'          => 'Bureau de Thiès',
            'adresse'      => 'Centre-ville, Thiès',
            'departement_id'  => $depThies?->id,
            'codeInterne'  => 'TH-001',
            'actif'        => true,
            'tarif_zone_id'=> $zoneThiesMbour?->id,
        ]);


    }
}