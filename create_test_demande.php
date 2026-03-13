<?php
require_once 'vendor/autoload.php';

$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\User;
use App\Models\Demande;

echo "=== Création d'une demande de test avec pièces manquantes ===\n\n";

// Trouver un utilisateur citoyen
$user = User::where('role', 'citoyen')->first();

if (!$user) {
    echo "❌ Aucun utilisateur citoyen trouvé. Veuillez créer un compte citoyen d'abord.\n";
    exit(1);
}

echo "Utilisateur trouvé : {$user->name} ({$user->email})\n";

// Créer une demande avec pièces manquantes
$demande = Demande::create([
    'user_id' => $user->id,
    'type' => Demande::TYPE_ACTE,
    'status' => Demande::STATUS_PIECES_MANQUANTES,
    'reference' => Demande::generateReference(),
    'tracking_number' => Demande::generateTrackingNumber(),
    'missing_documents' => [
        'Carte d\'identité du demandeur',
        'Certificat médical de naissance',
        'Justificatif de domicile'
    ],
    'payload' => [
        'child_last_name' => 'TEST',
        'child_first_name' => 'Enfant',
        'birth_date' => '2020-01-01',
    ]
]);

echo "✅ Demande créée avec succès !\n";
echo "📋 Référence : {$demande->reference}\n";
echo "🔢 Numéro de suivi : {$demande->tracking_number}\n";
echo "📄 Statut : {$demande->status_label}\n";
echo "📎 Pièces manquantes : " . implode(', ', $demande->missing_documents) . "\n\n";

echo "🔗 URL pour accéder à la page pièces manquantes :\n";
echo "http://127.0.0.1:8000/citoyen/demandes/{$demande->id}/pieces-manquantes\n\n";

echo "📋 Instructions :\n";
echo "1. Connectez-vous avec le compte citoyen : {$user->email}\n";
echo "2. Allez dans 'Mes demandes'\n";
echo "3. Cliquez sur 'Détails' de la demande {$demande->reference}\n";
echo "4. Vous devriez voir l'alerte jaune avec le bouton 'Ajouter des pièces complémentaires'\n";
echo "5. Cliquez sur ce bouton pour accéder à la vue pieces-manquantes\n";
