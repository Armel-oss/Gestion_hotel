-- Données de démonstration pour schema.sql (base SQLite vide).
-- Tous les comptes de démonstration utilisent le mot de passe : 12345678
-- Ces comptes et mots de passe sont réservés au développement/test.

PRAGMA foreign_keys = ON;

BEGIN TRANSACTION;

INSERT INTO roles (id, nom) VALUES
    (1, 'admin'),
    (2, 'receptionniste'),
    (3, 'client');

-- Le hash correspond au mot de passe de démonstration indiqué ci-dessus.
INSERT INTO utilisateurs (id, nom, email, mot_de_passe_hash, role_id) VALUES
    (1, 'Administrateur Démo', 'admin@example.test', '$2y$10$st/l/w.9tDiQ.4UuBwK5euIzVVWq050Nf3vhc1yLxc6zGD5qNRr2e', 1),
    (2, 'Réception Démo', 'reception@example.test', '$2y$10$st/l/w.9tDiQ.4UuBwK5euIzVVWq050Nf3vhc1yLxc6zGD5qNRr2e', 2),
    (3, 'Client Démo', 'client@example.test', '$2y$10$st/l/w.9tDiQ.4UuBwK5euIzVVWq050Nf3vhc1yLxc6zGD5qNRr2e', 3);

INSERT INTO parametres (utilisateur_id, langue, theme) VALUES
    (1, 'fr', 'clair'),
    (2, 'fr', 'clair'),
    (3, 'fr', 'clair');

INSERT INTO types_chambre (id, libelle, capacite) VALUES
    (1, 'Simple', 1),
    (2, 'Double', 2),
    (3, 'Suite', 4);

INSERT INTO chambres (id, numero, type_id, prix, statut) VALUES
    (1, '101', 1, 50000, 'disponible'),
    (2, '102', 2, 80000, 'occupee'),
    (3, '103', 3, 150000, 'maintenance');

-- La première fiche est reliée au compte de démonstration client (utilisateur 3).
INSERT INTO clients (id, utilisateur_id, nom, telephone, email) VALUES
    (1, 3, 'Client Démo', '0340000001', 'client@example.test'),
    (2, NULL, 'Client Passage', '0340000002', 'visiteur@example.test'),
    (3, NULL, 'Client Historique', '0340000003', 'historique@example.test'),
    (4, NULL, 'Client Sans Courriel', '0340000004', NULL);

-- Les dates sont relatives au jour d'import pour que les mouvements
-- d'arrivée/départ et les revenus restent visibles dans le tableau de bord.
INSERT INTO reservations (id, client_id, chambre_id, date_arrivee, date_depart, statut) VALUES
    (1, 1, 1, date('now'), date('now', '+2 days'), 'confirmee'),
    (2, 2, 2, date('now', '-1 day'), date('now'), 'confirmee'),
    (3, 3, 1, date('now', '-30 days'), date('now', '-28 days'), 'terminee'),
    (4, 2, 2, date('now', '+20 days'), date('now', '+23 days'), 'annulee');

INSERT INTO paiements (id, reservation_id, montant, date_paiement, mode) VALUES
    (1, 1, 100000, date('now'), 'carte'),
    (2, 2, 80000, date('now'), 'especes'),
    (3, 3, 100000, date('now', '-30 days'), 'mobile money');

COMMIT;
