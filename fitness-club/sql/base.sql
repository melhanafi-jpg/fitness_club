CREATE DATABASE IF NOT EXISTS fitness_club CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE fitness_club;
CREATE TABLE abonnements (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nom VARCHAR(50) NOT NULL, duree VARCHAR(30) NOT NULL,
 prix DECIMAL(8,2) NOT NULL, description TEXT NOT NULL
) ENGINE=InnoDB;
CREATE TABLE inscriptions (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nom VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL,
 age TINYINT UNSIGNED NOT NULL, id_abonnement INT UNSIGNED NOT NULL,
 date_inscription DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY (id_abonnement) REFERENCES abonnements(id)
) ENGINE=InnoDB;
CREATE TABLE contacts (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nom VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL, message TEXT NOT NULL,
 date_message DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE administrateurs (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 identifiant VARCHAR(50) NOT NULL UNIQUE, mot_de_passe VARCHAR(255) NOT NULL
) ENGINE=InnoDB;
INSERT INTO abonnements (id, nom, duree, prix, description) VALUES
(1,'Mensuel','1 mois',250,'Une formule flexible pour commencer.'),
(3,'Trimestriel','3 mois',650,'Un bon équilibre pour installer une routine.'),
(12,'Annuel','12 mois',2000,'Notre formule longue durée.');
INSERT INTO administrateurs (identifiant, mot_de_passe) VALUES ('admin','$2y$12$tqjN7OgiKANl7abwnNvjC.1navB9Flq.TtsTfQJ0l59IjGgkOWBDm');
INSERT INTO inscriptions (nom,email,age,id_abonnement) VALUES
('Client test 1','client1@example.com',25,1),
('Client test 2','client2@example.com',25,3),
('Client test 3','client3@example.com',25,12),
('Client test 4','client4@example.com',25,1),
('Client test 5','client5@example.com',25,3),
('Client test 6','client6@example.com',25,12),
('Client test 7','client7@example.com',25,1),
('Client test 8','client8@example.com',25,3),
('Client test 9','client9@example.com',25,12),
('Client test 10','client10@example.com',25,1);
CREATE TABLE utilisateurs ( 
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 nom VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 mot_de_passe VARCHAR(255) NOT NULL,
 date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;