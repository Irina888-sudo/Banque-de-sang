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

use App\Controller\DonController;
use App\Controller\DemandeController;
use App\Controller\HopitalController;

use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

$router->group('', function (Router $router) use ($config) {
    $router->get('/', [HomeController::class, 'index']);

    // Posts demo requires SimplePdo (PostController). Skip when DB is disabled.
    if (DatabaseFactory::isEnabled($config)) {
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);
        $router->get('/listeDonneurs', [DonneurController::class, 'ListeDonneur']);
        $router->get('/donneurs/@id:[0-9]+', [DonneurController::class, 'find']);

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

        //HOPITAL
        $router->get('/hopitaux', [HopitalController::class, 'index']);
        $router->get('/hopitaux/create', [HopitalController::class, 'create']);
        $router->post('/hopitaux/store', [HopitalController::class, 'store']);

        $router->get('/hopitaux/@id:[0-9]+/edit', [HopitalController::class, 'edit']);
        $router->post('/hopitaux/@id:[0-9]+/update', [HopitalController::class, 'update']);
        $router->post('/hopitaux/@id:[0-9]+/delete', [HopitalController::class, 'delete']);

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
        $router->post('/deconnexion', [InscriptionController::class, 'deconnexion']);


    }
}, [
    SecurityHeadersMiddleware::class,
]);
