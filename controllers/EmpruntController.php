<?php
require_once 'dao/DAO.php';
require_once 'models/Emprunt.php';
require_once 'models/Livre.php';
require_once 'controllers/AuthController.php';

// Contrôleur pour gérer les opérations liées aux emprunts
class EmpruntController {
    private $dao;
    private $emprunt;
    // Constructeur pour initialiser le DAO et le modèle Emprunt
    public function __construct() {
        $this->dao = new DAO();
        $this->emprunt = new Emprunt($this->dao->getConnection());
    }
    //  Méthode pour demander un emprunt de livre
    public function demander() {
        AuthController::verifierConnexion();
        // Vérifier si le livre est disponible avant de créer la demande
        if(isset($_GET['livre_id'])) {
            $livre = new Livre($this->dao->getConnection());
            $livre->id = $_GET['livre_id'];
            $livre->lireUn();
            
            if(!$livre->estDisponible()) {
                header("Location: index.php?controller=livre&action=details&id=" . $livre->id . "&erreur=rupture_stock");
                exit();
            }
            
            $this->emprunt->utilisateur_id = $_SESSION['utilisateur_id'];
            $this->emprunt->livre_id = $_GET['livre_id'];
            
            if($this->emprunt->creer()) {
                header("Location: index.php?controller=emprunt&action=mesEmprunts&message=demande_envoyee");
            } else {
                header("Location: index.php?controller=livre&action=details&id=" . $_GET['livre_id'] . "&erreur=demande_existante");
            }
        } else {
            header("Location: index.php?controller=livre&action=liste");
        }
    }

    public function mesEmprunts() {
        AuthController::verifierConnexion();
        
        $stmt = $this->emprunt->lireParUtilisateur($_SESSION['utilisateur_id']);
        $emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include 'views/emprunts/mes_emprunts.php';
    }

    public function accepter() {
        AuthController::verifierAdmin();
        
        if(isset($_GET['id'])) {
            $this->emprunt->id = $_GET['id'];
            $this->emprunt->lireUn();
            
            if($this->emprunt->accepter()) {
                header("Location: index.php?controller=admin&action=emprunts&message=accepte");
            } else {
                header("Location: index.php?controller=admin&action=emprunts&erreur=acceptation");
            }
        } else {
            header("Location: index.php?controller=admin&action=emprunts");
        }
    }

    public function rejeter() {
        AuthController::verifierAdmin();
        
        if(isset($_GET['id'])) {
            $this->emprunt->id = $_GET['id'];
            
            if($_POST) {
                $motif = $_POST['motif_rejet'];
                if($this->emprunt->rejeter($motif)) {
                    header("Location: index.php?controller=admin&action=emprunts&message=rejete");
                    exit();
                } else {
                    $erreur = "Erreur lors du rejet";
                }
            }
            
            $this->emprunt->lireUn();
            include 'views/emprunts/rejeter.php';
        } else {
            header("Location: index.php?controller=admin&action=emprunts");
        }
    }

    public function retourner() {
        AuthController::verifierAdmin();
        
        if(isset($_GET['id'])) {
            $this->emprunt->id = $_GET['id'];
            if($this->emprunt->retourner()) {
                header("Location: index.php?controller=admin&action=emprunts&message=retourne");
            } else {
                header("Location: index.php?controller=admin&action=emprunts&erreur=retour");
            }
        } else {
            header("Location: index.php?controller=admin&action=emprunts");
        }
    }
}
?>