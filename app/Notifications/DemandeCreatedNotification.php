<?php

namespace App\Notifications;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Messages\DatabaseMessage;

class DemandeCreatedNotification extends Notification
{
    use Queueable;

    public function __construct(public Demande $demande)
    {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        $centre = $this->demande->centre?->name ?? '—';

        return (new MailMessage)
            ->subject("MonActe.cm — Demande reçue ({$this->demande->reference})")
            ->greeting("Bonjour {$notifiable->prenom} {$notifiable->nom},")
            ->line("Nous avons bien reçu votre demande **{$this->demande->type_label}**.")
            ->line("Référence : **{$this->demande->reference}**")
            ->line("Numéro de suivi : **{$this->demande->tracking_number}**")
            ->line("Centre d'état civil : **{$centre}**")
            ->line("Vous recevrez des notifications par email à chaque changement de statut.")
            ->action('Suivre ma demande', route('citoyen.demandes.show', $this->demande))
            ->line("Merci d'utiliser MonActe.cm.");
    }

    public function toDatabase($notifiable): array
    {
        return [
            'demande_id' => $this->demande->id,
            'reference' => $this->demande->reference,
            'type' => $this->demande->type,
            'type_label' => $this->demande->type_label,
            'message' => "Nouvelle demande créée : {$this->demande->reference}",
            'url' => route('citoyen.demandes.show', $this->demande),
        ];
    }
}