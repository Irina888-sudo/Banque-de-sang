<?php

declare(strict_types=1);

namespace App\Controller;

use App\Utils\Config;
use flight\Engine;

class HomeController
{
    private $app;
    private $config;

    public function __construct(Engine $app, Config $config)
    {
        $this->app = $app;
        $this->config = $config;
    }

    public function index(): void
    {
        try {
            $pdo = new \PDO(
                'sqlite:' . dirname(__DIR__, 2) . '/database/banque_sang.db'
            );

            echo "Connexion SQLite réussie !";

        } catch (\PDOException $e) {
            die("Erreur : " . $e->getMessage());
        }
    }

    public function notfound(): void
    {
        $this->app->render('404');
    }
    
}
