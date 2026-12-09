
-- seed.sql
-- Données fictives de démonstration.
-- Exécuter après schema_sqlite.sql.

PRAGMA foreign_keys = ON;

-- Tarifs administratifs fictifs par ml (valeurs de démonstration).
UPDATE groupes_sanguins SET tarif_unitaire = 10 WHERE libelle = 'O+';
UPDATE groupes_sanguins SET tarif_unitaire = 12 WHERE libelle = 'A+';
UPDATE groupes_sanguins SET tarif_unitaire = 11 WHERE libelle = 'B+';
UPDATE groupes_sanguins SET tarif_unitaire = 15 WHERE libelle = 'AB-';

INSERT INTO donneurs (nom, prenom, date_naissance, groupe_sanguin_id) VALUES
('Rakoto', 'Jean', '1998-04-12', (SELECT id FROM groupes_sanguins WHERE libelle = 'O+')),
('Rasoanaivo', 'Miora', '2001-09-23', (SELECT id FROM groupes_sanguins WHERE libelle = 'A+')),
('Andria', 'Hery', '1995-01-08', (SELECT id FROM groupes_sanguins WHERE libelle = 'B+')),
('Randria', 'Soa', '1999-06-17', (SELECT id FROM groupes_sanguins WHERE libelle = 'AB-'));

INSERT INTO dons (donneur_id, date_don, quantite_ml, statut) VALUES
(1, '2026-11-20', 450, 'valide'),
(2, '2026-11-25', 450, 'en_attente'),
(3, '2026-11-28', 450, 'rejete'),
(4, '2026-12-02', 450, 'valide');

INSERT INTO hopitaux (nom, localisation) VALUES
('Centre Hospitalier A', 'Antananarivo'),
('Hopital B', 'Antsirabe'),
('Clinique C', 'Toamasina');

-- Demandes (sans groupe sanguin ni quantité).
INSERT INTO demandes (hopital_id, date_demande, statut) VALUES
(1, '2026-12-03', 'en_attente'),
(2, '2026-12-04', 'validee'),
(3, '2026-12-05', 'annulee');

-- Lignes des demandes.
-- Le coût unitaire est copié depuis le tarif du groupe.
-- Le coût estimatif = quantité demandée × coût unitaire.

INSERT INTO lignes_demande (
    demande_id, groupe_sanguin_id, quantite_ml,
    cout_unitaire, cout_estimatif
)
SELECT
    d.id,
    g.id,
    450,
    g.tarif_unitaire,
    450 * g.tarif_unitaire
FROM demandes d
JOIN groupes_sanguins g ON g.libelle = 'O+'
WHERE d.hopital_id = 1;

INSERT INTO lignes_demande (
    demande_id, groupe_sanguin_id, quantite_ml,
    cout_unitaire, cout_estimatif
)
SELECT
    d.id,
    g.id,
    300,
    g.tarif_unitaire,
    300 * g.tarif_unitaire
FROM demandes d
JOIN groupes_sanguins g ON g.libelle = 'A+'
WHERE d.hopital_id = 1;

INSERT INTO lignes_demande (
    demande_id, groupe_sanguin_id, quantite_ml,
    cout_unitaire, cout_estimatif
)
SELECT
    d.id,
    g.id,
    450,
    g.tarif_unitaire,
    450 * g.tarif_unitaire
FROM demandes d
JOIN groupes_sanguins g ON g.libelle = 'A+'
WHERE d.hopital_id = 2;

INSERT INTO lignes_demande (
    demande_id, groupe_sanguin_id, quantite_ml,
    cout_unitaire, cout_estimatif
)
SELECT
    d.id,
    g.id,
    450,
    g.tarif_unitaire,
    450 * g.tarif_unitaire
FROM demandes d
JOIN groupes_sanguins g ON g.libelle = 'B+'
WHERE d.hopital_id = 3;
