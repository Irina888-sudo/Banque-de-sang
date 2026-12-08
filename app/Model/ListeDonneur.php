<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class ListeDonneur
{
    private $db;

    // on demande la connexion, on la range
    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    public function getAll(): array
{
    // colonnes NOMMÉES : d.id ne s'écrase plus
    $stmt = $this->db->query(
        "SELECT d.id, d.nom, d.prenom, g.libelle
         FROM donneurs d
         JOIN groupes_sanguins g ON d.groupe_sanguin_id = g.id"
    );
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

public function getById(int $id): ?array
{
    // on part de donneurs : un donneur sans don existe quand même
    $stmt = $this->db->prepare(
        "SELECT d.id, d.nom, d.prenom, d.date_naissance, g.libelle
         FROM donneurs d
         JOIN groupes_sanguins g ON d.groupe_sanguin_id = g.id
         WHERE d.id = :id"
    );
    $stmt->execute(['id' => $id]);
    $donneur = $stmt->fetch(\PDO::FETCH_ASSOC);

    return $donneur ?: null;
}

public function getDons(int $donneurId): array
{
    $stmt = $this->db->prepare(
        "SELECT date_don, quantite_ml, statut
         FROM dons
         WHERE donneur_id = :id
         ORDER BY date_don DESC"
    );
    $stmt->execute(['id' => $donneurId]);
    return $stmt->fetchAll(\PDO::FETCH_ASSOC); // toutes les lignes
}
}