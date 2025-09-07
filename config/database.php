<?php
class Database {
    private $host = 'localhost';// Serveur de DB
    private $db_name = 'bibliotheque';
    private $username = 'root';
    private $password = '';
    private $conn; // Stocke la connexion PDO


    public function getConnection() {
        $this->conn = null; // On remet à zéro la connexion PDO(php data object)
        try {
            // Connexion PDO 
            $this->conn = new PDO("mysql:host=localhost;dbname=bibliotheque", "root", "");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Pour afficher les erreurs SQL
            $this->conn->exec("set names utf8"); /// Support des accents français 
        } // Gestion des erreurs de connexion
        catch(PDOException $exception) {
            echo "Erreur de connexion: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>