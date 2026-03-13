<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

echo "=== Vérification des demandes avec pièces manquantes ===\n\n";

use App\Models\Demande;
use App\Models\User;

// Vérifier s'il y a des demandes avec le statut pieces_manquantes
$demandesPiecesManquantes = Demande::where('status', Demande::STATUS_PIECES_MANQUANTES)->get();

echo "Nombre de demandes avec pièces manquantes : " . $demandesPiecesManquantes->count() . "\n\n";

if ($demandesPiecesManquantes->count() > 0) {
    echo "Détails des demandes :\n";
    foreach ($demandesPiecesManquantes as $demande) {
        $userName = $demande->user->name ?? 'N/A';
        $userEmail = $demande->user->email ?? 'N/A';
        echo "- Référence: {$demande->reference}\n";
        echo "  Utilisateur: {$userName} ({$userEmail})\n";
        echo "  Statut: {$demande->status_label}\n";
        echo "  Pièces manquantes: " . (empty($demande->missing_documents) ? 'Non spécifiées' : implode(', ', $demande->missing_documents)) . "\n";
        echo "  URL: /citoyen/demandes/{$demande->id}/pieces-manquantes\n\n";
    }
} else {
    echo "Aucune demande avec pièces manquantes trouvée.\n\n";
    echo "Pour tester la fonctionnalité, vous pouvez :\n";
    echo "1. Créer une demande\n";
    echo "2. Changer son statut à 'pieces_manquantes' via phpMyAdmin ou Tinker\n";
    echo "3. Ajouter des pièces manquantes dans le champ missing_documents\n";
}

// Vérifier les utilisateurs citoyens
$citoyens = User::where('role', 'citoyen')->get();
echo "Nombre d'utilisateurs citoyens : " . $citoyens->count() . "\n";

if ($citoyens->count() > 0) {
    echo "Citoyens avec demandes :\n";
    foreach ($citoyens as $citoyen) {
        $demandes = $citoyen->demandes;
        echo "- " . ($citoyen->name ?? 'N/A') . " (" . ($citoyen->email ?? 'N/A') . ") : {$demandes->count()} demandes\n";
    }
}
