<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\Departement;

class DepartementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Dakar' => ['Dakar', 'Pikine', 'Rufisque', 'Guédiawaye', 'Keur Massar'],
            'Ziguinchor' => ['Ziguinchor', 'Bignona', 'Oussouye'],
            'Diourbel' => ['Diourbel', 'Bambey', 'Mbacké'],
            'Saint-Louis' => ['Saint-Louis', 'Dagana', 'Podor'],
            'Tambacounda' => ['Tambacounda', 'Bakel', 'Goudiry', 'Koumpentoum'],
            'Kaolack' => ['Kaolack', 'Nioro du Rip', 'Guinguinéo'],
            'Thiès' => ['Thiès', 'Mbour', 'Tivaouane'],
            'Louga' => ['Louga', 'Kébémer', 'Linguère'],
            'Fatick' => ['Fatick', 'Foundiougne', 'Gossas'],
            'Kolda' => ['Kolda', 'Vélingara', 'Médina Yoro Foulah'],
            'Matam' => ['Matam', 'Kanel', 'Ranérou'],
            'Kaffrine' => ['Kaffrine', 'Birkelane', 'Koungheul', 'Malem-Hodar'],
            'Kédougou' => ['Kédougou', 'Salemata', 'Saraya'],
            'Sédhiou' => ['Sédhiou', 'Bounkiling', 'Goudomp'],
        ];

        foreach ($data as $regionNom => $departements) {
            $region = Region::where('nom', $regionNom)->firstOrFail();

            foreach ($departements as $depNom) {
                Departement::firstOrCreate([
                    'region_id' => $region->id,
                    'nom'       => $depNom,
                ]);
            }
        }
    }
}
