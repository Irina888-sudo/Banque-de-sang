<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;

class AuthMiddleware
{
    public function __construct(
        private Engine $app
    ) {}

    public function before(array $params): void
    {
        $session = $this->app->session();

        if (!$session->get('utilisateur')) {
            $this->app->redirect('/connexion');
            exit;
        }
    }
}
