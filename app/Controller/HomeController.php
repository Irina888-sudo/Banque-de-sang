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
        
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

       
        $this->app->render('accueil', [
            // connectée : tableau id/email/role ; visiteur : null
            'utilisateur' => $_SESSION['utilisateur'] ?? null,
        ]);
    }

    public function notfound(): void
    {
      
        $this->app->response()->status(404);
        $this->app->render('404');
    }
}