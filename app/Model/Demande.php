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
                if ((int) $ligne['quantite_ml'] <= 0) {
                    throw new \InvalidArgumentException("Quantité invalide.");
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
}