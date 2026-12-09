<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Hopital;
use flight\Engine;
use flight\database\SimplePdo;

class HopitalController
{
    private Hopital $hopitalModel;

    public function __construct(
        private Engine $app,
        SimplePdo $db
    ) {
        $this->hopitalModel = new Hopital($db);
    }

    public function index(): void
    {
        $hopitaux = $this->hopitalModel->getAll();

        $this->app->render('hopitaux/index', [
            'hopitaux' => $hopitaux
        ]);
    }

    public function create(): void
    {
        $this->app->render('hopitaux/form');
    }

    public function store(): void
    {
        $data = $this->app->request()->data;

        $this->hopitalModel->create(
            trim($data->nom ?? ''),
            trim($data->localisation ?? '')
        );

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
            'hopital' => $hopital
        ]);
    }

    public function update(string $id): void
    {
        $data = $this->app->request()->data;

        $this->hopitalModel->update(
            (int) $id,
            trim($data->nom ?? ''),
            trim($data->localisation ?? '')
        );

        $this->app->redirect('/hopitaux');
    }

    public function delete(string $id): void
    {
        $this->hopitalModel->delete((int) $id);

        $this->app->redirect('/hopitaux');
    }
}
