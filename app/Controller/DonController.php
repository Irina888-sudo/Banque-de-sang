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
}
