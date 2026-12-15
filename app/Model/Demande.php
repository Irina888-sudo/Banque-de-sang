<?php
declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class Demande
{
    public function __construct(
        private SimplePdo $db
    ) {}

    public function create(int $hopitalId, string $dateDemande, array $lignes): int
    {
        $this->db->beginTransaction();

        try {

            $this->db->runQuery(
                "INSERT INTO demandes (hopital_id, date_demande)
                VALUES (?, ?)",
                [$hopitalId, $dateDemande]
            );

            $demandeId = (int) $this->db->lastInsertId();

            foreach ($lignes as $ligne) {

            // verification de la quantite de sang pas negatif
                if ((int) $ligne['quantite_ml'] <= 100) {
                    throw new \InvalidArgumentException("La quantité demandée doit être supérieure à 100 ml.");
                }

                $tarifUnitaire = $this->getTarifUnitaire((int) $ligne['groupe_sanguin_id']);

                $this->db->runQuery(
                    "INSERT INTO lignes_demande
                    (demande_id, groupe_sanguin_id, quantite_ml, cout_unitaire, cout_estimatif)
                    VALUES (?, ?, ?, ?, ?)",
                    [
                        $demandeId,
                        $ligne['groupe_sanguin_id'],
                        $ligne['quantite_ml'],
                        $tarifUnitaire,
                        $ligne['quantite_ml'] * $tarifUnitaire
                    ]
                );

            }

            $this->db->commit();

            return $demandeId;

        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function getTarifUnitaire(int $groupeSanguinId): float
    {
        $result = $this->db->runQuery(
            "SELECT tarif_unitaire FROM groupes_sanguins
            WHERE id = ? AND deleted_at IS NULL",
            [$groupeSanguinId]
        )->fetch();

        if (!$result) {
            throw new \Exception("Groupe sanguin introuvable.");
        }

        return (float) $result['tarif_unitaire'];
    }

    public function getTotal(int $demandeId): float
    {
        $result = $this->db->runQuery(
            "SELECT SUM(cout_estimatif) AS total
            FROM lignes_demande
            WHERE demande_id = ? AND deleted_at IS NULL",
            [$demandeId]
        )->fetch();

        return (float) ($result['total'] ?? 0);
    }

    public function getLignes(int $demandeId): array
    {
        return $this->db->runQuery(
            "SELECT ld.*, gs.libelle
            FROM lignes_demande ld
            JOIN groupes_sanguins gs ON gs.id = ld.groupe_sanguin_id
            WHERE ld.demande_id = ? AND ld.deleted_at IS NULL",
            [$demandeId]
        )->fetchAll();
    }

    public function getById(int $id): ?array
    {
        $result = $this->db->runQuery(
            "SELECT d.*, h.nom AS hopital_nom, h.localisation
            FROM demandes d
            JOIN hopitaux h ON h.id = d.hopital_id
            WHERE d.id = ? AND d.deleted_at IS NULL",
            [$id]
        )->fetch();

        return $result ?: null;
    }


    public function getAll(
        string $tri = 'date_demande',
        string $ordre = 'DESC',
        string $recherche = '',
        string $statut = '',
        string $dateDebut = '',
        string $dateFin = '',
        int $groupeId = 0
    ): array {
        $colonnesAutorisees = [
            'id',
            'date_demande',
            'statut',
            'hopital_nom'
        ];

        if (!in_array($tri, $colonnesAutorisees, true)) {
            $tri = 'date_demande';
        }

        $ordre = strtoupper($ordre) === 'ASC' ? 'ASC' : 'DESC';

        $sql = "
            SELECT DISTINCT d.*, h.nom AS hopital_nom
            FROM demandes d
            JOIN hopitaux h ON h.id = d.hopital_id
            LEFT JOIN lignes_demande ld
                ON ld.demande_id = d.id AND ld.deleted_at IS NULL
            LEFT JOIN groupes_sanguins g
                ON g.id = ld.groupe_sanguin_id
            WHERE d.deleted_at IS NULL
        ";

        $params = [];

        if ($recherche !== '') {
            $sql .= " AND (h.nom LIKE ? OR CAST(d.id AS TEXT) LIKE ?)";
            $params[] = "%$recherche%";
            $params[] = "%$recherche%";
        }

        if ($statut !== '') {
            $sql .= " AND d.statut = ?";
            $params[] = $statut;
        }

        if ($dateDebut !== '') {
            $sql .= " AND d.date_demande >= ?";
            $params[] = $dateDebut;
        }

        if ($dateFin !== '') {
            $sql .= " AND d.date_demande <= ?";
            $params[] = $dateFin;
        }

        if ($groupeId > 0) {
            $sql .= " AND g.id = ?";
            $params[] = $groupeId;
        }

        $colonneSql = $tri === 'hopital_nom'
            ? 'h.nom'
            : 'd.' . $tri;

        $sql .= " ORDER BY $colonneSql $ordre";

        return $this->db->runQuery($sql, $params)->fetchAll();
    }


    public function updateStatut(int $id, string $nouveauStatut): bool
    {
        $transitions = [
            'en_attente' => ['validee', 'annulee'],
            'validee' => ['livree', 'annulee'],
            'livree' => [],
            'annulee' => []
        ];

        $demande = $this->getById($id);

        if (!$demande) {
            return false;
        }

        $statutActuel = $demande['statut'];

        if (!in_array($nouveauStatut, $transitions[$statutActuel], true)) {
            return false;
        }

        $this->db->runQuery(
            "UPDATE demandes SET statut = ? WHERE id = ?",
            [$nouveauStatut, $id]
        );

        return true;
    }

    public function getGroupes(): array
    {
        return $this->db->query(
            "SELECT id, libelle, tarif_unitaire
            FROM groupes_sanguins
            WHERE deleted_at IS NULL"
        )->fetchAll();
    }

    public function updateLignes(
        int $demandeId,
        array $lignes,
        array $nouvellesLignes
    ): void
    {
        $this->db->beginTransaction();

        try {
            foreach ($lignes as $ligneId => $ligne) {
                $quantite = (int) $ligne['quantite_ml'];

                if ($quantite <= 0) {
                    throw new \InvalidArgumentException("Quantité invalide.");
                }

                $this->db->runQuery(
                    "UPDATE lignes_demande
                    SET quantite_ml = ?, cout_estimatif = quantite_ml * cout_unitaire
                    WHERE id = ? AND demande_id = ? AND deleted_at IS NULL",
                    [$quantite, $ligneId, $demandeId]
                );
            }

            foreach ($nouvellesLignes as $ligne) {
                $groupeId = (int) ($ligne['groupe_sanguin_id'] ?? 0);
                $quantite = (int) ($ligne['quantite_ml'] ?? 0);

                if (empty($ligne['quantite_ml'])) {
                    continue;
                }

                if ($groupeId <= 0 || $quantite <= 0) {
                    throw new \InvalidArgumentException("Nouvelle ligne invalide.");
                }

                $tarif = $this->getTarifUnitaire($groupeId);

                $this->db->runQuery(
                    "INSERT INTO lignes_demande
                    (demande_id, groupe_sanguin_id, quantite_ml, cout_unitaire, cout_estimatif)
                    VALUES (?, ?, ?, ?, ?)",
                    [$demandeId, $groupeId, $quantite, $tarif, $quantite * $tarif]
                );
            }

            $this->db->commit();

        } catch (\Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }
}