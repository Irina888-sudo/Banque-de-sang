ALTER TABLE plat ADD COLUMN description VARCHAR(255);
ALTER TABLE plat ADD COLUMN disponible BOOLEAN NOT NULL DEFAULT TRUE;
ALTER TABLE plat ADD CONSTRAINT prix CHECK (prix>0);
ALTER TABLE plat ADD CONSTRAINT nom UNIQUE (nom);




CREATE TABLE plat_du_jour (
    id            SERIAL PRIMARY KEY,
    date_jour     TIMESTAMP(0) NOT NULL DEFAULT now(),
    id_plat       INTEGER NOT NULL
);

    
1/
2/

### 1.2 Données de test


### 1.3 Le modèle `PlatModel`
protected $allowedFields = ['nom', 'prix', 'id_categorie', 'description', 'disponible'];

protected array $casts = [
        'id'           => 'int',
        'prix'         => 'int',
        'id_categorie' => 'int',
        'disponible'   => 'boolean',
    ];

### 1.4 Filtrer les plats disponibles
 public function index()
    {
        $idCategorie = $this->request->getGet('categorie');
        $Disponible = $this->request->get('disponible');

        return $this->respond($this->plats->listerAvecCategorie(
            $idCategorie !== null ? (int) $idCategorie : null, $Disponible
        ));
    }


### 1.5 Le plat du jour
Creation PlatDuJourModel.php 
public function trouverPlatDuJour(): ?array
{
    // 1. On joint pour avoir le nom du produit
    $this->select('plat_du_jour.*, plat.nom')
        ->join('plat', 'plat.id = plat_du_jour.id_plat')
        ->where('date_jour', date('Y-m-d'))
        ->orderBy('date_jour', 'DESC');
    
    // 3. On renvoie la première ligne (ou null)
    return $this->first(); 
}





