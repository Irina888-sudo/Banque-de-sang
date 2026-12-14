<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Session;
use flight\Engine;

class RoleMiddleware
{
    public function __construct(
        private Session $session,
        private Engine $app,
        private array $roles
    ) {}

    public function before(array $params): bool
    {
        $utilisateur = $this->session->get('utilisateur');

        if (
            !$utilisateur ||
            !in_array($utilisateur['role'], $this->roles, true)
        ) {
            $this->app->render('403.twig');
            $this->app->stop(403);
            exit;
        }

        return true;
    }
}