<?php
// models/Utilisateur.php 
// Modèle pour gérer les utilisateurs dans la base de données
class Utilisateur {
    private $conn;  
    private $table_name = "utilisateurs";

    public $id;
    public $nom;
    public $email;
    public $mot_de_passe;
    public $role;
    public $date_creation;
    // Constructeur(initalise, demarre l'objet) avec la connexion à la base de données 
    public function __construct($db) {
        $this->conn = $db;
    }
    //  Méthodes pour CRUD (Create, Read, Update, Delete) et autres opérations utilisateur 
    // créer une requete pour recup tous les utilisateurs par leurs nom, executer la requete
    public function lire() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    // lire un utilisateur selon son id 
    public function lireUn() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id); 
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // si une ligne a été trouvé on remplit les propriétés de l'objet
        if($row) {
            $this->nom = $row['nom'];
            $this->email = $row['email'];
            $this->mot_de_passe = $row['mot_de_passe'];
            $this->role = $row['role'];
            $this->date_creation = $row['date_creation'];
            return true;
        }
        return false;
    }
        // créer un nouvel utilisateur avec hashage du mot de passe  
    public function creer() {
        $query = "INSERT INTO " . $this->table_name . " 
                  SET nom=:nom, email=:email, mot_de_passe=:mot_de_passe, role=:role";  //:nom, :email, etc pour eviter les injections SQL
        // préparer la requete
        
        $stmt = $this->conn->prepare($query);
        // hashage du mot de passe avant de le stocker
        $this->mot_de_passe = password_hash($this->mot_de_passe, PASSWORD_DEFAULT);
        // associer les valeurs aux paramètres de la requete 
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":mot_de_passe", $this->mot_de_passe);
        $stmt->bindParam(":role", $this->role);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
        // modifier un utilisateur, si le mot de passe est vide on ne le modifie pas
    public function modifier() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nom=:nom, email=:email, role=:role";
        
        if(!empty($this->mot_de_passe)) {
            $query .= ", mot_de_passe=:mot_de_passe";
        }
        
        $query .= " WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":nom", $this->nom);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":role", $this->role);
        $stmt->bindParam(":id", $this->id);
        // si le mot de passe n'est pas vide on le hash et on le met à jour
        if(!empty($this->mot_de_passe)) {
            $this->mot_de_passe = password_hash($this->mot_de_passe, PASSWORD_DEFAULT);
            $stmt->bindParam(":mot_de_passe", $this->mot_de_passe);
        }
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    // supprimer un utilisateur selon son id 
    public function supprimer() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?"; 
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    // méthode pour la connexion (vérifier email et mot de passe)
    public function connexion() {
        $query = "SELECT id, nom, email, mot_de_passe, role FROM " . $this->table_name . " WHERE email = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // si on trouve un utilisateur et que le mot de passe correspond
        if($row && password_verify($this->mot_de_passe, $row['mot_de_passe'])) {
            $this->id = $row['id'];
            $this->nom = $row['nom'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            return true;
        }
        return false;
    }
    // vérifier si un email existe déjà dans la base de données
    public function emailExiste() {
        $query = "SELECT id FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->email);
        $stmt->execute();
        
        if($stmt->rowCount() > 0) {
            return true;
        }
        return false;
    }
}
?>