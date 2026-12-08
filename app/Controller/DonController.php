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
        $donModel = new Don($this->db);

        $dons = $donModel->getAll();

        $this->app->render('dons/index', [
            'dons' => $dons
        ]);
    }

    public function show($id): void
    {
        $donModel = new Don($this->db);
        $don = $donModel->getById((int) $id);

        if ($don === false) {
            $this->app->halt(404, 'Don introuvable');
            return;
        }

        $this->app->render('dons/show', [
            'don' => $don
        ]);
    }

    //affiche le formulaire
    public function create(): void
    {
        $donModel = new Don($this->db);

        $this->app->render('dons/form', [
            'donneurs' => $donModel->getDonneurs(),
            'don' => null
        ]);
    }

    //affiche le formulaire pre-rempli
    public function edit($id): void
    {
        $donModel = new Don($this->db);
        $don = $donModel->getById((int) $id);

        if ($don === false) {
            $this->app->halt(404, 'Don introuvable');
            return;
        }

        $this->app->render('dons/form', [
            'donneurs' => $donModel->getDonneurs(),
            'don' => $don
        ]);
    }

    // récupère les données du formulaire, crée le don en base puis redirige vers la liste
    public function store(): void
    {
        $data = $this->app->request()->data;

        $donModel = new Don($this->db);
        $donModel->create([
            'donneur_id' => $data->donneur_id,
            'date_don' => $data->date_don,
            'quantite_ml' => $data->quantite_ml,
            'statut' => $data->statut
        ]);

        $this->app->redirect('/dons');
    }

    // récupère les nouvelles valeurs du formulaire et met à jour le don correspondant
    public function update($id): void
    {
        $data = $this->app->request()->data;

        $donModel = new Don($this->db);
        $donModel->update((int) $id, [
            'donneur_id' => $data->donneur_id,
            'date_don' => $data->date_don,
            'quantite_ml' => $data->quantite_ml,
            'statut' => $data->statut
        ]);

        $this->app->redirect('/dons');
    }
}
