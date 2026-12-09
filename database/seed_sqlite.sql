-- seed.sql
-- Donnees fictives de demonstration. Executer apres schema.sql.
PRAGMA foreign_keys = ON;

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

INSERT INTO demandes (hopital_id, groupe_sanguin_id, quantite, date_demande, statut) VALUES
(1, (SELECT id FROM groupes_sanguins WHERE libelle = 'O+'), 2, '2026-12-03', 'en_attente'),
(2, (SELECT id FROM groupes_sanguins WHERE libelle = 'A+'), 1, '2026-12-04', 'validee'),
(3, (SELECT id FROM groupes_sanguins WHERE libelle = 'B+'), 2, '2026-12-05', 'refusee');


INSERT INTO utilisateurs (email, mot_de_passe, role) VALUES
('admin@gmail.com', '$2y$10$3w3S7CmrlaClXgrd7AqhxeNHOKzjhztJeFoMUTwn/TuEtj/8PC7VK', 'admin'),
('user@gmail.com', '$2y$10$ziBCZzBeBFOqAKuomHi44.5mQIrF76RlknKFEQvuu6BQX/ThXMogm', 'utilisateur');
('manager@gmail.com', '$2y$10$COURWoybHQ5M.D3GCM2ZsOd2TDcYIIz6ycLlCQ/4Bryu1QeAccyv.', 'gestionnaire');
