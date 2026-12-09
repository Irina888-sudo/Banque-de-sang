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

   
public function getAll(int $limit, int $offset): array
{
    $stmt = $this->db->prepare(
        "SELECT d.id, d.nom, d.prenom, g.libelle
         FROM donneurs d
         JOIN groupes_sanguins g
         ON d.groupe_sanguin_id = g.id
         ORDER BY d.id DESC
         LIMIT :limit OFFSET :offset"
    );

    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);

    $stmt->execute();

    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}

public function countAll(): int
{
    $stmt = $this->db->query(
        "SELECT COUNT(*) FROM donneurs"
    );

    return (int) $stmt->fetchColumn();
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


// les groupes pour le <select> du formulaire
public function getGroupes(): array
{
    $stmt = $this->db->query("SELECT id, libelle FROM groupes_sanguins");
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}


public function creer(array $donneur, ?array $don = null): int
{
    $this->db->beginTransaction();
    try {
        $stmt = $this->db->prepare(
            "INSERT INTO donneurs (nom, prenom, date_naissance, groupe_sanguin_id)
             VALUES (:nom, :prenom, :date_naissance, :groupe_sanguin_id)"
        );
        $stmt->execute($donneur);

        $donneurId = (int) $this->db->lastInsertId();

        if ($don !== null) {
            $stmtDon = $this->db->prepare(
                "INSERT INTO dons (donneur_id, date_don, quantite_ml, statut)
                 VALUES (:donneur_id, :date_don, :quantite_ml, :statut)"
            );
            $don['donneur_id'] = $donneurId;   // on lie le don au donneur
            $stmtDon->execute($don);
        }

        $this->db->commit();
        return $donneurId;
    } catch (\Throwable $e) {
        $this->db->rollBack();
        throw $e;   // le controller décidera quoi répondre
    }
}

public function update(int $id, array $donneur): bool
{
    $stmt = $this->db->prepare(
        "UPDATE donneurs
         SET nom = :nom, prenom = :prenom,
             date_naissance = :date_naissance,
             groupe_sanguin_id = :groupe_sanguin_id
         WHERE id = :id"                      
    );
    $donneur['id'] = $id;                      
    return $stmt->execute($donneur);
}

public function supprimer(int $id): bool
{
    $stmt = $this->db->prepare("DELETE FROM donneurs WHERE id = :id");
    return $stmt->execute(['id' => $id]);
}


}