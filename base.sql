-- GESTION HOTEL --
PRAGMA foreign_keys = ON;

CREATE TABLE roles (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL UNIQUE          -- admin, receptionniste, client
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
  libelle TEXT NOT NULL,            -- simple, double, suite
  capacite INTEGER NOT NULL
);

CREATE TABLE chambres (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  numero TEXT NOT NULL UNIQUE,
  type_id INTEGER NOT NULL REFERENCES types_chambre(id),
  prix REAL NOT NULL CHECK (prix >= 0),
  statut TEXT NOT NULL DEFAULT 'disponible'
    CHECK (statut IN ('disponible','occupee','maintenance')),
  supprime_le TEXT DEFAULT NULL
);

CREATE TABLE clients (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  utilisateur_id INTEGER UNIQUE REFERENCES utilisateurs(id),
  nom TEXT NOT NULL,
  telephone TEXT,
  email TEXT,
  supprime_le TEXT DEFAULT NULL
);

CREATE TABLE reservations (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  client_id INTEGER NOT NULL REFERENCES clients(id),
  chambre_id INTEGER NOT NULL REFERENCES chambres(id),
  date_arrivee TEXT NOT NULL,       -- format YYYY-MM-DD
  date_depart TEXT NOT NULL,
  statut TEXT NOT NULL DEFAULT 'confirmee'
    CHECK (statut IN ('confirmee','annulee','terminee')),
  supprime_le TEXT DEFAULT NULL,
  CHECK (date_depart > date_arrivee)
);

CREATE TABLE paiements (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  reservation_id INTEGER NOT NULL REFERENCES reservations(id) ON DELETE CASCADE,
  montant REAL NOT NULL CHECK (montant > 0),
  date_paiement TEXT DEFAULT CURRENT_TIMESTAMP,
  mode TEXT                         -- espèces, carte, mobile money
);

CREATE INDEX idx_resa_chambre_dates ON reservations(chambre_id, date_arrivee, date_depart);
