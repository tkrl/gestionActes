<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

echo "=== TEST CONNEXION CENTRES SECONDAIRES APRÈS CORRECTION ===\n\n";

$normalize = function ($s) {
    if ($s === null) return '';
    $s = trim((string)$s);
    $s = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s) ?: $s;
    $s = mb_strtolower($s);
    $s = preg_replace('/[^a-z0-9]+/u', '', $s);
    return $s;
};

// Test pour SEC2001
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "Test: SEC2001 (Centre Secondaire)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$centre = \App\Models\Centre::where('center_code', 'SEC2001')->first();
if ($centre) {
    $primary = \App\Models\Centre::find($centre->primary_center_id);

    echo "Centre secondaire: SEC2001\n";
    echo "Lié au centre primaire: " . ($primary ? $primary->center_code : 'N/A') . "\n";

    if ($primary) {
        echo "Municipality du centre primaire: {$primary->municipality}\n\n";

        // Simuler la tentative avec la commune du centre primaire
        $inputCode = "SEC2001";
        $inputNom = "Antenne Test"; // Le nom du centre secondaire
        $inputCommune = $primary->municipality; // "Yaoundé 3" du centre primaire

        echo "Données de connexion suggérées:\n";
        echo "  Code: $inputCode\n";
        echo "  Nom: $inputNom\n";
        echo "  Commune: $inputCommune (hérité du centre primaire)\n\n";

        $inputName = $normalize($inputNom);
        $inputComm = $normalize($inputCommune);

        // Vérifier le matching du nom
        $candidates = [$centre->center_name, $centre->townhall_name, $centre->nom, $centre->office_name];
        $matchNom = false;
        foreach ($candidates as $cand) {
            if ($inputName !== '' && $normalize($cand) === $inputName) {
                $matchNom = true;
                break;
            }
        }

        // Vérifier le matching de la commune (INCLUANT le centre primaire)
        $commCandidates = [];
        $commCandidates[] = $centre->commune;
        $commCandidates[] = $centre->municipality;
        if ($primary) {
            $commCandidates[] = $primary->commune;
            $commCandidates[] = $primary->municipality;
        }

        $matchComm = false;
        foreach ($commCandidates as $cc) {
            if ($inputComm !== '' && $normalize($cc) === $inputComm) {
                $matchComm = true;
                break;
            }
        }

        echo "Résultat du matching:\n";
        echo "  Nom: " . ($matchNom ? "✓ MATCH" : "✗ NON MATCH") . "\n";
        echo "  Commune: " . ($matchComm ? "✓ MATCH" : "✗ NON MATCH") . "\n";

        if ($matchNom && $matchComm && $centre->status === 'actif' && $centre->user_id) {
            echo "\n✓ LA CONNEXION FONCTIONNE !\n";
        } else {
            echo "\n❌ LA CONNEXION ÉCHOUERAIT\n";
        }
    }
}

echo "\n";

// Test pour YD3004
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "Test: YD3004 (Centre Secondaire)\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";

$centre = \App\Models\Centre::where('center_code', 'YD3004')->first();
if ($centre) {
    $primary = \App\Models\Centre::find($centre->primary_center_id);

    echo "Centre secondaire: YD3004\n";
    echo "Lié au centre primaire: " . ($primary ? $primary->center_code : 'N/A') . "\n";

    if ($primary) {
        echo "Municipality du centre primaire: {$primary->municipality}\n\n";

        // Simuler la tentative
        $inputCode = "YD3004";
        $inputNom = "centre t'Etat civil de Nsam";
        $inputCommune = $primary->municipality; // "Yaoundé 3" du centre primaire

        echo "Données de connexion suggérées:\n";
        echo "  Code: $inputCode\n";
        echo "  Nom: $inputNom\n";
        echo "  Commune: $inputCommune (hérité du centre primaire)\n\n";

        $inputName = $normalize($inputNom);
        $inputComm = $normalize($inputCommune);

        // Vérifier le matching
        $candidates = [$centre->center_name, $centre->townhall_name, $centre->nom, $centre->office_name];
        $matchNom = false;
        foreach ($candidates as $cand) {
            if ($inputName !== '' && $normalize($cand) === $inputName) {
                $matchNom = true;
                break;
            }
        }

        $commCandidates = [];
        $commCandidates[] = $centre->commune;
        $commCandidates[] = $centre->municipality;
        if ($primary) {
            $commCandidates[] = $primary->commune;
            $commCandidates[] = $primary->municipality;
        }

        $matchComm = false;
        foreach ($commCandidates as $cc) {
            if ($inputComm !== '' && $normalize($cc) === $inputComm) {
                $matchComm = true;
                break;
            }
        }

        echo "Résultat du matching:\n";
        echo "  Nom: " . ($matchNom ? "✓ MATCH" : "✗ NON MATCH") . "\n";
        echo "  Commune: " . ($matchComm ? "✓ MATCH" : "✗ NON MATCH") . "\n";

        if ($matchNom && $matchComm && $centre->status === 'actif' && $centre->user_id) {
            echo "\n✓ LA CONNEXION FONCTIONNE !\n";
        } else {
            echo "\n❌ LA CONNEXION ÉCHOUERAIT\n";
        }
    }
}

echo "\n=== FIN TEST ===\n";
