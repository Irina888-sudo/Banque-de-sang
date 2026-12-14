<?php

declare(strict_types=1);

namespace App\Controller;
use flight\database\SimplePdo;
use flight\Engine;
use App\Model\Authentification;  

use flight\Session;

class InscriptionController
{
    private $app;
    private $db;
    private Session $session;

    public function __construct(Engine $app, Session $session, SimplePdo $db)
    {
        $this->app = $app;
        $this->session = $session;
        $this->db = $db;

    }

    public function inscription(): void
    {
     
        $this->app->render('Authentification/Inscription', [
            'erreurs' => [],
            'ancien'  => [],
        ]);
    }

    public function enregistrer(): void
{
    $data = $this->app->request()->data;

    $email = mb_strtolower(trim((string) $data-> email));
    $motDePasse = (string) $data->mot_de_passe;
    $confirmation= (string) $data->confirmation;

    $model = new Authentification(this->db);

    $erreurs = [];

    if ($email === ''){
        $erreurs['email'] = 'L\'email est obligatoire.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = 'Cet email n\'a pas un format valide.';
        } elseif ($model->emailExiste($email)) {
            $erreurs['email'] = 'Un compte existe déjà avec cet email.';
        
        }
    if (mb_strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = 'Le mot de passe doit faire au moins 8 caractères.';
        } elseif (strlen($motDePasse) > 72) {
            // bcrypt ignore ce qui dépasse 72 octets
            $erreurs['mot_de_passe'] = 'Le mot de passe est trop long (72 maximum).';
        }

        if ($confirmation !== $motDePasse) {
            $erreurs['confirmation'] = 'La confirmation ne correspond pas.';
        }


        if ($erreurs !== []) {
            $this->app->render('Authentification/Inscription', [
                'erreurs' => $erreurs,
                'ancien'  => ['email' => $email],        // jamais le mot de passe
            ]);
            return;
        }

        
        $model->insertUser($email, $motDePasse);

        
        $this->app->redirect('/connexion');
    }


    public function connexion(): void
    {
        $this->app->render('Authentification/Connexion', [
            'erreurs' => [],
            'ancien'  => [],
        ]);
    }

    public function authentifier(): void
{
    $data = $this->app->request()->data;

    
    $email = mb_strtolower(trim((string) $data->email));
    $motDePasse = (string) $data->mot_de_passe;          

    $model = new Authentification($this->db);           
    $utilisateur = $model->verifyConnexion($email, $motDePasse);   

    if ($utilisateur === null) {
        $this->app->render('Authentification/Connexion', [
            'erreurs' => ['connexion' => 'Email ou mot de passe incorrect.'],   // message flou
            'ancien'  => ['email' => $email],                                   // jamais le mot de passe
        ]);
        return;
    }

    $this->session->regenerate(true);

    $this->session->set('utilisateur', [
        'id' => (int) $utilisateur['id'],
        'email' => $utilisateur['email'],
        'role' => $utilisateur['role'],
    ]);

    
    $this->app->redirect('/');
}

public function deconnexion(): void
{
    $this->session->clear();
    $this->session->destroy($this->session->id());

    $this->app->redirect('/');
}

}

    
