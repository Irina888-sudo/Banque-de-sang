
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
use App\Controller\DonneurController;
use App\Controller\InscriptionController;
use App\Controller\DonController;
use App\Controller\DemandeController;
use App\Controller\HopitalController;

use App\Middleware\SecurityHeadersMiddleware;
use App\Middleware\AuthMiddleware;
use App\Middleware\RoleMiddleware;

use App\Utils\DatabaseFactory;
use flight\net\Router;

// Session Flight
$session = $app->get('session');

// --------------------------------------------------
// PAGE 404 PERSONNALISÉE
// --------------------------------------------------
$app->map('notFound', function () use ($app) {
    $app->response()->clearBody();
    $app->response()->status(404);
    $app->render('404.twig');
    $app->stop(404);
});

// --------------------------------------------------
// ROUTES
// --------------------------------------------------
$router->group('', function (Router $router) use ($config, $app, $session) {

    // ROUTES PUBLIQUES
    $router->get('/', [HomeController::class, 'index']);

    $router->get('/inscription', [InscriptionController::class, 'inscription']);
    $router->post('/inscription', [InscriptionController::class, 'enregistrer']);

    $router->get('/connexion', [InscriptionController::class, 'connexion']);
    $router->post('/connexion', [InscriptionController::class, 'authentifier']);

    if (DatabaseFactory::isEnabled($config)) {

        // POSTS / DÉMONSTRATION
        $router->get('/posts', [PostController::class, 'index']);
        $router->get('/posts/@id:[0-9]+', [PostController::class, 'show']);

        $router->group('/api', function (Router $router) {
            $router->get('/posts', [PostController::class, 'apiIndex']);
            $router->get('/posts/@id:[0-9]+', [PostController::class, 'apiShow']);
        });

        // ROUTE DE DÉMONSTRATION DE TON AMIE
        // Correction de l'espace final dans l'URL.
        $router->get('/nimportequoi', [HomeController::class, 'notfound']);

        // ROUTES UTILISATEURS CONNECTÉS
        $router->group('', function (Router $router) {

            // DEMANDES
            $router->get('/demandes/create', [DemandeController::class, 'create']);
            $router->post('/demandes/store', [DemandeController::class, 'store']);

            // DÉCONNEXION
            $router->post('/deconnexion', [InscriptionController::class, 'deconnexion']);

        }, [
            AuthMiddleware::class,
        ]);

        // ROUTES GESTIONNAIRE / ADMIN
        $router->group('', function (Router $router) {

            // DONNEURS
            $router->get('/listeDonneurs', [DonneurController::class, 'ListeDonneur']);
            $router->get('/donneurs/@id:[0-9]+', [DonneurController::class, 'find']);

            $router->get('/donneurs/creer', [DonneurController::class, 'creer']);
            $router->post('/donneurs/creer', [DonneurController::class, 'create']);

            $router->get('/donneurs/@id:[0-9]+/modifier', [DonneurController::class, 'modifier']);
            $router->post('/donneurs/@id:[0-9]+/modifier', [DonneurController::class, 'update']);

            $router->get('/donneurs/@id:[0-9]+/supprimer', [DonneurController::class, 'predelete']);
            $router->post('/donneurs/@id:[0-9]+/supprimer', [DonneurController::class, 'supprimer']);

            // DONS
            $router->get('/dons', [DonController::class, 'index']);
            $router->get('/dons/@id:[0-9]+', [DonController::class, 'show']);
            $router->get('/dons/create', [DonController::class, 'create']);
            $router->get('/dons/@id:[0-9]+/edit', [DonController::class, 'edit']);
            $router->post('/dons/store', [DonController::class, 'store']);
            $router->post('/dons/@id:[0-9]+/update', [DonController::class, 'update']);

            // DEMANDES
            $router->get('/demandes', [DemandeController::class, 'index']);
            $router->get('/demandes/@id:[0-9]+', [DemandeController::class, 'show']);
            $router->get('/demandes/@id:[0-9]+/edit', [DemandeController::class, 'edit']);
            $router->post('/demandes/@id:[0-9]+/update', [DemandeController::class, 'update']);
            $router->post('/demandes/@id:[0-9]+/statut', [DemandeController::class, 'updateStatut']);

            // HÔPITAUX
            $router->get('/hopitaux', [HopitalController::class, 'index']);
            $router->get('/hopitaux/create', [HopitalController::class, 'create']);
            $router->post('/hopitaux/store', [HopitalController::class, 'store']);

            $router->get('/hopitaux/@id:[0-9]+/edit', [HopitalController::class, 'edit']);
            $router->post('/hopitaux/@id:[0-9]+/update', [HopitalController::class, 'update']);
            $router->post('/hopitaux/@id:[0-9]+/delete', [HopitalController::class, 'delete']);

        }, [
            AuthMiddleware::class,
            new RoleMiddleware(
                $session,
                $app,
                ['gestionnaire', 'admin']
            )
        ]);
    }

}, [
    SecurityHeadersMiddleware::class,
]);
