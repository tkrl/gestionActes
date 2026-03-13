<?php

namespace App\Observers;

use App\Models\Demande;
use App\Models\DemandeStatusHistory;
use App\Notifications\DemandeCreatedNotification;
use App\Notifications\DemandeStatusNotification;

class DemandeObserver
{
    public function created(Demande $demande): void
    {
        // Historique initial
        $demande->statusHistories()->create([
            'status' => $demande->status,
            'comment' => 'Demande soumise par le citoyen.',
            'changed_by_user_id' => $demande->user_id,
        ]);

        // Email: demande reçue
        if ($demande->user) {
            $demande->user->notify(new DemandeCreatedNotification($demande));
        }
    }

    public function updated(Demande $demande): void
    {
        if ($demande->wasChanged('status')) {
            $previous = $demande->getOriginal('status');

            // Historique
            $demande->statusHistories()->create([
                'status' => $demande->status,
                'comment' => 'Changement de statut.',
                'changed_by_user_id' => auth()->id(), // si le changement vient d'une requête authentifiée
            ]);

            // Email: mise à jour statut
            if ($demande->user) {
                $demande->user->notify(new DemandeStatusNotification($demande, $previous));
            }
        }
    }
}
