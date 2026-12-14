create table moto(
    id int auto_increment primary key,
    immatriculation varchar(50),
    marque varchar(50)
);
create table livreur(
    id int auto_increment primary key,
    nom varchar(50),
);
INSERT INTO livreur (nom) VALUES('Rakoto'),('Randria'),('Rabe'),('Rasoa');
INSERT INTO moto (immatriculation, marque) VALUES ('1234 TAA', 'Yamaha'),('5678 TAB', 'Honda'),('9012 TAC', 'Suzuki'),('3456 TAD', 'Bajaj');

    CREATE TABLE depot (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50)
    );
    INSERT INTO depot (nom) VALUES
    ('Dépôt Analakely'),
    ('Dépôt Ankorondrano');


    CREATE TABLE zone (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nom VARCHAR(50)
    );


    INSERT INTO zone (nom) VALUES
    ('Analakely'),
    ('Ivandry'),
    ('Ambohijatovo'),
    ('Ankorondrano');

    CREATE TABLE distance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_depot INT NOT NULL,
    id_zone INT NOT NULL,
    distance_km DECIMAL(5,2) NOT NULL,
    CONSTRAINT fk_distance_depot FOREIGN KEY (id_depot) REFERENCES depot(id),
    CONSTRAINT fk_distance_zone FOREIGN KEY (id_zone) REFERENCES zone(id)
);

INSERT INTO distance (id_depot, id_zone, distance_km) VALUES
(1, 1, 2),
(1, 2, 8),
(1, 3, 3),
(2, 2, 4),
(2, 1, 6);

CREATE TABLE tournee (
    id INT AUTO_INCREMENT PRIMARY KEY,
    date_tournee DATE NOT NULL,
    id_livreur INT NOT NULL,
    id_moto INT NOT NULL,
    recette INT NOT NULL,
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (id_livreur) REFERENCES livreur(id_livreur),
    CONSTRAINT fk_tournee_moto FOREIGN KEY (id_moto) REFERENCES moto(id)
) ENGINE=InnoDB;
