<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\ListeDonneur;
use flight\database\SimplePdo;
use flight\Engine;

class ListeDonneurController
{
    private $app;
    private $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function ListeDonneur(): void
    {
        $model = new ListeDonneur($this->db);
        $donneurs = $model->getAll();

        $this->app->render('donneurs/ListDonneurs', ['donneurs' => $donneurs]);
    }

    public function find($id): void
{
    $model = new ListeDonneur($this->db);
    $donneur = $model->getById((int) $id);

    if (!$donneur) {
        $this->app->halt(404, 'Donneur not found');
        return;
    }

    $dons = $model->getDons((int) $id);

    $this->app->render('donneurs/DetailDonneur', [
        'donneur' => $donneur,
        'dons'    => $dons,
    ]);
}
}