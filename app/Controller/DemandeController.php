<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Demande;
use flight\Engine;
use flight\database\SimplePdo;

class DemandeController
{
    public function __construct(private Engine $app, private SimplePdo $db) {}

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
        $model = new Demande($this->db);
        $this->app->render('demandes/index', [
            'demandes' => $model->getAll($tri, $ordre, $recherche, $statut, $dateDebut, $dateFin, $groupeId),
            'filtres' => compact('tri', 'ordre', 'recherche', 'statut') + [
                'date_debut' => $dateDebut, 'date_fin' => $dateFin, 'groupe_id' => $groupeId
            ],
            'groupes' => $model->getGroupes()
        ]);
    }

    private function formData(): array
    {
        return [
            'hopitaux' => $this->db->query("SELECT id, nom FROM hopitaux WHERE deleted_at IS NULL")->fetchAll(),
            'groupes' => (new Demande($this->db))->getGroupes(),
        ];
    }

    public function create(): void
    {
        $this->app->render('demandes/form', $this->formData() + [
            'ancien' => ['lignes' => [['groupe_sanguin_id' => '', 'quantite_ml' => '']]],
            'erreurs' => [],
        ]);
    }

    public function store(): void
    {
        $values = [
            'hopital_id' => 0,
            'date_demande' => '',
            'lignes' => [],
        ];

        try {
            $data = $this->app->request()->data;

            $values = [
                'hopital_id' => (int) ($data->hopital_id ?? 0),
                'date_demande' => trim((string) ($data->date_demande ?? '')),
                'lignes' => $this->normalizeRows($data->lignes ?? []),
            ];

            $errors = $this->validateDemand($values);

            if ($errors !== []) {
                $this->app->render('demandes/form', $this->formData() + [
                    'ancien' => $values,
                    'erreurs' => $errors,
                ]);
                return;
            }

            (new Demande($this->db))->create(
                $values['hopital_id'],
                $values['date_demande'],
                $values['lignes']
            );

            $this->app->redirect('/demandes');
            return;

        } catch (\\Throwable $e) {
            error_log('Erreur lors de la création de la demande : ' . $e->getMessage());

            $this->app->render('demandes/form', $this->formData() + [
                'ancien' => $values,
                'erreurs' => [
                    'general' => 'Impossible d’enregistrer la demande. Vérifiez les données et réessayez.',
                ],
            ]);
        }
    }

    public function show(string $id): void
    {
        $model = new Demande($this->db);
        $demande = $model->getById((int) $id);
        if (!$demande) {
            $this->app->halt(404, 'Demande introuvable');
            return;
        }
        $this->app->render('demandes/show', [
            'total' => $model->getTotal((int) $id),
            'lignes' => $model->getLignes((int) $id),
            'demande' => $demande
        ]);
    }

    public function updateStatut(string $id): void
    {
        $data = $this->app->request()->data;
        $success = (new Demande($this->db))->updateStatut((int) $id, (string) ($data->statut ?? ''));
        if (!$success) {
            $this->app->halt(400, 'Transition de statut invalide.');
            return;
        }
        $this->app->redirect('/demandes/' . $id);
    }

    public function edit(string $id): void
    {
        $model = new Demande($this->db);
        $demande = $model->getById((int) $id);
        if (!$demande) {
            $this->app->halt(404, 'Demande introuvable');
            return;
        }
        $this->app->render('demandes/edit', [
            'demande' => $demande, 'lignes' => $model->getLignes((int) $id),
            'groupes' => $model->getGroupes(), 'erreurs' => [],
        ]);
    }

    public function update(string $id): void
    {
        $model = new Demande($this->db);
        $demande = $model->getById((int) $id);
        if (!$demande) {
            $this->app->halt(404, 'Demande introuvable');
            return;
        }

        $data = $this->app->request()->data;
        $existing = is_array($data->lignes ?? null) ? $data->lignes : [];
        $newRows = $this->normalizeRows($data->nouvelles_lignes ?? []);
        $errors = [];
        $knownLineIds = array_map('strval', array_column($model->getLignes((int) $id), 'id'));

        foreach ($existing as $lineId => $line) {
            if (!in_array((string) $lineId, $knownLineIds, true)) {
                $errors['lignes'] = 'Une ligne de demande est invalide.';
                break;
            }
            $quantity = filter_var($line['quantite_ml'] ?? null, FILTER_VALIDATE_INT);
            if ($quantity === false || $quantity < 1) {
                $errors['ligne_' . $lineId] = 'La quantité doit être un entier supérieur à zéro.';
            }
        }

        foreach ($newRows as $i => $line) {
            $groupId = (int) ($line['groupe_sanguin_id'] ?? 0);
            $quantityRaw = trim((string) ($line['quantite_ml'] ?? ''));
            if ($quantityRaw === '' && $groupId === 0) {
                continue; // ligne dynamique laissée vide : facultative
            }
            if (!in_array($groupId, array_map('intval', array_column($model->getGroupes(), 'id')), true)) {
                $errors['nouvelle_' . $i] = 'Choisissez un groupe sanguin existant.';
            }
            $quantity = filter_var($quantityRaw, FILTER_VALIDATE_INT);
            if ($quantity === false || $quantity < 1) {
                $errors['nouvelle_' . $i] = 'La quantité doit être un entier supérieur à zéro.';
            }
        }

        if ($errors !== []) {
            $this->app->render('demandes/edit', [
                'demande' => $demande, 'lignes' => $model->getLignes((int) $id),
                'groupes' => $model->getGroupes(), 'erreurs' => $errors,
                'ancien' => ['lignes' => $existing, 'nouvelles_lignes' => $newRows],
            ]);
            return;
        }

        $model->updateLignes((int) $id, $existing, $newRows);
        $this->app->redirect('/demandes/' . $id);
    }

    private function normalizeRows($rows): array
    {
        if (is_object($rows)) {
            $rows = get_object_vars($rows);
        }
        if (!is_array($rows)) {
            return [];
        }
        $normalized = [];
        foreach ($rows as $key => $row) {
            if (is_object($row)) {
                $row = get_object_vars($row);
            }
            if (is_array($row)) {
                $normalized[$key] = [
                    'groupe_sanguin_id' => (int) ($row['groupe_sanguin_id'] ?? 0),
                    'quantite_ml' => trim((string) ($row['quantite_ml'] ?? '')),
                ];
            }
        }
        return $normalized;
    }

    private function validateDemand(array $v): array
    {
        $errors = [];
        $formData = $this->formData();
        $hospitalIds = array_map('intval', array_column($formData['hopitaux'], 'id'));
        $groupIds = array_map('intval', array_column($formData['groupes'], 'id'));

        if (!in_array($v['hopital_id'], $hospitalIds, true)) {
            $errors['hopital_id'] = 'Choisissez un hôpital existant.';
        }
        if (!$this->validDate($v['date_demande'])) {
            $errors['date_demande'] = 'Saisissez une date valide.';
        }
        if ($v['lignes'] === []) {
            $errors['lignes'] = 'Ajoutez au moins une ligne à la demande.';
        }
        foreach ($v['lignes'] as $i => $line) {
            if (!in_array((int) $line['groupe_sanguin_id'], $groupIds, true)) {
                $errors['groupe_' . $i] = 'Choisissez un groupe sanguin existant.';
            }
            $quantity = filter_var($line['quantite_ml'], FILTER_VALIDATE_INT);
            if ($quantity === false || $quantity <= 100) {
                $errors['quantite_' . $i] = 'La quantité demandée doit être supérieure à 100 ml.';
            }
        }
        return $errors;
    }

    private function validDate(string $date): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $m)) {
            return false;
        }
        return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
    }
}
