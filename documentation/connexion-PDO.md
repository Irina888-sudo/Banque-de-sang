Dans Flight PHP, il suffit de créer une connexion PDO vers ton fichier SQLite.
1. Crée config/database.php
<?php

$dbPath = __DIR__ . '/../database/banque_sang.db';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion SQLite réussie !";

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}


2. Vérifie
Lance ton application Flight PHP et ouvre la page qui charge ce fichier.

Si tu vois :

Connexion SQLite réussie !
PDO fonctionnel
À retenir : PDO est l'intermédiaire entre ton code PHP et ta base SQLite.