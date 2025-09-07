<?php
// models/Livre.php
// Modèle pour gérer les livres dans la base de données
class Livre {
    private $conn;
    private $table_name = "livres";

    public $id;
    public $titre;
    public $auteur;
    public $isbn;
    public $genre;
    public $annee_publication;
    public $nombre_exemplaires;
    public $exemplaires_disponibles;
    public $description;
    public $date_ajout;
    // Constructeur avec la connexion à la base de données
    public function __construct($db) {
        $this->conn = $db;
    }
    // Méthodes pour CRUD (Create, Read, Update, Delete) et autres opérations sur les livres
    // lire tous les livres
    public function lire() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY titre";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    // lire un livre selon son id 
    public function lireUn() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // si une ligne a été trouvé on remplit les propriétés de l'objet
        if($row) {
            $this->titre = $row['titre'];
            $this->auteur = $row['auteur'];
            $this->isbn = $row['isbn'];
            $this->genre = $row['genre'];
            $this->annee_publication = $row['annee_publication'];
            $this->nombre_exemplaires = $row['nombre_exemplaires'];
            $this->exemplaires_disponibles = $row['exemplaires_disponibles'];
            $this->description = $row['description'];
            $this->date_ajout = $row['date_ajout'];
            return true;
        }
        return false;
    }
    // créer un nouveau livre 
    public function creer() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET titre=:titre, auteur=:auteur, isbn=:isbn, genre=:genre, 
                      annee_publication=:annee_publication, nombre_exemplaires=:nombre_exemplaires, 
                      exemplaires_disponibles=:exemplaires_disponibles, description=:description";
        // préparer la requete
        $stmt = $this->conn->prepare($query);
        // associer les valeurs aux paramètres de la requete
        $stmt->bindParam(":titre", $this->titre);
        $stmt->bindParam(":auteur", $this->auteur);
        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":genre", $this->genre);
        $stmt->bindParam(":annee_publication", $this->annee_publication);
        $stmt->bindParam(":nombre_exemplaires", $this->nombre_exemplaires);
        $stmt->bindParam(":exemplaires_disponibles", $this->exemplaires_disponibles);
        $stmt->bindParam(":description", $this->description);
        // exécuter la requete
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    // modifier un livre
    public function modifier() {
        $query = "UPDATE " . $this->table_name . " 
                  SET titre=:titre, auteur=:auteur, isbn=:isbn, genre=:genre, 
                      annee_publication=:annee_publication, nombre_exemplaires=:nombre_exemplaires, 
                      exemplaires_disponibles=:exemplaires_disponibles, description=:description 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":titre", $this->titre);
        $stmt->bindParam(":auteur", $this->auteur);
        $stmt->bindParam(":isbn", $this->isbn);
        $stmt->bindParam(":genre", $this->genre);
        $stmt->bindParam(":annee_publication", $this->annee_publication);
        $stmt->bindParam(":nombre_exemplaires", $this->nombre_exemplaires);
        $stmt->bindParam(":exemplaires_disponibles", $this->exemplaires_disponibles);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
        // supprimer un livre
    public function supprimer() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    // vérifier si un livre est disponible pour emprunt
    public function estDisponible() {
        return $this->exemplaires_disponibles > 0;
    }
    // diminuer ou augmenter le stock d'exemplaires disponibles
    public function diminuerStock() {
        if($this->exemplaires_disponibles > 0) {
            $query = "UPDATE " . $this->table_name . " 
                      SET exemplaires_disponibles = exemplaires_disponibles - 1 
                      WHERE id = ?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $this->id);
            return $stmt->execute();
        }
        return false;
    }
    // augmenter le stock d'exemplaires disponibles
    public function augmenterStock() {
        $query = "UPDATE " . $this->table_name . " 
                  SET exemplaires_disponibles = exemplaires_disponibles + 1 
                  WHERE id = ? AND exemplaires_disponibles < nombre_exemplaires";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        return $stmt->execute();
    }
}
?>