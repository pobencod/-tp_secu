<?php
// login.php — VULNÉRABLE, NE PAS REPRODUIRE
require 'db.php';

$version = 'vulnerable';
$titre = 'Connexion (version vulnérable)';
$message = '';
$succes = false;
$requete = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = $_POST['login'];
    $pass = $_POST['password'];

    // La saisie est collée directement dans la requête
    $sql = "SELECT * FROM users WHERE login = '$login' AND password = '$pass'";
    $requete = $sql;

    try {
        $user = $pdo->query($sql)->fetch();
        if ($user) {
            $succes = true;
            $message = 'Bienvenue ' . $user['login'];
        } else {
            $message = 'Identifiants incorrects';
        }
    } catch (PDOException $ex) {
        // Autre erreur de conception : le message technique est montré à l'utilisateur
        $message = 'Erreur SQL : ' . $ex->getMessage();
    }
}

require 'vue_login.php';