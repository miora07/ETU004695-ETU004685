CREATE DATABASE livraison;
USE livraison;
CREATE TABLE  livreur (
    id_livreur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20)
) ;

CREATE TABLE  moto (
    id_moto INT AUTO_INCREMENT PRIMARY KEY,
    immatriculation VARCHAR(30) NOT NULL UNIQUE,
    marque VARCHAR(60),
    modele VARCHAR(60)
) ;

CREATE TABLE  depot (
    id_depot INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    adresse VARCHAR(255)
) ;

CREATE TABLE  zone (
    id_zone INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    distance_km DECIMAL(8,2) NOT NULL,
    CONSTRAINT chk_zone_distance CHECK (distance_km >= 0)
) ;

CREATE TABLE  bareme_salaire (
    id_bareme INT AUTO_INCREMENT PRIMARY KEY,
    id_moto INT NOT NULL,
    versement_minimum DECIMAL(12,2) NOT NULL,
    taux_normal DECIMAL(5,2) NOT NULL DEFAULT 25.00,
    taux_reduit DECIMAL(5,2) NOT NULL DEFAULT 8.00,
    date_debut DATE NOT NULL,
    date_fin DATE NULL,

    CONSTRAINT fk_bareme_moto
        FOREIGN KEY (id_moto) REFERENCES moto(id_moto),
    CONSTRAINT chk_bareme_minimum CHECK (versement_minimum >= 0),
    CONSTRAINT chk_bareme_taux_normal CHECK (taux_normal >= 0 AND taux_normal <= 100),
    CONSTRAINT chk_bareme_taux_reduit CHECK (taux_reduit >= 0 AND taux_reduit <= 100),
    CONSTRAINT chk_bareme_dates CHECK (date_fin IS NULL OR date_fin >= date_debut)
) ;

CREATE TABLE  tournee (
    id_tournee INT AUTO_INCREMENT PRIMARY KEY,
    id_livreur INT NOT NULL,
    id_moto INT NOT NULL,
    id_zone INT NOT NULL,
    id_depot INT NOT NULL,
    date_heure_debut DATETIME NOT NULL,
    date_heure_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    montant_carburant DECIMAL(12,2) NOT NULL,

    CONSTRAINT fk_tournee_livreur
        FOREIGN KEY (id_livreur) REFERENCES livreur(id_livreur),
    CONSTRAINT fk_tournee_moto
        FOREIGN KEY (id_moto) REFERENCES moto(id_moto),
    CONSTRAINT fk_tournee_zone
        FOREIGN KEY (id_zone) REFERENCES zone(id_zone),
    CONSTRAINT fk_tournee_depot
        FOREIGN KEY (id_depot) REFERENCES depot(id_depot),
    CONSTRAINT chk_tournee_dates CHECK (date_heure_fin >= date_heure_debut),
    CONSTRAINT chk_tournee_recette CHECK (recette >= 0),
    CONSTRAINT chk_tournee_carburant CHECK (montant_carburant >= 0)
) ;
CREATE TABLE tournee (
    id_tournee INT AUTO_INCREMENT PRIMARY KEY,
    id_livreur INT NOT NULL,
    id_moto INT NOT NULL,
    id_zone INT NOT NULL,
    id_depot INT NOT NULL,
    date_heure_debut DATETIME NOT NULL,
    date_heure_fin DATETIME NOT NULL,
    recette DECIMAL(12,2) NOT NULL,
    montant_carburant DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_tournee_livreur FOREIGN KEY (id_livreur) REFERENCES livreur(id_livreur),
    CONSTRAINT fk_tournee_moto FOREIGN KEY (id_moto) REFERENCES moto(id_moto),
    CONSTRAINT fk_tournee_zone FOREIGN KEY (id_zone) REFERENCES zone(id_zone),
    CONSTRAINT fk_tournee_depot FOREIGN KEY (id_depot) REFERENCES depot(id_depot),
    CONSTRAINT fk_tournee_trajet FOREIGN KEY (id_depot, id_zone) REFERENCES trajet(id_depot, id_zone),
    CONSTRAINT chk_tournee_dates CHECK (date_heure_fin >= date_heure_debut),
    CONSTRAINT chk_tournee_recette CHECK (recette >= 0),
    CONSTRAINT chk_tournee_carburant CHECK (montant_carburant >= 0)
);

CREATE TABLE  panne (
    id_panne INT AUTO_INCREMENT PRIMARY KEY,
    id_moto INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NULL,
    description TEXT,

    CONSTRAINT fk_panne_moto
        FOREIGN KEY (id_moto) REFERENCES moto(id_moto),
    CONSTRAINT chk_panne_dates CHECK (date_fin IS NULL OR date_fin >= date_debut)
) ;

CREATE TABLE  salaire (
    id_salaire INT AUTO_INCREMENT PRIMARY KEY,
    id_livreur INT NOT NULL,
    id_moto INT NOT NULL,
    id_bareme INT NOT NULL,
    date_salaire DATE NOT NULL,
    total_recette DECIMAL(12,2) NOT NULL,
    montant_salaire DECIMAL(12,2) NOT NULL,
    taux_applique DECIMAL(5,2) NOT NULL,

    CONSTRAINT fk_salaire_livreur
        FOREIGN KEY (id_livreur) REFERENCES livreur(id_livreur),
    CONSTRAINT fk_salaire_moto
        FOREIGN KEY (id_moto) REFERENCES moto(id_moto),
    CONSTRAINT fk_salaire_bareme
        FOREIGN KEY (id_bareme) REFERENCES bareme_salaire(id_bareme),

    -- Un seul salaire par livreur, moto et jour.
    CONSTRAINT uq_salaire_livreur_moto_jour
        UNIQUE (id_livreur, id_moto, date_salaire),

    CONSTRAINT chk_salaire_recette CHECK (total_recette >= 0),
    CONSTRAINT chk_salaire_montant CHECK (montant_salaire >= 0),
    CONSTRAINT chk_salaire_taux CHECK (taux_applique >= 0 AND taux_applique <= 100)
) ;
