<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email'=>'directeur@gmail.com'],
            ['nom'=>'Directeur',
            'prenom'=>'test',
            'password'=>Hash::make('directeur123'),
            'role'=>User::ROLE_DIRECTEUR,
        ]);
        User::updateOrCreate(
            ['email'=>'agent@gmail.com',],
            ['nom'=>'Agent Poste',
            'prenom'=>'test',
            'password'=>Hash::make('agent123'),
            'role'=>User::ROLE_AGENT_POSTE,
        ]);
        User::updateOrCreate(
            ['email'=>'convoyeur@gmail.com',],
            ['nom'=>'Convoyeur',
            'prenom'=>'test',
            'password'=>Hash::make('convoyeur123'),
            'role'=>User::ROLE_CONVOYEUR,
        ]);
        User::updateOrCreate(
            ['email'=>'livreur@gmail.com',],
            ['nom'=>'Livreur',
            'prenom'=>'test',
            'password'=>Hash::make('livreur123'),
            'role'=>User::ROLE_LIVREUR,
        ]);

        if (User::count() > 0) {
            return;
        }

        // Agent Dakar
        $agentDakar = User::create([
            'nom'              => 'Agent1',
            'prenom'           => 'Agent1',
            'telephone'        => '770000001',
            'email'            => 'agent1@gmail.com',
            'email_verified_at'=> now(),
            'password'         => Hash::make('agent123'), // mot de passe de connexion
            'role'             => 'AGENT_POSTE',
        ]);

        // Agent Bambey
        $agentBambey = User::create([
            'nom'              => 'Agent2',
            'prenom'           => 'Agent2',
            'telephone'        => '770000002',
            'email'            => 'agent2@gmail.com',
            'email_verified_at'=> now(),
            'password'         => Hash::make('agent223'),
            'role'             => 'AGENT_POSTE',
        ]);
    }
}