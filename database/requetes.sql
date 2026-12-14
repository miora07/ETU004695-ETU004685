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


 
 3. Total du montant bénéfice par jour

 4. Tournées les plus rentables par jour 

