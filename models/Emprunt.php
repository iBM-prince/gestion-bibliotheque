<?php
// models/Emprunt.php
// Modèle pour gérer les emprunts dans la base de données
class Emprunt {
    private $conn;
    private $table_name = "emprunts";

    public $id;
    public $utilisateur_id;
    public $livre_id;
    public $date_demande;
    public $date_emprunt;
    public $date_retour_prevue;
    public $date_retour_effective;
    public $statut;
    public $motif_rejet;
    // Constructeur avec la connexion à la base de données
    public function __construct($db) {
        $this->conn = $db;
    }
    // Méthodes pour CRUD (Create, Read, Update, Delete) et autres opérations sur les emprunts
    public function lire() {
        $query = "SELECT e.*, u.nom as nom_utilisateur, l.titre as titre_livre, l.auteur 
                  FROM " . $this->table_name . " e
                  LEFT JOIN utilisateurs u ON e.utilisateur_id = u.id
                  LEFT JOIN livres l ON e.livre_id = l.id
                  ORDER BY e.date_demande DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    // lire les emprunts d'un utilisateur spécifique 
    //sélectionne toutes les colonnes de la table des emprunts (e.*) + le titre et l’auteur du livre.
    //faiRE une jointure avec la table livres pour récupérer le titre et l’auteur.
    //ON filtre uniquement les emprunts de l’utilisateur donné.
    //LES résultats sont triés par date de demande décroissante (les plus récentes en premier).
    public function lireParUtilisateur($utilisateur_id) {
        $query = "SELECT e.*, l.titre as titre_livre, l.auteur 
                  FROM " . $this->table_name . " e
                  LEFT JOIN livres l ON e.livre_id = l.id
                  WHERE e.utilisateur_id = ?
                  ORDER BY e.date_demande DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $utilisateur_id);
        $stmt->execute();
        return $stmt;
    }

    public function lireUn() {
        $query = "SELECT e.*, u.nom as nom_utilisateur, l.titre as titre_livre, l.auteur 
                  FROM " . $this->table_name . " e
                  LEFT JOIN utilisateurs u ON e.utilisateur_id = u.id
                  LEFT JOIN livres l ON e.livre_id = l.id
                  WHERE e.id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        // si une ligne a été trouvé on remplit les propriétés de l'objet
        if($row) {
            $this->utilisateur_id = $row['utilisateur_id'];
            $this->livre_id = $row['livre_id'];
            $this->date_demande = $row['date_demande'];
            $this->date_emprunt = $row['date_emprunt'];
            $this->date_retour_prevue = $row['date_retour_prevue'];
            $this->date_retour_effective = $row['date_retour_effective'];
            $this->statut = $row['statut'];
            $this->motif_rejet = $row['motif_rejet'];
            return true;
        }
        return false;
    }

    public function creer() {
        // Vérifier si l'utilisateur n'a pas déjà une demande en cours pour ce livre
        $query_check = "SELECT id FROM " . $this->table_name . " 
                        WHERE utilisateur_id = ? AND livre_id = ? 
                        AND statut IN ('en_attente', 'accepte', 'en_cours')";
        $stmt_check = $this->conn->prepare($query_check);
        $stmt_check->bindParam(1, $this->utilisateur_id);
        $stmt_check->bindParam(2, $this->livre_id);
        $stmt_check->execute();
        
        if($stmt_check->rowCount() > 0) {
            return false; // Demande déjà existante
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  SET utilisateur_id=:utilisateur_id, livre_id=:livre_id, statut='en_attente'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":utilisateur_id", $this->utilisateur_id);
        $stmt->bindParam(":livre_id", $this->livre_id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    // Accepter une demande d'emprunt : met à jour le statut, la date d'emprunt et la date de retour prévue, et diminue le stock du livre
    public function accepter() {
        $this->conn->beginTransaction();
        
        try {
            // Mettre à jour le statut de l'emprunt
            $query = "UPDATE " . $this->table_name . " 
                      SET statut='accepte', date_emprunt=CURDATE(), 
                          date_retour_prevue=DATE_ADD(CURDATE(), INTERVAL 14 DAY)
                      WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $this->id);
            $stmt->execute();
            
            // Diminuer le stock du livre
            $livre = new Livre($this->conn);
            $livre->id = $this->livre_id;
            $livre->diminuerStock();
            
            $this->conn->commit();
            return true;
        } catch(Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
    // Rejeter une demande d'emprunt avec un motif
    public function rejeter($motif) {
        $query = "UPDATE " . $this->table_name . " 
                  SET statut='rejete', motif_rejet=:motif_rejet 
                  WHERE id=:id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":motif_rejet", $motif);
        $stmt->bindParam(":id", $this->id);
        
        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    // Retourner un livre : met à jour le statut, la date de retour effective, et augmente le stock du livre
    public function retourner() {
        $this->conn->beginTransaction();
        
        try {
            // Mettre à jour le statut de l'emprunt
            $query = "UPDATE " . $this->table_name . " 
                      SET statut='termine', date_retour_effective=CURDATE()
                      WHERE id=?";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(1, $this->id);
            $stmt->execute();
            
            // Augmenter le stock du livre
            $livre = new Livre($this->conn);
            $livre->id = $this->livre_id;
            $livre->augmenterStock();
            
            $this->conn->commit();
            return true;
        } catch(Exception $e) {
            $this->conn->rollback();
            return false;
        }
    }
    // Lire toutes les demandes d'emprunt en attente (pour les admins)
    public function lireDemandesEnAttente() {
        $query = "SELECT e.*, u.nom as nom_utilisateur, l.titre as titre_livre, l.auteur 
                  FROM " . $this->table_name . " e
                  LEFT JOIN utilisateurs u ON e.utilisateur_id = u.id
                  LEFT JOIN livres l ON e.livre_id = l.id
                  WHERE e.statut = 'en_attente'
                  ORDER BY e.date_demande ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>