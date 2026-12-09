<?php

/**
 * Application routes.
 *
 * @var \flight\net\Router $router
 * @var \flight\Engine<object> $app
 * @var \App\Utils\Config $config
 */

use App\Controller\HomeController;
use App\Controller\PostController;
use App\Middleware\SecurityHeadersMiddleware;
use App\Utils\DatabaseFactory;
use flight\net\Router;

use App\Controller\DonController;
use App\Controller\DemandeController;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);

    // Posts demo requires SimplePdo (PostController). Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);

        // DON de sang
        $router->get('/dons', [DonController::class, 'index']);
        $router->get('/dons/@id:[0-9]+', [DonController::class, 'show']);
        $router->get('/dons/create', [DonController::class, 'create']);
        $router->get('/dons/@id:[0-9]+/edit', [DonController::class, 'edit']);
        $router->post('/dons/store', [DonController::class, 'store']);
        $router->post('/dons/@id:[0-9]+/update', [DonController::class, 'update']);

        //DEMANDE de sang
        $router->get('/demandes/create', [DemandeController::class, 'create']); //afficher le formulaire
        $router->post('/demandes/store', [DemandeController::class, 'store']); //enregistrer
        $router->get('/demandes/@id:[0-9]+', [DemandeController::class, 'show']);// total d'une commande
        $router->get('/demandes', [DemandeController::class, 'index']);
        $router->post('/demandes/@id:[0-9]+/statut', [DemandeController::class, 'updateStatut']);
        $router->get('/demandes/@id:[0-9]+/edit', [DemandeController::class, 'edit']);
        $router->post('/demandes/@id:[0-9]+/update', [DemandeController::class, 'update']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });
    }
}, [SecurityHeadersMiddleware::class]);
