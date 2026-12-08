INSERT INTO types_chambre (libelle, capacite)
VALUES
('Simple', 1),
('Double', 2),
('Suite', 4);
INSERT INTO chambres (numero, type_id, prix, statut)
VALUES
('101', 1, 50000, 'disponible'),
('102', 2, 80000, 'occupee'),
('103', 3, 150000, 'maintenance');

INSERT INTO clients (nom, telephone, email) VALUES
('Rakoto Jean', '0341234567', 'jean.rakoto@gmail.com'),
('Rasoanaivo Marie', '0322345678', 'marie.rasoanaivo@gmail.com'),
('Andria Paul', '0333456789', 'paul.andria@gmail.com'),
('Razanakoto Sophie', '0344567890', 'sophie.razanakoto@gmail.com'),
('Randria Hery', '0325678901', 'hery.randria@gmail.com'),
('Rabe Fanja', '0336789012', 'fanja.rabe@gmail.com'),
('Ramanantsoa Luc', '0347890123', 'luc.ramanantsoa@gmail.com'),
('Rakotomalala Nina', '0328901234', 'nina.rakotomalala@gmail.com'),
('Andriamihaja Marc', '0339012345', 'marc.andriamihaja@gmail.com'),
('Razafy Clara', '0340123456', 'clara.razafy@gmail.com'),
('Rajaonarivelo Paul', '0321122334', 'paul.rajaonarivelo@gmail.com'),
('Rasoazanany Lova', '0332233445', 'lova.rasoazanany@gmail.com'),
('Rakotondrabe Alain', '0343344556', 'alain.rakotondrabe@gmail.com'),
('Andrianina Julie', '0324455667', 'julie.andrianina@gmail.com'),
('Raveloson Kevin', '0335566778', 'kevin.raveloson@gmail.com'),
('Randrianarisoa Eva', '0346677889', 'eva.randrianarisoa@gmail.com'),
('Ratsimandresy Tiana', '0327788990', 'tiana.ratsimandresy@gmail.com'),
('Razafindrakoto Mamy', '0338899001', 'mamy.razafindrakoto@gmail.com'),
('Rakotovao Patrick', '0349900112', 'patrick.rakotovao@gmail.com'),
('Andriatsilavo Sarah', '0320011223', 'sarah.andriatsilavo@gmail.com');

INSERT INTO reservations
(client_id, chambre_id, date_arrivee, date_depart, statut)
VALUES

-- Réservations terminées
(1, 1, '2026-01-05', '2026-01-08', 'terminee'),
(2, 2, '2026-01-10', '2026-01-13', 'terminee'),
(3, 3, '2026-01-15', '2026-01-20', 'terminee'),
(4, 1, '2026-02-02', '2026-02-05', 'terminee'),
(5, 2, '2026-02-10', '2026-02-14', 'terminee'),
(6, 3, '2026-02-18', '2026-02-22', 'terminee'),
(7, 1, '2026-03-01', '2026-03-04', 'terminee'),
(8, 2, '2026-03-08', '2026-03-12', 'terminee'),
(9, 3, '2026-03-15', '2026-03-19', 'terminee'),
(10, 1, '2026-04-02', '2026-04-06', 'terminee'),

-- Réservations confirmées
(11, 2, '2026-12-07', '2026-12-10', 'confirmee'),
(12, 3, '2026-12-08', '2026-12-12', 'confirmee'),
(13, 1, '2026-12-09', '2026-12-11', 'confirmee'),
(14, 2, '2026-12-13', '2026-12-16', 'confirmee'),
(15, 3, '2026-12-15', '2026-12-20', 'confirmee'),
(16, 1, '2026-12-18', '2026-12-21', 'confirmee'),
(17, 2, '2026-12-22', '2026-12-25', 'confirmee'),
(18, 3, '2026-12-24', '2026-12-28', 'confirmee'),
(19, 1, '2026-12-26', '2026-12-29', 'confirmee'),
(20, 2, '2026-12-30', '2027-01-03', 'confirmee'),

-- Réservations annulées
(1, 3, '2026-05-02', '2026-05-05', 'annulee'),
(3, 2, '2026-05-10', '2026-05-13', 'annulee'),
(5, 1, '2026-06-01', '2026-06-04', 'annulee'),
(7, 3, '2026-06-12', '2026-06-16', 'annulee'),
(9, 2, '2026-07-05', '2026-07-08', 'annulee'),

-- Autres réservations terminées
(11, 1, '2026-08-01', '2026-08-04', 'terminee'),
(13, 2, '2026-08-10', '2026-08-14', 'terminee'),
(15, 3, '2026-09-02', '2026-09-06', 'terminee'),
(17, 1, '2026-09-15', '2026-09-18', 'terminee'),
(19, 2, '2026-10-01', '2026-10-05', 'terminee');


ALTER TABLE chambres ADD COLUMN supprime_le TEXT DEFAULT NULL;
ALTER TABLE clients ADD COLUMN supprime_le TEXT DEFAULT NULL;
ALTER TABLE reservations ADD COLUMN supprime_le TEXT DEFAULT NULL;

