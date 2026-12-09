-- schema.sql
-- SQLite 3
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS groupes_sanguins (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE CHECK (libelle IN ('A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-')),
    tarif_unitaire REAL NOT NULL DEFAULT 0 CHECK (tarif_unitaire >= 0),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email TEXT NOT NULL UNIQUE COLLATE NOCASE,
    mot_de_passe TEXT NOT NULL,          
    role TEXT NOT NULL DEFAULT 'utilisateur'
        CHECK (role IN ('utilisateur', 'gestionnaire', 'admin')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,   
    deleted_at TEXT DEFAULT NULL                          
);

CREATE TABLE IF NOT EXISTS donneurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    prenom TEXT NOT NULL,
    date_naissance TEXT NOT NULL,
    groupe_sanguin_id INTEGER NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT DEFAULT NULL,
    FOREIGN KEY (groupe_sanguin_id) REFERENCES groupes_sanguins(id)
);

CREATE TABLE IF NOT EXISTS dons (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    donneur_id INTEGER NOT NULL,
    date_don TEXT NOT NULL,
    quantite_ml INTEGER NOT NULL CHECK (quantite_ml > 0),
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN ('en_attente', 'valide', 'rejete')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT DEFAULT NULL,
    FOREIGN KEY (donneur_id) REFERENCES donneurs(id)
);

CREATE TABLE IF NOT EXISTS hopitaux (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    localisation TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS demandes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    hopital_id INTEGER NOT NULL,
    date_demande TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'en_attente'
        CHECK (statut IN ('en_attente', 'validee', 'livree', 'annulee')),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT DEFAULT NULL,
    FOREIGN KEY (hopital_id) REFERENCES hopitaux(id)
);

CREATE TABLE IF NOT EXISTS lignes_demande (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    demande_id INTEGER NOT NULL,
    groupe_sanguin_id INTEGER NOT NULL,
    quantite_ml INTEGER NOT NULL CHECK (quantite_ml > 0),
    cout_unitaire REAL NOT NULL CHECK (cout_unitaire >= 0),
    cout_estimatif REAL NOT NULL CHECK (cout_estimatif >= 0),
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    deleted_at TEXT DEFAULT NULL,

    FOREIGN KEY (demande_id) REFERENCES demandes(id),
    FOREIGN KEY (groupe_sanguin_id) REFERENCES groupes_sanguins(id)
);

-- Mise à jour automatique de updated_at à chaque modification.
CREATE TRIGGER IF NOT EXISTS trg_groupes_sanguins_updated
AFTER UPDATE ON groupes_sanguins
FOR EACH ROW BEGIN
    UPDATE groupes_sanguins SET updated_at = CURRENT_TIMESTAMP WHERE id = OLD.id;
END;

CREATE TRIGGER IF NOT EXISTS trg_donneurs_updated
AFTER UPDATE ON donneurs
FOR EACH ROW BEGIN
    UPDATE donneurs SET updated_at = CURRENT_TIMESTAMP WHERE id = OLD.id;
END;

CREATE TRIGGER IF NOT EXISTS trg_dons_updated
AFTER UPDATE ON dons
FOR EACH ROW BEGIN
    UPDATE dons SET updated_at = CURRENT_TIMESTAMP WHERE id = OLD.id;
END;

CREATE TRIGGER IF NOT EXISTS trg_hopitaux_updated
AFTER UPDATE ON hopitaux
FOR EACH ROW BEGIN
    UPDATE hopitaux SET updated_at = CURRENT_TIMESTAMP WHERE id = OLD.id;
END;

CREATE TRIGGER IF NOT EXISTS trg_demandes_updated
AFTER UPDATE ON demandes
FOR EACH ROW BEGIN
    UPDATE demandes SET updated_at = CURRENT_TIMESTAMP WHERE id = OLD.id;
END;

CREATE TRIGGER IF NOT EXISTS trg_lignes_demande_updated
AFTER UPDATE ON lignes_demande
FOR EACH ROW BEGIN
    UPDATE lignes_demande
    SET updated_at = CURRENT_TIMESTAMP
    WHERE id = OLD.id;
END;

INSERT OR IGNORE INTO groupes_sanguins (libelle) VALUES
('A+'), ('A-'), ('B+'), ('B-'), ('AB+'), ('AB-'), ('O+'), ('O-');
