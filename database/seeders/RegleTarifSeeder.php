<?php

namespace Database\Seeders;

use App\Models\regle_tarif;
use App\Models\tarif_zone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RegleTarifSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (regle_tarif::count() > 0) {
            return;
        }

        $zoneDakar      = tarif_zone::where('nomZone', 'Dakar')->first();
        $zoneThiesMbour = tarif_zone::where('nomZone', 'Thies-Mbour')->first();
        $zoneAutresGV   = tarif_zone::where('nomZone', 'Autres grandes villes')->first();
        $zoneReste      = tarif_zone::where('nomZone', 'Reste du territoire')->first();

        // Dakar
        regle_tarif::create([
            'poidsMin'      => 0,
            'poidsMax'      => 1,
            'prix'          => 1000,
            'tarif_zone_id' => $zoneDakar->id,
        ]);

        regle_tarif::create([
            'poidsMin'      => 1,
            'poidsMax'      => 5,
            'prix'          => 2000,
            'tarif_zone_id' => $zoneDakar->id,
        ]);

        // Thies-Mbour
        regle_tarif::create([
            'poidsMin'      => 0,
            'poidsMax'      => 1,
            'prix'          => 1200,
            'tarif_zone_id' => $zoneThiesMbour->id,
        ]);

        regle_tarif::create([
            'poidsMin'      => 1,
            'poidsMax'      => 5,
            'prix'          => 2200,
            'tarif_zone_id' => $zoneThiesMbour->id,
        ]);

        // Autres grandes villes
        regle_tarif::create([
            'poidsMin'      => 0,
            'poidsMax'      => 1,
            'prix'          => 1500,
            'tarif_zone_id' => $zoneAutresGV->id,
        ]);

        regle_tarif::create([
            'poidsMin'      => 1,
            'poidsMax'      => 5,
            'prix'          => 2500,
            'tarif_zone_id' => $zoneAutresGV->id,
        ]);

        // Reste du territoire
        regle_tarif::create([
            'poidsMin'      => 0,
            'poidsMax'      => 1,
            'prix'          => 1800,
            'tarif_zone_id' => $zoneReste->id,
        ]);

        regle_tarif::create([
            'poidsMin'      => 1,
            'poidsMax'      => 5,
            'prix'          => 2800,
            'tarif_zone_id' => $zoneReste->id,
        ]);
    }
}