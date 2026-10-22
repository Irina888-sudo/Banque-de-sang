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



