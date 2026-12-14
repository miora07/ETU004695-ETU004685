 1. Liste par jour des motos et du livreur correspondant
SELECT
    DATE(t.date_heure_debut) AS date_tournee,
    l.nom AS nom_livreur,
    l.prenom AS prenom_livreur,
    m.marque AS marque_moto,
    m.modele AS modele_moto
FROM tournee t
JOIN livreur l
    ON t.id_livreur = l.id_livreur
JOIN moto m
    ON t.id_moto = m.id_moto;

 1.a Colonne « kilomètres effectués » 
SELECT
    DATE(t.date_heure_debut) AS date_tournee,
    l.nom AS nom_livreur,
    l.prenom AS prenom_livreur,
    m.marque AS marque_moto,
    m.modele AS modele_moto,
    z.distance_km AS kilometres_effectues
FROM tournee t
JOIN livreur l
    ON t.id_livreur = l.id_livreur
JOIN moto m
    ON t.id_moto = m.id_moto
JOIN zone z
    ON t.id_zone = z.id_zone;

 1.b Colonne « montant recette » 
SELECT
    DATE(t.date_heure_debut) AS date_tournee,
    l.nom AS nom_livreur,
    l.prenom AS prenom_livreur,
    m.marque AS marque_moto,
    m.modele AS modele_moto,
    z.distance_km AS kilometres_effectues,
    t.recette AS montant_recette
FROM tournee t
JOIN livreur l
    ON t.id_livreur = l.id_livreur
JOIN moto m
    ON t.id_moto = m.id_moto
JOIN zone z
    ON t.id_zone = z.id_zone;

 1.c Colonne « montant carburant » 
SELECT
    DATE(t.date_heure_debut) AS date_tournee,
    l.nom AS nom_livreur,
    l.prenom AS prenom_livreur,
    m.marque AS marque_moto,
    m.modele AS modele_moto,
    z.distance_km AS kilometres_effectues,
    t.recette AS montant_recette,
    t.montant_carburant AS montant_carburant
FROM tournee t
JOIN livreur l
    ON t.id_livreur = l.id_livreur
JOIN moto m
    ON t.id_moto = m.id_moto
JOIN zone z
    ON t.id_zone = z.id_zone;



 2. Total du montant bénéfice par moto, avec bénéfice = recette − carburant 
CREATE OR REPLACE VIEW vue_benefice_par_moto AS
SELECT
    t.id_moto,
    SUM(t.recette - t.montant_carburant) AS total_benefice
FROM tournee t
GROUP BY t.id_moto;

SELECT
    m.id_moto,
    m.marque,
    m.modele,
    COALESCE(v.total_benefice, 0) AS total_benefice
FROM moto m
LEFT JOIN vue_benefice_par_moto v
    ON m.id_moto = v.id_moto;

 3. Total du montant bénéfice par jour
CREATE OR REPLACE VIEW vue_benefice_par_jour AS
SELECT
    DATE(t.date_heure_debut) AS jour,
    SUM(t.recette - t.montant_carburant) AS total_benefice
FROM tournee t
GROUP BY DATE(t.date_heure_debut);

SELECT
    jour,
    total_benefice
FROM vue_benefice_par_jour;

 4. Tournées les plus rentables par jour 
CREATE OR REPLACE VIEW vue_benefice_tournee AS
SELECT
    t.id_tournee,
    DATE(t.date_heure_debut) AS jour,
    t.id_moto,
    t.recette,
    t.montant_carburant,
    (t.recette - t.montant_carburant) AS benefice
FROM tournee t;

CREATE OR REPLACE VIEW vue_meilleur_benefice_par_jour AS
SELECT
    jour,
    MAX(benefice) AS meilleur_benefice
FROM vue_benefice_tournee
GROUP BY jour;

SELECT *
FROM vue_benefice_tournee v1
JOIN vue_meilleur_benefice_par_jour v2
    ON v1.jour = v2.jour
    AND v1.benefice = v2.meilleur_benefice;