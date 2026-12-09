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
use App\Controller\DonneurController;
use App\Controller\InscriptionController;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);

    // Posts demo requires SimplePdo (PostController). Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);
        $router->get('/listeDonneurs', [DonneurController::class, 'ListeDonneur']);
        $router->get('/donneurs/@id:[0-9]+', [DonneurController::class, 'find']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });

        $router->get('/donneurs/creer', [DonneurController::class, 'creer']);    // affiche le formulaire
        $router->post('/donneurs/creer', [DonneurController::class, 'create']);  // insert dans la liste de donneurs

        $router->get('/donneurs/@id:[0-9]+/modifier', [DonneurController::class, 'modifier']); //affiche le formulaire pré-rempli
        $router->post('/donneurs/@id:[0-9]+/modifier', [DonneurController::class, 'update']); // reçoit le formulaire

        $router->get('/donneurs/@id:[0-9]+/supprimer', [DonneurController::class, 'predelete']); // supprime le donneur
        $router->post('/donneurs/@id:[0-9]+/supprimer', [DonneurController::class, 'supprimer']); // supprime le donneur

        $router->get('/nimportequoi ', [HomeController::class, 'notfound']); // affiche les détails du donneur


        $router->get('/inscription', [InscriptionController::class, 'inscription']);          
        $router->post('/inscription', [InscriptionController::class, 'enregistrer']);
        
        $router->get('/connexion', [InscriptionController::class, 'connexion']);
        $router->post('/connexion', [InscriptionController::class, 'authentifier']);


        
    }
}, [SecurityHeadersMiddleware::class]);
