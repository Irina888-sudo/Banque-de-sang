<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Session;

class AuthMiddleware
{
    public function __construct(
        private Session $session
    ) {}

    public function before(array $params): void
    {
        if (!$this->session->get('utilisateur')) {
            flight\Flight::redirect('/connexion');
            exit;
        }
    }
}