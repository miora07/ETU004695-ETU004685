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

    public function setVersementMinimum($idMoto, $versementMinimum, $dateDebut)
    {
        $sql = "INSERT INTO bareme_salaire
                (id_moto, versement_minimum, date_debut)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindParam(1, $idMoto);
        $stmt->bindParam(2, $versementMinimum);
        $stmt->bindParam(3, $dateDebut);

        return $stmt->execute();
    }
    public function getVersementJour($idMoto, $date)
{
    $sql = "SELECT SUM(recette) AS versement_jour
            FROM tournee
            WHERE id_moto = ?
            AND DATE(date_heure_debut) = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute([$idMoto, $date]);

    return $stmt->fetch(PDO::FETCH_ASSOC);
}
}