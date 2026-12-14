<?php
require_once __DIR__ . '/../config/database.php';

function getMotos(){
    $database = new Database();
    $connexion = $database->getConnection();
    $sql = "SELECT id_moto, immatriculation, marque, modele FROM moto";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}