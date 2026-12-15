-- Migration SQLite : liaison des fiches clients aux comptes utilisateurs.
-- À exécuter sur la base de l'application (app/database/hotel.sqlite).
-- Le schéma doit déjà contenir clients.utilisateur_id, comme dans base.sql.
-- Le script est réexécutable : il ne crée pas de doublons de profils.

PRAGMA foreign_keys = ON;

BEGIN IMMEDIATE;

-- Garantit que le rôle utilisé par l'inscription existe.
INSERT OR IGNORE INTO roles (nom) VALUES ('client');

-- Garantit la relation 1 compte utilisateur -> au plus une fiche client.
-- La contrainte de clé étrangère doit déjà être définie sur utilisateur_id.
CREATE UNIQUE INDEX IF NOT EXISTS idx_clients_utilisateur_id
    ON clients (utilisateur_id);

-- Rattache les fiches actives aux comptes client ayant le même e-mail.
-- Le rattachement n'est fait que si la correspondance est unique des deux côtés.
-- Les fiches sans e-mail, supprimées, ou avec un e-mail partagé restent intactes.
UPDATE clients AS c
SET utilisateur_id = (
    SELECT u.id
    FROM utilisateurs AS u
    JOIN roles AS r ON r.id = u.role_id
    WHERE r.nom = 'client'
      AND lower(trim(u.email)) = lower(trim(c.email))
      AND NOT EXISTS (
          SELECT 1
          FROM clients AS deja_lie
          WHERE deja_lie.utilisateur_id = u.id
      )
    LIMIT 1
)
WHERE c.utilisateur_id IS NULL
  AND c.supprime_le IS NULL
  AND c.email IS NOT NULL
  AND trim(c.email) <> ''
  AND (
      SELECT COUNT(*)
      FROM utilisateurs AS u
      JOIN roles AS r ON r.id = u.role_id
      WHERE r.nom = 'client'
        AND lower(trim(u.email)) = lower(trim(c.email))
        AND NOT EXISTS (
            SELECT 1
            FROM clients AS deja_lie
            WHERE deja_lie.utilisateur_id = u.id
        )
  ) = 1
  AND (
      SELECT COUNT(*)
      FROM clients AS autre
      WHERE autre.utilisateur_id IS NULL
        AND autre.supprime_le IS NULL
        AND autre.email IS NOT NULL
        AND trim(autre.email) <> ''
        AND lower(trim(autre.email)) = lower(trim(c.email))
  ) = 1;

-- Tout compte de rôle client restant sans fiche reçoit une fiche active.
-- Les fiches historiques sans compte ne sont ni supprimées ni modifiées.
INSERT INTO clients (utilisateur_id, nom, email)
SELECT u.id, u.nom, u.email
FROM utilisateurs AS u
JOIN roles AS r ON r.id = u.role_id
WHERE r.nom = 'client'
  AND NOT EXISTS (
      SELECT 1
      FROM clients AS c
      WHERE c.utilisateur_id = u.id
  );

COMMIT;

-- Contrôles : la première valeur devrait être 0 pour qu'aucun compte client
-- ne soit privé d'une fiche active. La seconde est le nombre de fiches
-- historiques qui n'ont pas de compte de connexion associé.
SELECT COUNT(*) AS comptes_client_sans_fiche_active
FROM utilisateurs AS u
JOIN roles AS r ON r.id = u.role_id
WHERE r.nom = 'client'
  AND NOT EXISTS (
      SELECT 1
      FROM clients AS c
      WHERE c.utilisateur_id = u.id
        AND c.supprime_le IS NULL
  );

SELECT COUNT(*) AS fiches_client_sans_compte
FROM clients
WHERE utilisateur_id IS NULL
  AND supprime_le IS NULL;
