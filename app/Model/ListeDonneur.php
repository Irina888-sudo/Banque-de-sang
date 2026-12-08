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
        $stmt = $this->db->query(
            "SELECT * FROM donneurs d
             JOIN groupes_sanguins g ON d.groupe_sanguin_id = g.id"
        );
        return $stmt->fetchAll(\PDO::FETCH_ASSOC); // \PDO avec backslash
    }
}