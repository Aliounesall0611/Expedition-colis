<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $regions = [
            'Dakar',
            'Ziguinchor',
            'Diourbel',
            'Saint-Louis',
            'Tambacounda',
            'Kaolack',
            'Thiès',
            'Louga',
            'Fatick',
            'Kolda',
            'Matam',
            'Kaffrine',
            'Kédougou',
            'Sédhiou',
        ];

        foreach ($regions as $nom) {
            Region::firstOrCreate(['nom' => $nom]);
        }
    }
}