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
}
