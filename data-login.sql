/*
INSERT OR IGNORE INTO roles (nom)
VALUES ('admin'), ('receptionniste'), ('client');
*/



/*mot de passe = 'password' */
INSERT INTO utilisateurs (nom, email, mot_de_passe_hash, role_id)
VALUES 
('Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.u/bexA4owBg3u5GL50eO6buPGknRLQbd9Q8blImeALc0CqXgLwV', 1),
('Receptionniste', 'receptionniste@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.u/bexA4owBg3u5GL50eO6buPGknRLQbd9Q8blImeALc0CqXgLwV', 2);
