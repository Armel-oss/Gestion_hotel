CREATE TABLE historique_statuts_reservation (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reservation_id INTEGER NOT NULL,
    ancien_statut TEXT,
    nouveau_statut TEXT NOT NULL,
    utilisateur_id INTEGER,
    date_changement TEXT DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (reservation_id)
        REFERENCES reservations(id),

    FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateurs(id)
);