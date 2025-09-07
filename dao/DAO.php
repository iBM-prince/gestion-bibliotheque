<?php
require_once 'config/database.php';
// Data Access Object (DAO) pour acceder a une base de données sans exposer directement la logique sql au reste de l'application
// Fournit des méthodes pour se connecter, exécuter des requêtes, gérer les transactions
class DAO {
    protected $conn;
    protected $database;
    // Constructeur initialise la connexion à la base de données
    public function __construct() {
        $this->database = new Database();
        $this->conn = $this->database->getConnection();
    }
    // Méthode pour obtenir la connexion PDO
    public function getConnection() {
        return $this->conn;
    }
    // Méthode pour demarrer une transaction SQL  
    public function beginTransaction() {
        return $this->conn->beginTransaction();
    }
    // Méthode pour valider une transaction SQL
    public function commit() {
        return $this->conn->commit();
    }
    // Méthode pour annuler une transaction SQL
    public function rollback() {
        return $this->conn->rollback();
    }
    // Méthode pour obtenir l'ID de la dernière insertion
    public function lastInsertId() {
        return $this->conn->lastInsertId();
    }
    // Méthode pour préparer et exécuter une requête SQL avec des paramètres
    public function prepare($query) {
        return $this->conn->prepare($query);
    }
    // Méthode pour exécuter une requête préparée avec des paramètres
    public function execute($stmt, $params = []) {
        return $stmt->execute($params);
    }
}
?>