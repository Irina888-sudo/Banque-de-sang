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
        $this->app->render('404');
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

    // (1) lire + nettoyer
    $donneur = [
        'nom' => trim((string) $data->nom),
        'prenom' => trim((string) $data->prenom),
        'date_naissance' => trim((string) $data->date_naissance),
        'groupe_sanguin_id' => (int) $data->groupe_sanguin_id,
    ];

    $model = new ListeDonneur($this->db);
    $groupes = $model->getGroupes();

    // Le premier don est facultatif, mais ses deux champs doivent être remplis ensemble.
    $dateDon = trim((string) ($data->date_don ?? ''));
    $quantiteDon = trim((string) ($data->quantite_ml ?? ''));
    $statutDon = trim((string) ($data->statut ?? 'en_attente'));

    // (2) valider les champs du donneur et du don facultatif
    $erreurs = $this->valider($donneur, $groupes);
    if (($dateDon === '') !== ($quantiteDon === '')) {
        $erreurs['date_don'] = 'Pour ajouter le premier don, indiquez la date et la quantité.';
    }
    if ($dateDon !== '' && !$this->dateValide($dateDon)) {
        $erreurs['date_don'] = 'Saisissez une date de don valide.';
    } elseif ($dateDon !== '' && $dateDon > date('Y-m-d')) {
        $erreurs['date_don'] = 'La date du don ne peut pas être dans le futur.';
    }
    if ($quantiteDon !== '' && (!ctype_digit($quantiteDon) || (int) $quantiteDon < 1)) {
        $erreurs['quantite_ml'] = 'La quantité doit être un entier supérieur à zéro.';
    }
    if (!in_array($statutDon, ['en_attente', 'valide', 'rejete'], true)) {
        $erreurs['statut'] = 'Choisissez un statut valide.';
    }

    // (3) erreurs : on renvoie le formulaire. PAS de 'donneur' : sinon "edition" se déclenche.
    if ($erreurs !== []) {
        $this->app->render('donneurs/Formulaire', [
            'erreurs' => $erreurs,
            'ancien'  => $donneur + ['date_don' => $dateDon, 'quantite_ml' => $quantiteDon, 'statut' => $statutDon],
            'groupes' => $groupes,
        ]);
        return;
    }

    // don optionnel : seulement si date ET quantité remplies
    $don = null;
    if ($dateDon !== '' && $quantiteDon !== '') {
        $don = [
            'date_don' => $dateDon,
            'quantite_ml' => (int) $quantiteDon,
            'statut' => $statutDon,
        ];
    }

    // (4) tout va bien : le model fait le SQL
    try {
        $id = $model->creer($donneur, $don);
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
        $this->app->render('404');
        return;
    }

    $this->app->render('donneurs/Formulaire', [
        'donneur' => $donneur,
        'groupes' => $model->getGroupes(),   
    ]);
    }

    public function update($id): void
{
    $model = new ListeDonneur($this->db);
    $existant = $model->getById((int) $id);

    if (!$existant) {
        $this->app->halt(404, 'Donneur not found');
        return;
    }

    $data = $this->app->request()->data;
    $donneur = [
        'nom' => trim((string) $data->nom),
        'prenom' => trim((string) $data->prenom),
        'date_naissance' => trim((string) $data->date_naissance),
        'groupe_sanguin_id' => (int) $data->groupe_sanguin_id,
    ];

    $groupes = $model->getGroupes();
    $erreurs = $this->valider($donneur, $groupes);       // même méthode

    if ($erreurs !== []) {
        $this->app->render('donneurs/Formulaire', [
            'donneur' => $existant,    // ici OUI : le formulaire a besoin de l'id
            'ancien'  => $donneur,     // ce qui vient d'être tapé
            'erreurs' => $erreurs,
            'groupes' => $groupes,
        ]);
        return;
    }

    $model->update((int) $id, $donneur);
    $this->app->redirect('/donneurs/' . (int) $id);
}


    public function predelete($id): void                 
{
    $model = new ListeDonneur($this->db);
    $donneur = $model->getById((int) $id);          

    // le donneur existe-t-il ? sinon 404
    if (!$donneur) {
        $this->app->render('404');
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
        $this->app->render('404');
        return;
    }
    $model->supprimer((int) $id);
    $this->app->redirect('/listeDonneurs');
}


private function dateValide(string $date): bool
{
    if (!preg_match('/^(\\d{4})-(\\d{2})-(\\d{2})$/', $date, $m)) return false;
    return checkdate((int) $m[2], (int) $m[3], (int) $m[1]);
}

private function valider(array $d, array $groupes): array
{
    $erreurs = [];

    if ($d['nom'] === '') {
        $erreurs['nom'] = 'Le nom est obligatoire.';
    } elseif (mb_strlen($d['nom']) > 100) {
        $erreurs['nom'] = 'Le nom est trop long (100 lettres maximum).';
    }

    if ($d['prenom'] === '') {
        $erreurs['prenom'] = 'Le prénom est obligatoire.';
    } elseif (mb_strlen($d['prenom']) > 100) {
        $erreurs['prenom'] = 'Le prénom est trop long (100 lettres maximum).';
    }

    // date : format, existence, pas dans le futur
    if ($d['date_naissance'] === '') {
        $erreurs['date_naissance'] = 'La date de naissance est obligatoire.';
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d['date_naissance'])) {
        $erreurs['date_naissance'] = 'Format attendu : AAAA-MM-JJ.';
    } else {
        [$annee, $mois, $jour] = explode('-', $d['date_naissance']);
        if (!checkdate((int) $mois, (int) $jour, (int) $annee)) {   // MOIS, JOUR, ANNÉE
            $erreurs['date_naissance'] = 'Cette date n\'existe pas.';
        } elseif ($d['date_naissance'] > date('Y-m-d')) {
            $erreurs['date_naissance'] = 'La date ne peut pas être dans le futur.';
        }
    }

    // groupe : doit exister dans la base
    $ids = array_map('intval', array_column($groupes, 'id'));
    if (!in_array($d['groupe_sanguin_id'], $ids, true)) {
        $erreurs['groupe_sanguin_id'] = 'Choisis un groupe sanguin valide.';
    }

    return $erreurs;   // vide = tout va bien
}
}