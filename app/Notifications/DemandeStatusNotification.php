<?php

namespace App\Notifications;

use App\Models\Demande;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class DemandeStatusNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Demande $demande,
        public ?string $previousStatus = null
    ) {}

    public function via($notifiable): array
    {
        return ['mail'];
    }

    public function toMail($notifiable): MailMessage
    {
        $centre = $this->demande->centre?->name ?? '—';
        $statusLabel = $this->getStatusLabel($this->demande->status);

        $mail = (new MailMessage)
            ->subject("MonActe.cm — Mise à jour ({$this->demande->reference})")
            ->greeting("Bonjour {$notifiable->prenom} {$notifiable->nom},")
            ->line("Votre demande **{$this->demande->reference}** a changé de statut.")
            ->line("Nouveau statut : **{$statusLabel}**")
            ->line("Centre d'état civil : **{$centre}**");

        if ($this->demande->status === Demande::STATUS_PIECES_MANQUANTES) {
            $missing = $this->demande->missing_documents ?? [];
            if (!empty($missing)) {
                $mail->line("Pièces manquantes demandées :");
                foreach ($missing as $doc) {
                    $mail->line("• {$doc}");
                }
            } else {
                $mail->line("Des pièces sont manquantes. Connectez-vous pour voir la liste demandée par le centre.");
            }
        }

        if (in_array($this->demande->status, [Demande::STATUS_VALIDEE, Demande::STATUS_DISPONIBLE], true)) {
            $mail->line("Votre demande est validée.")
                 ->line("Votre document est disponible au centre d'état civil indiqué ci-dessus.");
        }

        if ($this->demande->status === Demande::STATUS_REJETEE && $this->demande->rejection_reason) {
            $mail->line("Motif : {$this->demande->rejection_reason}");
        }

        return $mail
            ->action('Voir les détails', route('citoyen.demandes.show', $this->demande))
            ->line("Merci d'utiliser MonActe.cm.");
    }

    /**
     * Get human-readable status label
     */
    private function getStatusLabel(string $status): string
    {
        return match($status) {
            Demande::STATUS_EN_ATTENTE => 'En attente',
            Demande::STATUS_EN_COURS => 'En cours',
            Demande::STATUS_PIECES_MANQUANTES => 'Pièces manquantes',
            Demande::STATUS_VALIDEE => 'Validée',
            Demande::STATUS_REJETEE => 'Rejetée',
            Demande::STATUS_DISPONIBLE => 'Disponible',
            default => ucfirst($status),
        };
    }
}
