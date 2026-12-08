<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\ListeDonneur;
use flight\database\SimplePdo;
use flight\Engine;

class DonneurController
{
    private $app;
    private $db;

    public function __construct(Engine $app, SimplePdo $db)
    {
        $this->app = $app;
        $this->db = $db;
    }

    
public function ListeDonneur(): void
{
    $model = new ListeDonneur($this->db);

    // 1. Nombre de donneurs par page
    $limit = 10;

    // 2. Récupérer le numéro de page
    $page = max(1, (int) ($_GET['page'] ?? 1));

    // 3. Compter tous les donneurs
    $totalDonneurs = $model->countAll();

    // 4. Calculer le nombre total de pages
    $totalPages = (int) ceil($totalDonneurs / $limit);

    // 5. Éviter de dépasser la dernière page
    $page = min($page, max(1, $totalPages));

    // 6. Calculer OFFSET
    $offset = ($page - 1) * $limit;

    // 7. Récupérer les donneurs de cette page
    $donneurs = $model->getAll($limit, $offset);

    // 8. Envoyer les données à Twig
    $this->app->render('donneurs/ListDonneurs', [
        'donneurs' => $donneurs,
        'page' => $page,
        'totalPages' => $totalPages
    ]);
}



    public function find($id): void
    {
    $model = new ListeDonneur($this->db);
    $donneur = $model->getById((int) $id);

    if (!$donneur) {
        $this->app->halt(404, 'Donneur not found');
        return;
    }

    $dons = $model->getDons((int) $id);

    $this->app->render('donneurs/DetailDonneur', [
        'donneur' => $donneur,
        'dons'    => $dons,
    ]);
    }

    public function create(): void
{
    $data = $this->app->request()->data;

    $donneur = [
        'nom' => trim((string) $data->nom),
        'prenom' => trim((string) $data->prenom),
        'date_naissance' => trim((string) $data->date_naissance),
        'groupe_sanguin_id' => (int) $data->groupe_sanguin_id,
    ];

    // validation : métier du controller
    if ($donneur['nom'] === '' || $donneur['prenom'] === ''
        || $donneur['date_naissance'] === '' || $donneur['groupe_sanguin_id'] === 0) {
        $this->app->halt(400, 'Missing required fields');
        return;
    }

    // don optionnel : seulement si date ET quantité remplies
    $don = null;
    if (trim((string) $data->date_don) !== '' && (int) $data->quantite_ml > 0) {
        $don = [
            'date_don' => trim((string) $data->date_don),
            'quantite_ml' => (int) $data->quantite_ml,
            'statut' => trim((string) $data->statut) ?: 'en_attente',
        ];
    }

    try {
        $model = new ListeDonneur($this->db);
        $id = $model->creer($donneur, $don);   // ← plus aucun SQL ici
    } catch (\Throwable $e) {
        $this->app->halt(500, 'Erreur : ' . $e->getMessage());
        return;
    }

    $this->app->redirect('/donneurs/' . $id);
}

    public function creer(): void
    {
        $model = new ListeDonneur($this->db);
        $this->app->render('donneurs/Formulaire', [
            'groupes' => $model->getGroupes(),   
        ]);
    }

    public function modifier($id): void   //formuliare pre-remplie
    {
    $model = new ListeDonneur($this->db);
    $donneur = $model->getById((int) $id);

    if (!$donneur) {
        $this->app->halt(404, 'Donneur not found');
        return;
    }

    $this->app->render('donneurs/Formulaire', [
        'donneur' => $donneur,
        'groupes' => $model->getGroupes(),   
    ]);
    }

    public function update($id): void
    {
    $data = $this->app->request()->data;

    // les clés = EXACTEMENT les :noms du SQL du model (pas une de plus)
    $donneur = [
        'nom' => trim((string) $data->nom),
        'prenom' => trim((string) $data->prenom),
        'date_naissance' => trim((string) $data->date_naissance),
        'groupe_sanguin_id' => (int) $data->groupe_sanguin_id,
    ];

    if ($donneur['nom'] === '' || $donneur['prenom'] === ''
        || $donneur['date_naissance'] === '' || $donneur['groupe_sanguin_id'] === 0) {
        $this->app->halt(400, 'Missing required fields');
        return;
    }

    $model = new ListeDonneur($this->db);

    // le donneur existe-t-il ? sinon 404
    if (!$model->getById((int) $id)) {
        $this->app->halt(404, 'Donneur not found');
        return;
    }
    $model->update((int) $id, $donneur);          // ← aucun SQL ici
    $this->app->redirect('/donneurs/' . (int) $id);   // preuve : la fiche changée
    }



    public function predelete($id): void                 
{
    $model = new ListeDonneur($this->db);
    $donneur = $model->getById((int) $id);          

    // le donneur existe-t-il ? sinon 404
    if (!$donneur) {
        $this->app->halt(404, 'Donneur not found');
        return;
    }
   

    $this->app->render('donneurs/ConfirmationDelete', [
        'donneur' => $donneur,                       
    ]);
}

    public function supprimer($id): void
{
    $model = new ListeDonneur($this->db);
    // le donneur existe-t-il ? sinon 404   
    if (!$model->getById((int) $id)) {
        $this->app->halt(404, 'Donneur not found');
        return;
    }
    $model->supprimer((int) $id);
    $this->app->redirect('/listeDonneurs');
}
}