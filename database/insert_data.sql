
INSERT INTO moto (immatriculation, marque, modele) VALUES
('1234 TAA', 'Yamaha', 'YBR 125'),
('5678 TAB', 'Honda', 'CG 125'),
('9012 TAC', 'Suzuki', 'GN 125'),
('3456 TAD', 'Bajaj', 'Boxer 150');

INSERT INTO depot (nom, adresse) VALUES
('Dépôt Analakely', 'Analakely, Antananarivo'),
('Dépôt Ankorondrano', 'Ankorondrano, Antananarivo');


INSERT INTO zone (nom, distance_km) VALUES
('Analakely', 2.00),
('Ivandry', 8.00),
('Ambohijatovo', 3.00),
('Ankorondrano', 4.00);

INSERT INTO livreur (nom,prenom) VALUES
('Rakoto','Jean'),
('Rabe ','Miora'),
('Rasoa','Fara'),
('Randria','Hery'),
('Rakotomalala','Lina');


INSERT INTO tournee (
    id_livreur,
    id_moto,
    id_zone,
    id_depot,
    date_heure_debut,
    date_heure_fin,
    recette,
    montant_carburant
) VALUES
(1, 1, 1, 1, '2026-11-02 08:00:00', '2026-11-02 10:30:00', 20000.00, 3000.00),
(1, 1, 2, 1, '2026-11-02 13:00:00', '2026-11-02 16:00:00', 15000.00, 4000.00),
(2, 2, 4, 2, '2026-11-02 09:00:00', '2026-11-02 12:00:00', 25000.00, 3500.00),
(3, 3, 3, 1, '2026-11-03 08:30:00', '2026-11-03 11:30:00', 30000.00, 4500.00),
(1, 1, 1, 1, '2026-12-05 08:00:00', '2026-12-05 11:00:00', 18000.00, 3000.00);

-- cas particulier: motodifferent:
INSERT INTO tournee (
    id_livreur,
    id_moto,
    id_zone,
    id_depot,
    date_heure_debut,
    date_heure_fin,
    recette,
    montant_carburant
) VALUES
(1, 1, 1, 1, '2026-12-06 08:00:00', '2026-12-06 11:30:00', 22000.00, 3500.00),
(1, 2, 2, 2, '2026-12-07 09:00:00', '2026-12-07 12:30:00', 27000.00, 4000.00);



-- eo amle 2 le chevauchement
INSERT INTO panne (id_moto, date_debut, date_fin, description) VALUES
(1, '2026-11-10', '2026-11-12', 'Problème de frein avant'),
(2, '2026-11-28', '2026-12-03', 'Crevaison et remplacement pneu'),
(3, '2026-12-05', '2026-12-07', 'Changement batterie et bougie'),
(4, '2026-12-10', '2026-12-11', 'Réglage chaîne et embrayage');


