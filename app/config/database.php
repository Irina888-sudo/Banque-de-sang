<?php

$dbPath = __DIR__ . '/../database/banque_sang.db';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion SQLite réussie !";

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
