<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class Authentification
{
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

   
    public function emailExiste(string $email): bool
    {
       
        $stmt = $this->db->prepare(
            "SELECT 1 FROM utilisateurs WHERE email = :email LIMIT 1"
        );
        $stmt->execute(['email' => $email]);
        return $stmt->fetchColumn() !== false;
    }

    public function insertUser(string $email, string $motDePasse): int
    {
        $stmt = $this->db->prepare(
            "INSERT INTO utilisateurs (email, mot_de_passe, role)
             VALUES (:email, :mot_de_passe, :role)"
        );
        $stmt->execute([
            'email' => $email,
            'mot_de_passe' => password_hash($motDePasse, PASSWORD_DEFAULT),
            'role' => 'utilisateur',
        ]);

        return (int) $this->db->lastInsertId();
    }

    
public function verifyConnexion(string $email, string $motDePasse): ?array
{
    $stmt = $this->db->prepare(
        "SELECT id, email, mot_de_passe, role
         FROM utilisateurs
         WHERE email = :email AND deleted_at IS NULL   
         LIMIT 1"
    );
    $stmt->execute(['email' => $email]);
    $utilisateur = $stmt->fetch(\PDO::FETCH_ASSOC);

    
    if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        return null;
    }

    unset($utilisateur['mot_de_passe']);   
    return $utilisateur;                   
}


    
}