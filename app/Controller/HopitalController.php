<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Hopital;
use flight\Engine;
use flight\database\SimplePdo;

class HopitalController
{
    private Hopital $hopitalModel;

    public function __construct(private Engine $app, SimplePdo $db)
    {
        $this->hopitalModel = new Hopital($db);
    }

    public function index(): void
    {
        $this->app->render('hopitaux/index', ['hopitaux' => $this->hopitalModel->getAll()]);
    }

    public function create(): void
    {
        $this->app->render('hopitaux/form', ['ancien' => [], 'erreurs' => []]);
    }

    public function store(): void
    {
        $values = $this->readValues($this->app->request()->data);
        $errors = $this->validate($values);
        if ($errors !== []) {
            $this->app->render('hopitaux/form', ['ancien' => $values, 'erreurs' => $errors]);
            return;
        }

        $this->hopitalModel->create($values['nom'], $values['localisation']);
        $this->app->redirect('/hopitaux');
    }

    public function edit(string $id): void
    {
        $hopital = $this->hopitalModel->getById((int) $id);
        if (!$hopital) {
            $this->app->halt(404, 'Hôpital introuvable.');
            return;
        }
        $this->app->render('hopitaux/form', [
            'hopital' => $hopital, 'ancien' => $hopital, 'erreurs' => [],
        ]);
    }

    public function update(string $id): void
    {
        $hopital = $this->hopitalModel->getById((int) $id);
        if (!$hopital) {
            $this->app->halt(404, 'Hôpital introuvable.');
            return;
        }

        $values = $this->readValues($this->app->request()->data);
        $errors = $this->validate($values);
        if ($errors !== []) {
            $this->app->render('hopitaux/form', [
                'hopital' => $hopital, 'ancien' => $values, 'erreurs' => $errors,
            ]);
            return;
        }

        $this->hopitalModel->update((int) $id, $values['nom'], $values['localisation']);
        $this->app->redirect('/hopitaux');
    }

    private function readValues(object $data): array
    {
        return [
            'nom' => trim((string) ($data->nom ?? '')),
            'localisation' => trim((string) ($data->localisation ?? '')),
        ];
    }

    private function validate(array $v): array
    {
        $errors = [];
        if ($v['nom'] === '') {
            $errors['nom'] = "Le nom de l'hôpital est obligatoire.";
        } elseif (mb_strlen($v['nom']) > 150) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 150 caractères.';
        }

        if ($v['localisation'] === '') {
            $errors['localisation'] = 'La localisation est obligatoire.';
        } elseif (mb_strlen($v['localisation']) > 255) {
            $errors['localisation'] = 'La localisation ne doit pas dépasser 255 caractères.';
        }
        return $errors;
    }

    public function delete(string $id): void
    {
        $this->hopitalModel->delete((int) $id);
        $this->app->redirect('/hopitaux');
    }
}
