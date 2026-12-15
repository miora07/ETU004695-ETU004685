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
function getZone(){
    $database = new Database();
    $connexion = $database->getConnection();
    $sql = "SELECT id_zone, nom FROM zone";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
function getDepot(){
    $database = new Database();
    $connexion = $database->getConnection();
    $sql = "SELECT id_depot, nom FROM depot";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getLivreur(){
    $database = new Database();
    $connexion = $database->getConnection();
    $sql = "SELECT id_livreur, nom FROM livreur";
    $stmt = $connexion->prepare($sql);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function enregistrer($id_livreur, $id_moto, $id_zone,$id_depot,$date_debut,$date_fin,$recette,$carburant){
    $database = new Database();
    $connexion = $database->getConnection();
    $sql = "INSERT into tournee (id_livreur,id_moto,id_zone,id_depot,date_heure_debut
            ,date_heure_fin,recette,montant_carburant) values (?,?,?,?,?,?,?,?)";
    $stmt = $connexion->prepare($sql);
    $stmt->execute([$id_livreur, $id_moto, $id_zone,$id_depot,$date_debut,$date_fin,$recette,$carburant]);
}