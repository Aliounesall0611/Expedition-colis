<?php
// app/Notifications/ColisStatusNotification.php

namespace App\Notifications;

use App\Models\Coli;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ColisStatusNotification extends Notification
{
    use Queueable;

    protected $colis;

    public function __construct(Colis $colis)
    {
        $this->colis = $colis;
    }

    public function via($notifiable)
    {
        return ['database', 'mail'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('📍 Statut de votre colis mis à jour')
            ->greeting('Bonjour ' . $notifiable->prenom . ',')
            ->line('Le statut de votre colis **' . $this->colis->reference . '** a changé.')
            ->line('**Nouveau statut :** ' . $this->colis->statuCourant)
            ->line('**Destinataire :** ' . $this->colis->destinataire_prenom . ' ' . $this->colis->destinataire_nom)
            ->action('Suivre mon colis', route('commercant.colis.tracking', $this->colis->reference))
            ->line('Merci de faire confiance à YONEMAKO.');
    }

    public function toArray($notifiable)
    {
        return [
            'title' => 'Statut colis mis à jour',
            'message' => 'Le colis ' . $this->colis->reference . ' est maintenant : ' . $this->colis->statuCourant,
            'colis_id' => $this->colis->id,
            'reference' => $this->colis->reference,
            'statut' => $this->colis->statuCourant,
            'type' => 'colis_status_update',
            'action_url' => route('commercant.colis.tracking', $this->colis->reference),
        ];
    }
}
