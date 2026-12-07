/*
INSERT OR IGNORE INTO roles (nom)
VALUES ('admin'), ('receptionniste'), ('client');
*/



/*mot de passe = 12345678 de l'admin*/
INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role_id)
VALUES
('admin', 'admin@gmail.com', '$2y$10$st/l/w.9tDiQ.4UuBwK5euIzVVWq050Nf3vhc1yLxc6zGD5qNRr2e', 1);
