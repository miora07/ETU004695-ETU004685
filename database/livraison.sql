CREATE DATABASE IF NOT EXISTS livraison;


USE livraison;

CREATE TABLE livreur (
    id_livreur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100),
    telephone VARCHAR(20)
);

INSERT INTO livreur (nom, prenom, telephone) VALUES
('Rakoto', 'Jean', '0340000001'),
('Rabe', 'Paul', '0340000002'),
('Rasoa', 'Marie', '0340000003');