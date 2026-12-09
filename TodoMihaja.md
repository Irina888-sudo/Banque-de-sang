        $router->get('/inscription', [InscriptionController::class, 'inscription']); // affiche le formulaire d'inscription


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
        $groupesSanguins = $model->getGroupesSanguins();

        $this->app->render('donneurs/Inscription', [
            'groupesSanguins' => $groupesSanguins,
            'edition' => false,
            'erreurs' => [],
            'v' => []
        ]);
    }
}



public function getGroupesSanguins(): array
{
    $stmt = $this->db->query("SELECT id, libelle FROM groupes_sanguins");
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);

}