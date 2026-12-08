CRÉATION
(1) GET  /donneurs/creer   --> Controller 'creer'        [routes.php]
(2) Controller --> Model : liste des groupes sanguins     [pour le <select>]
(3) render('donneurs/Formulaire', [...])                  [view]
(4) POST /donneurs         --> Controller 'enregistrer'   [routes.php]
(5) Controller --> Model : INSERT                         [Model]
(6) redirect --> /listeDonneurs                           [preuve : nouvelle ligne]

MODIFICATION
(7) GET  /donneurs/@id/modifier --> getById --> même formulaire pré-rempli
(8) POST /donneurs/@id          --> UPDATE --> redirect



J'ai changer le controlleu r en DonneurController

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
use App\Controller\ListeDonneurController;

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

        $router->post('/donneurs/creer', [DonneurController::class, 'create']);
    }
}, [SecurityHeadersMiddleware::class]);



public function create(): void
    {
        $nom = $this->app->request()->data->nom;
        $prenom = $this->app->request()->data->prenom;
        $date_naissance = $this->app->request()->data->date_naissance;
        $groupe_sanguin_id = (int) $this->app->request()->data->groupe_sanguin_id;

        // Validation simple
        if (empty($nom) || empty($prenom) || empty($date_naissance) || empty($groupe_sanguin_id)) {
            $this->app->halt(400, 'Missing required fields');
            return;
        }

        // Insertion dans la base de données
        $stmt = $this->db->prepare(
            "INSERT INTO donneurs (nom, prenom, date_naissance, groupe_sanguin_id)
             VALUES (:nom, :prenom, :date_naissance, :groupe_sanguin_id)"
        );
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'date_naissance' => $date_naissance,
            'groupe_sanguin_id' => $groupe_sanguin_id,
        ]);

        // Redirection vers la liste des donneurs après création
        $this->app->redirect('/listeDonneurs');
    }


    Et comment gerer l'ajout du detail de donneurs dans ce create ? 



   Rectifier et donner moi la rendu finale avec comentaires  ala partie ou j'ai fait l'erreur 