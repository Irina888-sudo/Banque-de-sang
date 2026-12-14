
PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

-- 1. Liste des hôpitaux réels
CREATE TEMP TABLE test_hopitaux (
    nom TEXT PRIMARY KEY,
    localisation TEXT NOT NULL
);

INSERT INTO test_hopitaux VALUES
('CHU Joseph Ravoahangy Andrianavalona', 'Antananarivo'),
('CHU Joseph Raseta Befelatanana', 'Antananarivo'),
('CHU Andohatapenaka', 'Antananarivo'),
('CHU Anosiala', 'Ambohidratrimo'),
('CHU Tambohobe', 'Fianarantsoa'),
('CHU Andrainjato', 'Fianarantsoa'),
('CHU Mahavoky', 'Mahajanga'),
('CHU PZaGa Androva', 'Mahajanga'),
('CHU Analankininina', 'Toamasina'),
('CHU Place Kabary', 'Antsiranana');

-- Insérer uniquement les hôpitaux absents
INSERT INTO hopitaux (nom, localisation, created_at)
SELECT t.nom, t.localisation, 'TEST_DATA_20261209'
FROM test_hopitaux t
WHERE NOT EXISTS (
    SELECT 1
    FROM hopitaux h
    WHERE h.nom = t.nom
      AND h.deleted_at IS NULL
);

-- 2. Générer 1000 demandes
WITH RECURSIVE numeros(n) AS (
    SELECT 1
    UNION ALL
    SELECT n + 1 FROM numeros WHERE n < 1000
),
hopitaux_classes AS (
    SELECT
        t.nom,
        MIN(h.id) AS id,
        ROW_NUMBER() OVER (ORDER BY t.nom) AS numero
    FROM test_hopitaux t
    JOIN hopitaux h
        ON h.nom = t.nom
       AND h.deleted_at IS NULL
    GROUP BY t.nom
)
INSERT INTO demandes (
    hopital_id,
    date_demande,
    statut,
    created_at
)
SELECT
    h.id,
    date('2026-01-01', '+' || ((n - 1) % 90) || ' days'),
    CASE
        WHEN n % 10 = 0 THEN 'annulee'
        WHEN n % 10 IN (1, 2) THEN 'en_attente'
        WHEN n % 10 IN (3, 4) THEN 'validee'
        ELSE 'livree'
    END,
    'TEST_DATA_20261209'
FROM numeros
JOIN hopitaux_classes h
    ON h.numero = ((n - 1) % 10) + 1;

-- 3. Générer 2 lignes par demande
WITH demandes_classees AS (
    SELECT
        id,
        ROW_NUMBER() OVER (ORDER BY id) AS n
    FROM demandes
    WHERE created_at = 'TEST_DATA_20261209'
)
INSERT INTO lignes_demande (
    demande_id,
    groupe_sanguin_id,
    quantite_ml,
    cout_unitaire,
    cout_estimatif,
    created_at
)
SELECT
    d.id,
    g.id,
    CASE WHEN d.n % 5 = 0 THEN 900 ELSE 450 END,
    g.tarif_unitaire,
    (CASE WHEN d.n % 5 = 0 THEN 900 ELSE 450 END)
        * g.tarif_unitaire,
    'TEST_DATA_20261209'
FROM demandes_classees d
JOIN groupes_sanguins g
    ON g.libelle = CASE (d.n - 1) % 4
        WHEN 0 THEN 'O+'
        WHEN 1 THEN 'A+'
        WHEN 2 THEN 'B+'
        ELSE 'AB-'
    END
   AND g.deleted_at IS NULL

UNION ALL

SELECT
    d.id,
    g.id,
    CASE WHEN d.n % 5 = 0 THEN 900 ELSE 450 END,
    g.tarif_unitaire,
    (CASE WHEN d.n % 5 = 0 THEN 900 ELSE 450 END)
        * g.tarif_unitaire,
    'TEST_DATA_20261209'
FROM demandes_classees d
JOIN groupes_sanguins g
    ON g.libelle = CASE (d.n - 1) % 4
        WHEN 0 THEN 'A+'
        WHEN 1 THEN 'B+'
        WHEN 2 THEN 'AB-'
        ELSE 'O+'
    END
   AND g.deleted_at IS NULL;

COMMIT;
