<?php
// login_secure.php — version sécurisée
require 'db.php';

$version = 'securisee';
$titre = 'Connexion (version sécurisée)';
$message = '';
$succes = false;
$requete = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Valider en entrée (côté serveur, même si app.js le fait déjà)
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($login === '' || $pass === '' || mb_strlen($login) > 50) {
        $message = 'Identifiants incorrects';
    } else {
        // 2. Requête préparée : la structure part seule...
        $sql = 'SELECT id, login, password FROM users WHERE login = :login';
        $requete = $sql . "\n-- donnée envoyée à part : login = " . $login;

        $stmt = $pdo->prepare($sql);
        // ... et la donnée voyage séparément
        $stmt->execute(['login' => $login]);
        $user = $stmt->fetch();

        // 3. Le mot de passe est vérifié par PHP, pas par SQL
        if ($user && password_verify($pass, $user['password'])) {
            $succes = true;
            $message = 'Bienvenue ' . $user['login'];
        } else {
            $message = 'Identifiants incorrects'; // même message dans tous les cas
        }
    }
}

require 'vue_login.php';