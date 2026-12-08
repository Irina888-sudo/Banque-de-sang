Guider moi comment faire je vous envoie apres ce que j ai fait et vous rectifier avce le rendu final avec commentaires d'explications selon mes erreurs


CONFIRMER
(1) Liste --> lien "Supprimer" --> GET /donneurs/5/supprimer     [ListDonneurs.twig]
(2) Controller --> getById(5) --> absent ? halt(404)             [Model]
(3) render(page de confirmation) --> bouton "Oui" + lien Annuler [nouvelle view]

SUPPRIMER
(4) POST /donneurs/5/supprimer --> méthode de suppression        [routes.php + Controller]
(5) Controller --> $model->delete(5)                             [Model : DELETE ... WHERE]
(6) redirect --> /listeDonneurs                                  [preuve : ligne disparue]


------------------------------

<a href="/donneurs/{{ d.id }}/supprimer">Supprimer</a>


$router->get('/donneurs/@id:[0-9]+/supprimer', [DonneurController::class, 'predelete']);

function predelete($id): void
    {
        $model = new ListeDonneur($this->db);

        // le donneur existe-t-il ? sinon 404
        if (!$model->getById((int) $id)) {
            $this->app->halt(404, 'Donneur not found');
            return;
        }else {
            $this->app->render('donneurs/ConfirmationDelete', ['donneurs' => $donneurs]);
        }

    }





