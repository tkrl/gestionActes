<?php
$db = new PDO('sqlite:database/database.sqlite');
$result = $db->query('SELECT id, prenom, nom, email, phone, role FROM users WHERE role = "admin"')->fetchAll(PDO::FETCH_ASSOC);

foreach($result as $row) {
    echo json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
}

if (empty($result)) {
    echo "Aucun admin trouvé\n";
}
