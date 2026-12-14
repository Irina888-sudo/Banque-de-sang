<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\Authentification;
use flight\database\SimplePdo;
use flight\Engine;

class InscriptionController
{
    public function __construct(
        private Engine $app,
        private SimplePdo $db
    ) {}

    public function inscription(): void
    {
        $this->app->render('Authentification/Inscription', [
            'erreurs' => [],
            'ancien' => [],
        ]);
    }

    // Validation serveur : les attributs HTML ne remplacent jamais ce contrôle.
    public function enregistrer(): void
    {
        $data = $this->app->request()->data;
        $email = mb_strtolower(trim((string) ($data->email ?? '')));
        $motDePasse = (string) ($data->mot_de_passe ?? '');
        $confirmation = (string) ($data->confirmation ?? '');
        $erreurs = [];

        if ($email === '') {
            $erreurs['email'] = "L'email est obligatoire.";
        } elseif (strlen($email) > 254) {
            $erreurs['email'] = "L'email ne doit pas dépasser 254 caractères.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "Le format de l'email est invalide.";
        }

        if ($motDePasse === '') {
            $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        } elseif (mb_strlen($motDePasse) < 8) {
            $erreurs['mot_de_passe'] = 'Minimum 8 caractères.';
        } elseif (strlen($motDePasse) > 72) {
            // bcrypt ne prend en compte que les 72 premiers octets.
            $erreurs['mot_de_passe'] = 'Maximum 72 octets.';
        }

        if ($confirmation === '') {
            $erreurs['confirmation'] = 'Veuillez confirmer le mot de passe.';
        } elseif ($confirmation !== $motDePasse) {
            $erreurs['confirmation'] = 'Les mots de passe ne correspondent pas.';
        }

        $model = new Authentification($this->db);
        if (!isset($erreurs['email']) && $model->emailExiste($email)) {
            $erreurs['email'] = 'Un compte existe déjà avec cet email.';
        }

        if ($erreurs !== []) {
            $this->app->render('Authentification/Inscription', [
                'erreurs' => $erreurs,
                'ancien' => ['email' => $email], // Ne jamais réafficher un mot de passe.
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
            'ancien' => [],
        ]);
    }

    public function authentifier(): void
    {
        $data = $this->app->request()->data;
        $email = mb_strtolower(trim((string) ($data->email ?? '')));
        $motDePasse = (string) ($data->mot_de_passe ?? '');
        $erreurs = [];

        if ($email === '') {
            $erreurs['email'] = "L'email est obligatoire.";
        } elseif (strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs['email'] = "Le format de l'email est invalide.";
        }

        if ($motDePasse === '') {
            $erreurs['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        }

        if ($erreurs !== []) {
            $this->app->render('Authentification/Connexion', [
                'erreurs' => $erreurs,
                'ancien' => ['email' => $email],
            ]);
            return;
        }

        $utilisateur = (new Authentification($this->db))->verifyConnexion($email, $motDePasse);
        if ($utilisateur === null) {
            $this->app->render('Authentification/Connexion', [
                'erreurs' => ['connexion' => 'Email ou mot de passe incorrect.'],
                'ancien' => ['email' => $email],
            ]);
            return;
        }

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_regenerate_id(true);
        $_SESSION['utilisateur'] = [
            'id' => (int) $utilisateur['id'],
            'email' => $utilisateur['email'],
            'role' => $utilisateur['role'],
        ];

        $this->app->redirect('/');
    }
}
