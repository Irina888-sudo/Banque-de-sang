I- Liste 
    1- Controller [X]
    2- Model 
    3- View


j'ai creer DetailDonneur.twig


        <td><a href="/donneurs/{{ d.id }}">Voir détails</a></td>

 $router->get('/donneurs/@id:[0-9]+', [ListeDonneurController::class, 'find']);


 public function find($id): void
    {
        $model = new ListeDonneur($this->db);
        $donneur = $model->getById((int) $id);

        if (!$donneur) {
            $this->app->halt(404, 'Donneur not found');
            return;
        }

        $this->app->render('DetailDonneur', ['don' => $donneur]);
    }



    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM don dn
             JOIN donneurs d  ON d.id = dn.donneur_id
             WHERE d.id = :id"
        );
        $stmt->execute(['id' => $id]);
        $donneur = $stmt->fetch(\PDO::FETCH_ASSOC); // \PDO avec backslash

        return $donneur ?: null;
    }