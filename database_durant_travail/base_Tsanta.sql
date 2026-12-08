PRAGMA foreign_keys = ON;

-- ==========================================
-- 1. ROLES
-- ==========================================

CREATE TABLE roles (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL UNIQUE
);

-- ==========================================
-- 2. UTILISATEURS
-- ==========================================

CREATE TABLE utilisateurs (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nom TEXT NOT NULL,
    email TEXT NOT NULL UNIQUE,
    telephone TEXT,
    mot_de_passe_hash TEXT NOT NULL,
    role_id INTEGER NOT NULL REFERENCES roles (id),
    email_verifie INTEGER DEFAULT 0 CHECK (email_verifie IN (0, 1)),
    cree_le TEXT DEFAULT CURRENT_TIMESTAMP,
    supprime_le TEXT
);

-- ==========================================
-- 3. PARAMETRES UTILISATEURS
-- ==========================================

CREATE TABLE parametres (
    utilisateur_id INTEGER PRIMARY KEY REFERENCES utilisateurs (id) ON DELETE CASCADE,
    langue TEXT DEFAULT 'fr',
    theme TEXT DEFAULT 'clair',
    notifications_actives INTEGER DEFAULT 1 CHECK (
        notifications_actives IN (0, 1)
    )
);

-- ==========================================
-- 4. TYPES DE CHAMBRES
-- ==========================================

CREATE TABLE types_chambre (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    libelle TEXT NOT NULL UNIQUE,
    capacite INTEGER NOT NULL CHECK (capacite > 0),
    description TEXT
);

-- ==========================================
-- 5. CHAMBRES
-- ==========================================

CREATE TABLE chambres (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    numero TEXT NOT NULL UNIQUE,
    type_id INTEGER NOT NULL REFERENCES types_chambre (id),
    prix REAL NOT NULL CHECK (prix >= 0),
    statut TEXT NOT NULL DEFAULT 'disponible' CHECK (
        statut IN (
            'disponible',
            'occupee',
            'maintenance'
        )
    ),
    statut_nettoyage TEXT NOT NULL DEFAULT 'propre' CHECK (
        statut_nettoyage IN (
            'propre',
            'a_nettoyer',
            'en_nettoyage'
        )
    ),
    description TEXT,
    supprime_le TEXT
);

-- ==========================================
-- 6. CLIENTS
-- ==========================================

CREATE TABLE clients (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER UNIQUE REFERENCES utilisateurs (id),
    nom TEXT NOT NULL,
    telephone TEXT,
    email TEXT,
    adresse TEXT,
    cree_le TEXT DEFAULT CURRENT_TIMESTAMP,
    supprime_le TEXT
);

-- ==========================================
-- 7. RESERVATIONS
-- ==========================================

CREATE TABLE reservations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    client_id INTEGER NOT NULL REFERENCES clients (id),
    chambre_id INTEGER NOT NULL REFERENCES chambres (id),
    date_arrivee TEXT NOT NULL,
    date_depart TEXT NOT NULL,
    statut TEXT NOT NULL DEFAULT 'en_attente' CHECK (
        statut IN (
            'en_attente',
            'confirmee',
            'annulee',
            'terminee'
        )
    ),
    nombre_personnes INTEGER NOT NULL DEFAULT 1 CHECK (nombre_personnes > 0),
    montant_total REAL NOT NULL DEFAULT 0 CHECK (montant_total >= 0),
    commentaire TEXT,
    cree_le TEXT DEFAULT CURRENT_TIMESTAMP,
    supprime_le TEXT,
    CHECK (date_depart > date_arrivee)
);

-- ==========================================
-- 8. PAIEMENTS
-- ==========================================

CREATE TABLE paiements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    reservation_id INTEGER NOT NULL REFERENCES reservations (id),
    montant REAL NOT NULL CHECK (montant > 0),
    date_paiement TEXT DEFAULT CURRENT_TIMESTAMP,
    mode TEXT NOT NULL CHECK (
        mode IN (
            'especes',
            'carte',
            'mobile_money'
        )
    ),
    statut TEXT NOT NULL DEFAULT 'valide' CHECK (
        statut IN (
            'en_attente',
            'valide',
            'annule'
        )
    )
);

-- ==========================================
-- 9. HISTORIQUE DES ACTIONS
-- ==========================================

CREATE TABLE historique_actions (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    utilisateur_id INTEGER REFERENCES utilisateurs (id),
    action TEXT NOT NULL,
    entite TEXT NOT NULL,
    entite_id INTEGER NOT NULL,
    description TEXT,
    date_action TEXT DEFAULT CURRENT_TIMESTAMP
);

-- ==========================================
-- 10. INDEX POUR OPTIMISER LES RECHERCHES
-- ==========================================

CREATE INDEX idx_resa_chambre_dates ON reservations (
    chambre_id,
    date_arrivee,
    date_depart
);

CREATE INDEX idx_resa_client ON reservations (client_id);

CREATE INDEX idx_resa_statut ON reservations (statut);

CREATE INDEX idx_chambre_statut ON chambres (statut);

CREATE INDEX idx_paiement_reservation ON paiements (reservation_id);

CREATE INDEX idx_historique_utilisateur ON historique_actions (utilisateur_id);

-- ==========================================
-- 11. DONNEES INITIALES
-- ==========================================

INSERT INTO
    roles (nom)
VALUES ('admin'),
    ('receptionniste'),
    ('client');

INSERT INTO
    types_chambre (
        libelle,
        capacite,
        description
    )
VALUES (
        'Simple',
        1,
        'Chambre pour une personne'
    ),
    (
        'Double',
        2,
        'Chambre pour deux personnes'
    ),
    (
        'Suite',
        4,
        'Chambre haut de gamme'
    );


