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

    public function index(): void
    {
        $params = $this->app->request()->query;

        $tri = $params->tri ?? 'date_demande';
        $ordre = $params->ordre ?? 'DESC';
        $recherche = $params->recherche ?? '';
        $statut = $params->statut ?? '';
        $dateDebut = $params->date_debut ?? '';
        $dateFin = $params->date_fin ?? '';
        $groupeId = (int) ($params->groupe_id ?? 0);

        $demandeModel = new Demande($this->db);

        $demandes = $demandeModel->getAll(
            $tri,
            $ordre,
            $recherche,
            $statut,
            $dateDebut,
            $dateFin,
            $groupeId
        );

        $this->app->render('demandes/index', [
            'demandes' => $demandes,
            'filtres' => [
                'tri' => $tri,
                'ordre' => $ordre,
                'recherche' => $recherche,
                'statut' => $statut,
                'date_debut' => $dateDebut,
                'date_fin' => $dateFin,
                'groupe_id' => $groupeId
            ],
            'groupes' => $demandeModel->getGroupes()
        ]);
    }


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

    private function validerDemande($data, Demande $demandeModel): array
    {
        $erreurs = [];

        $hopitalId = (int) ($data->hopital_id ?? 0);
        $hopital = $this->db->runQuery(
            "SELECT id FROM hopitaux WHERE id = ? AND deleted_at IS NULL",
            [$hopitalId]
        )->fetch();

        if (!$hopital) {
            $erreurs[] = "Veuillez sélectionner un hôpital valide.";
        }

        $date = is_string($data->date_demande ?? null)
            ? trim($data->date_demande)
            : '';
        $dateObjet = \\DateTime::createFromFormat('!Y-m-d', $date);

        if (!$dateObjet || $dateObjet->format('Y-m-d') !== $date) {
            $erreurs[] = "Veuillez saisir une date de demande valide.";
        }

        $lignes = $data->lignes ?? [];
        if (!is_array($lignes) || count($lignes) === 0) {
            $erreurs[] = "Veuillez ajouter au moins une ligne de demande.";
            return $erreurs;
        }

        $groupesIds = array_map(
            static fn(array $groupe): int => (int) $groupe['id'],
            $demandeModel->getGroupes()
        );

        foreach ($lignes as $ligne) {
            if (!is_array($ligne)) {
                $erreurs[] = "Une ligne de demande est invalide.";
                continue;
            }

            $groupeId = (int) ($ligne['groupe_sanguin_id'] ?? 0);
            if (!in_array($groupeId, $groupesIds, true)) {
                $erreurs[] = "Veuillez sélectionner un groupe sanguin valide.";
            }

            $quantite = $ligne['quantite_ml'] ?? '';
            if ($quantite === '' || !is_numeric($quantite) || (float) $quantite <= 100) {
                $erreurs[] = "La quantité demandée doit être supérieure à 100 ml.";
            }
        }

        return array_values(array_unique($erreurs));
    }

    public function store(): void
    {
        $data = $this->app->request()->data;
        $demandeModel = new Demande($this->db);

        $erreurs = $this->validerDemande($data, $demandeModel);

        if (!empty($erreurs)) {
            $hopitaux = $this->db->query(
                "SELECT id, nom FROM hopitaux WHERE deleted_at IS NULL"
            )->fetchAll();

            $this->app->render('demandes/form', [
                'hopitaux' => $hopitaux,
                'groupes' => $demandeModel->getGroupes(),
                'erreurs' => $erreurs
            ]);
            return;
        }

        $demandeModel->create(
            (int) $data->hopital_id,
            (string) $data->date_demande,
            $data->lignes
        );

        $this->app->redirect('/demandes/create');
    }

    public function show(string $id): void
    {
        $id = (int) $id;

        $demandeModel = new Demande($this->db);

        $lignes = $demandeModel->getLignes($id);

        $demande = $demandeModel->getById($id);

        $total = $demandeModel->getTotal($id);

        $demande = $demandeModel->getById($id);

        if ($demande === null) {
            $this->app->halt(404, 'Demande introuvable');
            return;
        }

        $this->app->render('demandes/show', [
            'total' => $total,
            'lignes' => $lignes,
            'demande' => $demande
        ]);
    }

    public function updateStatut(string $id): void
    {
        $data = $this->app->request()->data;

        $demandeModel = new Demande($this->db);

        $success = $demandeModel->updateStatut(
            (int) $id,
            $data->statut
        );

        if (!$success) {
            $this->app->halt(400, 'Transition de statut invalide.');
            return;
        }

        $this->app->redirect('/demandes/' . $id);
    }

    public function edit(string $id): void
    {
        $id = (int) $id;
        $demandeModel = new Demande($this->db);

        $demande = $demandeModel->getById($id);

        if (!$demande) {
            $this->app->halt(404, 'Demande introuvable');
            return;
        }

        $lignes = $demandeModel->getLignes($id);

        $groupes = $demandeModel->getGroupes();

        $this->app->render('demandes/edit', [
            'demande' => $demande,
            'lignes' => $lignes,
            'groupes' => $groupes
        ]);
    }

    public function update(string $id): void
    {
        $data = $this->app->request()->data;

        // var_dump($data->nouvelles_lignes);
        // exit;

        $demandeModel = new Demande($this->db);

        $demandeModel->updateLignes(
            (int) $id,
            $data->lignes ?? [],
            $data->nouvelles_lignes ?? []
        );

        $this->app->redirect('/demandes/' . $id);
    }
}