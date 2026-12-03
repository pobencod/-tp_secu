<?php
// db.php — connexion unique à la base
$pdo = new PDO(
    'mysql:host=localhost;dbname=tp_secu;charset=utf8mb4',
    'root', // compte de TP local uniquement
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // les erreurs SQL lèvent une exception
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // résultats en tableaux associatifs
        PDO::ATTR_EMULATE_PREPARES => false, // vraies requêtes préparées côté MySQL
    ]
);
