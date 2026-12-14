<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Don;
use flight\Engine;
use flight\database\SimplePdo;

class DonController
{
    public function __construct(
        private Engine $app,
        private SimplePdo $db
    ) {}

    public function index(): void
    {
        $model = new Don($this->db);
        $this->app->render('dons/index', ['dons' => $model->getAll()]);
    }

    public function show($id): void
    {
        $don = (new Don($this->db))->getById((int) $id);
        if ($don === false) {
            $this->app->halt(404, 'Don introuvable');
            return;
        }
        $this->app->render('dons/show', ['don' => $don]);
    }

    public function create(): void
    {
        $model = new Don($this->db);
        $this->app->render('dons/form', [
            'donneurs' => $model->getDonneurs(), 'don' => null,
            'ancien' => [], 'erreurs' => [],
        ]);
    }

    public function edit($id): void
    {
        $model = new Don($this->db);
        $don = $model->getById((int) $id);
        if ($don === false) {
            $this->app->halt(404, 'Don introuvable');
            return;
        }
        $this->app->render('dons/form', [
            'donneurs' => $model->getDonneurs(), 'don' => $don,
            'ancien' => $don, 'erreurs' => [],
        ]);
    }

    public function store(): void
    {
        $data = $this->app->request()->data;
        $values = $this->readValues($data);
        $model = new Don($this->db);
        $errors = $this->validate($values, $model->getDonneurs());

        if ($errors !== []) {
            $this->app->render('dons/form', [
                'donneurs' => $model->getDonneurs(), 'don' => null,
                'ancien' => $values, 'erreurs' => $errors,
            ]);
            return;
        }

        $model->create($values);
        $this->app->redirect('/dons');
    }

    public function update($id): void
    {
        $model = new Don($this->db);
        $don = $model->getById((int) $id);
        if ($don === false) {
            $this->app->halt(404, 'Don introuvable');
            return;
        }

        $values = $this->readValues($this->app->request()->data);
        $errors = $this->validate($values, $model->getDonneurs());

        if ($errors !== []) {
            $this->app->render('dons/form', [
                'donneurs' => $model->getDonneurs(), 'don' => $don,
                'ancien' => $values, 'erreurs' => $errors,
            ]);
            return;
        }

        $model->update((int) $id, $values);
        $this->app->redirect('/dons');
    }

    private function readValues(object $data): array
    {
        return [
            'donneur_id' => (int) ($data->donneur_id ?? 0),
            'date_don' => trim((string) ($data->date_don ?? '')),
            'quantite_ml' => trim((string) ($data->quantite_ml ?? '')),
            'statut' => trim((string) ($data->statut ?? '')),
        ];
    }

    private function validate(array $v, array $donneurs): array
    {
        $errors = [];
        $ids = array_map('intval', array_column($donneurs, 'id'));

        if (!in_array($v['donneur_id'], $ids, true)) {
            $errors['donneur_id'] = 'Choisissez un donneur existant.';
        }

        if (!$this->validDate($v['date_don'])) {
            $errors['date_don'] = 'Saisissez une date valide.';
        } elseif ($v['date_don'] > date('Y-m-d')) {
            $errors['date_don'] = 'La date du don ne peut pas être dans le futur.';
        }

        if ($v['quantite_ml'] === '' || !ctype_digit($v['quantite_ml']) || (int) $v['quantite_ml'] < 1) {
            $errors['quantite_ml'] = 'La quantité doit être un nombre entier supérieur à zéro.';
        }

        if (!in_array($v['statut'], ['en_attente', 'valide', 'rejete'], true)) {
            $errors['statut'] = 'Choisissez un statut valide.';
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
