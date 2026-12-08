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

        $this->app->render('ListDonneurs', ['donneurs' => $donneurs]);
    }
}