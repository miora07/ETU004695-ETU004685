<?php

class Database
{
    private $host = "127.0.0.1";
    private $dbname = "livraison";
    private $username = "root";
    private $password = "";

    public function getConnection()
    {
        try {
            $conn = new PDO(
                "mysql:host=" . $this->host .
                ";dbname=" . $this->dbname .
                ";charset=utf8mb4",
                $this->username,
                $this->password
            );

            $conn->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            return $conn;

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}
