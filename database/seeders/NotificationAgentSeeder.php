<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Notification;
use App\Models\agent_post;
use App\Models\User;
use Carbon\Carbon;

class NotificationAgentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Récupérer un agent post existant
        $agentPost = agent_post::first();

        // 2. Si aucun agent post n'existe, en créer un avec un utilisateur
        if (!$agentPost) {
            $this->command->warn('Aucun agent post trouvé. Création d\'un agent post de test...');

            // Créer un utilisateur agent
            $user = User::create([
                'nom' => 'Dupont',
                'prenom' => 'Jean',
                'email' => 'agent@test.com',
                'password' => bcrypt('password'),
                'role' => 'AGENT_POSTE',
                'telephone' => '771234567',
                'adresse' => 'Dakar, Sénégal',
            ]);

            // Créer un agent post lié à l'utilisateur
            $agentPost = agent_post::create([
                'user_id' => $user->id,
                'bureau_id' => 1, // Assurez-vous d'avoir un bureau avec l'ID 1
                'matricule' => 'AG' . rand(1000, 9999),
                'fonction' => 'Agent de saisie',
                'date_embauche' => now(),
            ]);

            $this->command->info('Agent post créé avec succès ! ID: ' . $agentPost->id);
        }

        // 3. Supprimer les anciennes notifications (optionnel)
        Notification::where('agent_post_id', $agentPost->id)->delete();
        $this->command->info('Anciennes notifications supprimées.');

        // 4. Créer des notifications de test
        $notifications = [
            [
                'type' => 'DELAI_PROCHES',
                'title' => '📦 Colis en attente de retrait',
                'message' => 'Vous avez 3 colis en attente de retrait au guichet. Veuillez les traiter rapidement.',
                'lien' => route('agent.colis.retrait.form', [], false),
                'is_read' => false,
            ],
            [
                'type' => 'RETOUR_INITIE',
                'title' => '🔄 Retour de colis initié',
                'message' => 'Le colis #COL-2024-001 a été initié pour retour vers le bureau d\'origine.',
                'lien' => route('agent.retours.liste', [], false),
                'is_read' => false,
            ],
            [
                'type' => 'RETOUR_URGENT',
                'title' => '⚠️ Retour urgent',
                'message' => 'Le colis #COL-2024-045 doit être retourné en urgence avant le 25/12/2024.',
                'lien' => route('agent.retours.liste', [], false),
                'is_read' => false,
            ],
            [
                'type' => 'DELAI_DEMAIN',
                'title' => '⏰ Délai de retrait expirant demain',
                'message' => 'Le colis #COL-2024-078 expire demain. Veuillez contacter le destinataire.',
                'lien' => '#',
                'is_read' => false,
            ],
            [
                'type' => 'RETOUR_RECU',
                'title' => '✅ Retour réceptionné',
                'message' => 'Le colis #COL-2024-012 a été réceptionné au bureau d\'origine.',
                'lien' => '#',
                'is_read' => false,
            ],
            [
                'type' => 'DELAI_PROCHES',
                'title' => '📦 Nouveau colis arrivé',
                'message' => 'Un nouveau colis #COL-2024-099 est arrivé au bureau pour retrait.',
                'lien' => '#',
                'is_read' => true, // déjà lu
            ],
        ];

        // 5. Insérer les notifications dans la base de données
        foreach ($notifications as $notif) {
            Notification::create([
                'agent_post_id' => $agentPost->id,
                'type' => $notif['type'],
                'title' => $notif['title'],
                'message' => $notif['message'],
                'lien' => $notif['lien'] ?? '#',
                'coli_id' => null, // Optionnel : lier à un colis spécifique
                'is_read' => $notif['is_read'] ?? false,
                'read_at' => $notif['is_read'] ?? false ? now() : null,
                'created_at' => now()->subMinutes(rand(1, 120)), // Dates aléatoires
                'updated_at' => now(),
            ]);
        }

        // 6. Afficher un message de succès
        $this->command->info('✅ ' . count($notifications) . ' notifications créées avec succès !');
        $this->command->info('📌 Agent post ID: ' . $agentPost->id);
        $this->command->info('👤 Utilisateur: ' . ($agentPost->user->prenom ?? '') . ' ' . ($agentPost->user->nom ?? ''));
    }
}