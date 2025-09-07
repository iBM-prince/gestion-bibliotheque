<?php
require_once 'dao/DAO.php';
require_once 'models/Livre.php';
require_once 'controllers/AuthController.php';

// Contrôleur pour gérer les opérations liées aux livres 
class LivreController {
    private $dao;
    private $livre;
    // Constructeur pour initialiser le DAO et le modèle Livre
    public function __construct() {
        $this->dao = new DAO();
        $this->livre = new Livre($this->dao->getConnection());
    }
    // Méthode pour afficher la liste des livres
    public function liste() {
        AuthController::verifierConnexion();
        //  Récupérer tous les livres depuis la base de données
        $stmt = $this->livre->lire();
        $livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include 'views/livres/liste.php';
    }
    //  Méthode pour afficher les détails d'un livre spécifique 
    public function details() {
        AuthController::verifierConnexion();
        
        if(isset($_GET['id'])) {
            $this->livre->id = $_GET['id'];
            if($this->livre->lireUn()) {
                include 'views/livres/details.php';
            } else {
                header("Location: index.php?controller=livre&action=liste");
            }
        } else {
            header("Location: index.php?controller=livre&action=liste");
        }
    }
    // Méthode pour ajouter un nouveau livre (accessible uniquement aux admins)
    public function ajouter() {
        AuthController::verifierAdmin();
        
        if($_POST) {
            $this->livre->titre = $_POST['titre'];
            $this->livre->auteur = $_POST['auteur'];
            $this->livre->isbn = $_POST['isbn'];
            $this->livre->genre = $_POST['genre'];
            $this->livre->annee_publication = $_POST['annee_publication'];
            $this->livre->nombre_exemplaires = $_POST['nombre_exemplaires'];
            $this->livre->exemplaires_disponibles = $_POST['nombre_exemplaires'];
            $this->livre->description = $_POST['description'];
            
            if($this->livre->creer()) {
                $succes = "Livre ajouté avec succès";
            } else {
                $erreur = "Erreur lors de l'ajout du livre";
            }
        }
        
        include 'views/livres/ajouter.php';
    }

    public function modifier() {
        AuthController::verifierAdmin();
        
        if(isset($_GET['id'])) {
            $this->livre->id = $_GET['id'];
            
            if($_POST) {
                $this->livre->titre = $_POST['titre'];
                $this->livre->auteur = $_POST['auteur'];
                $this->livre->isbn = $_POST['isbn'];
                $this->livre->genre = $_POST['genre'];
                $this->livre->annee_publication = $_POST['annee_publication'];
                $this->livre->nombre_exemplaires = $_POST['nombre_exemplaires'];
                $this->livre->exemplaires_disponibles = $_POST['exemplaires_disponibles'];
                $this->livre->description = $_POST['description'];
                
                if($this->livre->modifier()) {
                    $succes = "Livre modifié avec succès";
                } else {
                    $erreur = "Erreur lors de la modification du livre";
                }
            }
            
            $this->livre->lireUn();
            include 'views/livres/modifier.php';
        } else {
            header("Location: index.php?controller=admin&action=livres");
        }
    }

    public function supprimer() {
        AuthController::verifierAdmin();
        
        if(isset($_GET['id'])) {
            $this->livre->id = $_GET['id'];
            if($this->livre->supprimer()) {
                header("Location: index.php?controller=admin&action=livres&message=supprime");
            } else {
                header("Location: index.php?controller=admin&action=livres&erreur=suppression");
            }
        } else {
            header("Location: index.php?controller=admin&action=livres");
        }
    }
}
?>