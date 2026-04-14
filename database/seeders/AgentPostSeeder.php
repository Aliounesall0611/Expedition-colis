<?php

namespace Database\Seeders;

use App\Models\agent_post;
use App\Models\Bureau;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AgentPostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Éviter les doublons si relancé
        if (agent_post::count() > 0) {
            return;
        }

        // Récupération des users (créés dans UserSeeder)
        $userDakar  = User::where('email', 'agent1@gmail.com')->first();
        $userBambey = User::where('email', 'agent2@gmail.com')->first();

        // Récupération des bureaux (créés dans BureauSeeder)
        $bureauDakar  = Bureau::where('nom', 'Bureau de Dakar')->first();
        $bureauBambey = Bureau::where('nom', 'Bureau de Bambey')->first();

        // Agent affecté à Dakar
        if ($userDakar && $bureauDakar) {
            agent_post::create([
                'matricule'      => 'AG-DK-001',
                'bureau_affecte' => $bureauDakar->nom,
                'user_id'        => $userDakar->id,
                'bureau_id'      => $bureauDakar->id,
                'directeur_id'   => null, // à remplir si tu as un directeur en base
            ]);
        }

        // Agent affecté à Bambey
        if ($userBambey && $bureauBambey) {
            agent_post::create([
                'matricule'      => 'AG-BBY-001',
                'bureau_affecte' => $bureauBambey->nom,
                'user_id'        => $userBambey->id,
                'bureau_id'      => $bureauBambey->id,
                'directeur_id'   => null,
            ]);
        }
    }
}
