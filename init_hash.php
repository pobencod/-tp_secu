<?php
// init_hash.php — à exécuter une seule fois
require 'db.php';

$users = $pdo->query('SELECT id, password FROM users')->fetchAll();
$stmt = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');

foreach ($users as $u) {
    // On ne hache que les mots de passe encore en clair
    if (password_get_info($u['password'])['algo'] === null) {
        $hash = password_hash($u['password'], PASSWORD_DEFAULT);
        $stmt->execute([$hash, $u['id']]);
    }
}
echo 'Mots de passe hachés.';