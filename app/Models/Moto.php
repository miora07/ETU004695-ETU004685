<?php

namespace app\Models;

require_once __DIR__ . '/../config/database.php';

use PDO;

class Moto
{
    private $conn;

    public function __construct()
    {
        $database = new \Database();
        $this->conn = $database->getConnection();
    }

    public function getAllMotos()
    {
        $sql = "SELECT id_moto, immatriculation, marque, modele FROM moto";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function setVersementMinimum($versementMinimum, $dateDebut)
    {
        $sql2 = "UPDATE bareme_salaire SET  date_fin = ?  where date_fin is NULL";
        $stmt2 = $this->conn->prepare($sql2);
        $stmt2->bindParam(1, $dateDebut);
        $stmt2->execute();

        $sql = "INSERT INTO bareme_salaire
                (versement_minimum, date_debut)
                VALUES (?, ?)";

        $stmt = $this->conn->prepare($sql);

    
        $stmt->bindParam(1, $versementMinimum);
        $stmt->bindParam(2, $dateDebut);

        return $stmt->execute();
    }
    public function getVersementJour($idMoto, $date)
{
    $sql = "SELECT m.marque , m.modele ,SUM(t.recette) AS versement_jour 
            FROM tournee t
            JOIN moto m 
            ON t.id_moto = m.id_moto
            WHERE t.id_moto = ?
            AND DATE(t.date_heure_debut) =?
            GROUP BY m.marque,m.modele ";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$idMoto, $date]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function modifierPourcentage($date,$salaire,$reduit , $normal){
    $sql = "UPDATE bareme_salaire SET  date_fin = ?  where date_fin is NULL";
    $stmt = $this->conn->prepare($sql);
    $stmt->bindParam(1, $date);
    $stmt->execute();

    $sql2 = "INSERT INTO bareme_salaire(date_debut, versement_minimum , taux_normal, taux_reduit) VALUES(?,?,?,?)";
    $stmt2 = $this->conn->prepare($sql2);
    $stmt2->bindParam(1, $date);
    $stmt2->bindParam(2, $salaire);
    $stmt2->bindParam(3, $normal);
    $stmt2->bindParam(4, $reduit);
    $stmt2->execute();
     
}
    
}