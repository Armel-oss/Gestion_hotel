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