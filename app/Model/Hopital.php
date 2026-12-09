<?php
declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class Hopital
{
    public function __construct(private SimplePdo $db) {}

    public function getAll(): array
    {
        return $this->db->query(
            "SELECT * FROM hopitaux
             WHERE deleted_at IS NULL
             ORDER BY nom ASC"
        )->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->runQuery(
            "SELECT * FROM hopitaux
             WHERE id = ? AND deleted_at IS NULL",
            [$id]
        );

        $result = $stmt->fetch(\PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function create(string $nom, string $localisation): void
    {
        $this->db->runQuery(
            "INSERT INTO hopitaux (nom, localisation)
             VALUES (?, ?)",
            [$nom, $localisation]
        );
    }

    public function update(
        int $id,
        string $nom,
        string $localisation
    ): void {
        $this->db->runQuery(
            "UPDATE hopitaux
             SET nom = ?, localisation = ?
             WHERE id = ? AND deleted_at IS NULL",
            [$nom, $localisation, $id]
        );
    }

    public function delete(int $id): void
    {
        $this->db->runQuery(
            "UPDATE hopitaux
             SET deleted_at = CURRENT_TIMESTAMP
             WHERE id = ? AND deleted_at IS NULL",
            [$id]
        );
    }
}
