<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Demande;
use flight\Engine;
use flight\database\SimplePdo;

class DemandeController
{
    public function __construct(
        private Engine $app,
        private SimplePdo $db
    ) {}

    public function create(): void
    {
        $hopitaux = $this->db->query(
            "SELECT id, nom FROM hopitaux WHERE deleted_at IS NULL"
        )->fetchAll();

        $groupes = $this->db->query(
            "SELECT id, libelle, tarif_unitaire
            FROM groupes_sanguins
            WHERE deleted_at IS NULL"
        )->fetchAll();

        $this->app->render('demandes/form', [
            'hopitaux' => $hopitaux,
            'groupes' => $groupes
        ]);
    }

    public function store(): void
    {
        $data = $this->app->request()->data;

        $demandeModel = new Demande($this->db);

        $demandeModel->create(
            (int) $data->hopital_id,
            $data->date_demande,
            $data->lignes
        );

        $this->app->redirect('/demandes/create');
    }
}