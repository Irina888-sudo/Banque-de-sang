<?php

declare(strict_types=1);

namespace App\Middleware;

use flight\Engine;

class RoleMiddleware
{
    public function __construct(
        private Engine $app,
        private array $roles
    ) {}

    public function before(array $params): void
    {
        $utilisateur = $this->app->session()->get('utilisateur');

        if (
            !$utilisateur ||
            !in_array($utilisateur['role'], $this->roles, true)
        ) {
            $this->app->halt(403, 'Accès interdit.');
        }
    }
}
