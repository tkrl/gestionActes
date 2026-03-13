<?php
require 'vendor/autoload.php';

$pdo = new PDO('sqlite:database/database.sqlite');

// Les utilisateurs sans centres
$missing_users = [
    1 => [
        'nom' => 'Test Centre Santé',
        'email' => 'test-1768913927@centre.cm',
        'telephone' => '+237XXXXXXXXXX',
    ],
    3 => [
        'nom' => 'centre de sante la grace',
        'email' => 'lagracesenter@gmail.com',
        'telephone' => '+237678568920',
    ]
];

echo "Création des centres manquants...\n\n";

foreach ($missing_users as $user_id => $data) {
    $code = 'AGR-' . strtoupper(substr(md5($data['email']), 0, 8));
    
    $stmt = $pdo->prepare("INSERT INTO centre_santes 
        (nom, type, code_agrement, directeur, region, departement, ville, commune, quartier, email, telephone, status, user_id, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'), datetime('now'))");
    
    $result = $stmt->execute([
        $data['nom'],
        'clinique',
        $code,
        'Directeur',
        'Centre',
        'Yaoundé',
        'Yaoundé',
        'Yaoundé',
        'Centre',
        $data['email'],
        $data['telephone'],
        'actif',
        $user_id,
    ]);
    
    if ($result) {
        $centre_id = $pdo->lastInsertId();
        echo "✓ Centre créé (ID: $centre_id) pour utilisateur $user_id\n";
    } else {
        echo "❌ Erreur pour utilisateur $user_id\n";
    }
}

echo "\nVérification:\n";
$stmt = $pdo->query('SELECT id, nom, user_id FROM centre_santes ORDER BY id');
foreach ($stmt->fetchAll() as $centre) {
    echo "- Centre {$centre['id']}: {$centre['nom']} (user: {$centre['user_id']})\n";
}
?>
