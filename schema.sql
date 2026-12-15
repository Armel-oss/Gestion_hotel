-- Schéma SQLite utilisé par l'application de gestion de l'hôtel.
-- Importer ce fichier dans une base vide avant data.sql.

PRAGMA foreign_keys = ON;

CREATE TABLE roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

CREATE TABLE utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    mot_de_passe_hash TEXT NOT NULL,
    role_id INTEGER NOT NULL REFERENCES roles(id),
    cree_le TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE parametres (
    utilisateur_id INTEGER PRIMARY KEY REFERENCES utilisateurs(id) ON DELETE CASCADE,
    langue TEXT DEFAULT 'fr',
    theme TEXT DEFAULT 'clair'
);

CREATE TABLE types_chambre (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL,
    capacite INTEGER NOT NULL
);

CREATE TABLE chambres (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero TEXT NOT NULL UNIQUE,
    type_id INTEGER NOT NULL REFERENCES types_chambre(id),
    prix REAL NOT NULL CHECK (prix >= 0),
    statut TEXT NOT NULL DEFAULT 'disponible'
        CHECK (statut IN ('disponible', 'occupee', 'maintenance')),
    supprime_le TEXT DEFAULT NULL
);

CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    telephone TEXT,
    email TEXT,
    supprime_le TEXT DEFAULT NULL,
    utilisateur_id INTEGER REFERENCES utilisateurs(id)
);

CREATE TABLE reservations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL REFERENCES clients(id),
    chambre_id INTEGER NOT NULL REFERENCES chambres(id),
    date_arrivee TEXT NOT NULL,
    date_depart TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'confirmee'
        CHECK (statut IN ('confirmee', 'annulee', 'terminee')),
    supprime_le TEXT DEFAULT NULL,
    CHECK (date_depart > date_arrivee)
);

CREATE TABLE paiements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reservation_id INTEGER NOT NULL REFERENCES reservations(id) ON DELETE CASCADE,
    montant REAL NOT NULL CHECK (montant > 0),
    date_paiement TEXT DEFAULT CURRENT_TIMESTAMP,
    mode TEXT
);


CREATE TABLE audit_log (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER,
    action TEXT NOT NULL,
    entite TEXT,
    entite_id INTEGER,
    details TEXT,
    date_action TEXT DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id)
);

CREATE TABLE jetons_reinitialisation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER NOT NULL
        REFERENCES utilisateurs(id) ON DELETE CASCADE,
    jeton_hash TEXT NOT NULL UNIQUE,
    expire_le TEXT NOT NULL,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE INDEX idx_jetons_reinitialisation_hash
    ON jetons_reinitialisation(jeton_hash);


CREATE UNIQUE INDEX idx_clients_utilisateur_id
    ON clients(utilisateur_id)
    WHERE utilisateur_id IS NOT NULL;

CREATE INDEX idx_resa_chambre_dates
    ON reservations(chambre_id, date_arrivee, date_depart);
