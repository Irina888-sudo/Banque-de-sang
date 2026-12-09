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
}