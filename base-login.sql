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

