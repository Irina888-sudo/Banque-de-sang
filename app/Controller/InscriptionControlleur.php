<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\ListeDonneur;
use flight\database\SimplePdo;
use flight\Engine;

class InscriptionController
{
    private $app;
    private $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    public function inscription(): void
{
    $model = new ListeDonneur($this->db);

    $this->app->render('donneurs/Inscription', [
        'groupesSanguins' => $model->getGroupes(),  
        'erreurs' => [],
        'v' => [],
    ]);
}
}