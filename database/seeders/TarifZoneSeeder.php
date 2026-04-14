<?php

namespace Database\Seeders;

use App\Models\tarif_zone;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TarifZoneSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (tarif_zone::count() > 0) {
            return;
        }

        tarif_zone::create([
            'nomZone'     => 'Dakar',
            'description' => 'Ville de Dakar et proche banlieue',
        ]);

        tarif_zone::create([
            'nomZone'     => 'Thies-Mbour',
            'description' => 'Région de Thiès et ville de Mbour',
        ]);

        tarif_zone::create([
            'nomZone'     => 'Autres grandes villes',
            'description' => 'Villes régionales importantes hors Dakar et Thies-Mbour',
        ]);

        tarif_zone::create([
            'nomZone'     => 'Reste du territoire',
            'description' => 'Zones rurales et localités éloignées',
        ]);
    }
}
