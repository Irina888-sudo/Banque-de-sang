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



        $router->get('/donneurs/@id:[0-9]+/modifier', [DonneurController::class, 'modifier']); 


public function modifier($id): void
    {
        $model = new ListeDonneur($this->db);
        $donneur = $model->getById((int) $id);

        if (!$donneur) {
            $this->app->halt(404, 'Donneur not found');
            return;
        }

        $this->app->render('donneurs/Formulaire', [
            'donneur' => $donneur,
            'groupes' => $model->update(),
            'edition' => true,
        ]);
    }

  public function update(int $id, array $donneur): bool {
    $stmt = $this->db->prepare(
        "UPDATE donneurs
         SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance, groupe_sanguin_id = :groupe_sanguin_id
         WHERE id = :id"
    );
    $donneur['id'] = $id; 
    return $stmt->execute($donneur);
}  

public function update(int $id, array $donneur): bool {
    $stmt = $this->db->prepare(
        "UPDATE donneurs
         SET nom = :nom, prenom = :prenom, date_naissance = :date_naissance, groupe_sanguin_id = :groupe_sanguin_id
         WHERE id = :id"
    );
    $donneur['id'] = $id; 
    $stmt->execute($donneur);
    $donneurId = (int) $this->db->$id;
    if ($don !== null) {
            $stmtDon = $this->db->prepare(
                "UPDATE dons (donneur_id, date_don, quantite_ml, statut)
                 SET donneur_id = :donneur_id, date_don = :date_don, quantite_ml = :quantite_ml, statut = :statut
                 WHERE donneur_id = :donneur_id"
            );
            $don['donneur_id'] = $donneurId;   // on lie le don au donneur
            $stmtDon->execute($don);
        }

    return true;
}





