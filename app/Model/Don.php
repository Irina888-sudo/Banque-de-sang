<?php

namespace App\Model;

use flight\database\SimplePdo;

class Don
{
    public function __construct(private SimplePdo $db)
    {
    }

    public function getAll(): array
    {
        $sql = "
            SELECT dons.*, donneurs.nom, donneurs.prenom,
                   groupes_sanguins.libelle AS groupe_sanguin
            FROM dons
            JOIN donneurs ON dons.donneur_id = donneurs.id
            JOIN groupes_sanguins
                ON donneurs.groupe_sanguin_id = groupes_sanguins.id
            WHERE dons.deleted_at IS NULL
            ORDER BY dons.date_don DESC
        ";

        return $this->db->query($sql)->fetchAll();
    }

    public function getById(int $id): array|false
    {
        $sql = "
            SELECT dons.*, donneurs.nom, donneurs.prenom,
                groupes_sanguins.libelle AS groupe_sanguin
            FROM dons
            JOIN donneurs ON dons.donneur_id = donneurs.id
            JOIN groupes_sanguins
                ON donneurs.groupe_sanguin_id = groupes_sanguins.id
            WHERE dons.id = ? AND dons.deleted_at IS NULL
        ";

        return $this->db->runQuery($sql, [$id])->fetch();
    }

    public function getDonneurs(): array
    {
        $sql = "
            SELECT id, nom, prenom
            FROM donneurs
            WHERE deleted_at IS NULL
            ORDER BY nom ASC
        ";

        return $this->db->query($sql)->fetchAll();
    }

    public function create(array $data): void
    {
        $sql = "
            INSERT INTO dons (donneur_id, date_don, quantite_ml, statut)
            VALUES (?, ?, ?, ?)
        ";

        $this->db->runQuery($sql, [
            $data['donneur_id'],
            $data['date_don'],
            $data['quantite_ml'],
            $data['statut']
        ]);
    }

    public function update(int $id, array $data): void
    {
        $sql = "
            UPDATE dons
            SET donneur_id = ?, date_don = ?, quantite_ml = ?, statut = ?
            WHERE id = ? AND deleted_at IS NULL
        ";

        $this->db->runQuery($sql, [
            $data['donneur_id'],
            $data['date_don'],
            $data['quantite_ml'],
            $data['statut'],
            $id
        ]);
    }

}
