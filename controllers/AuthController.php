<?php

require_once 'dao/DAO.php';
require_once 'models/Utilisateur.php';

class AuthController {
    private $dao;
    private $utilisateur;
    
    // Constructeur pour initialiser le DAO et le modèle Utilisateur 
    public function __construct() {
        $this->dao = new DAO();
        $this->utilisateur = new Utilisateur($this->dao->getConnection());
    }
    // Méthode pour gérer la connexion des utilisateurs
    public function connexion() {
        if($_POST) {
            $this->utilisateur->email = $_POST['email'];
            $this->utilisateur->mot_de_passe = $_POST['mot_de_passe'];
            
            if($this->utilisateur->connexion()) {
                $_SESSION['utilisateur_id'] = $this->utilisateur->id;
                $_SESSION['utilisateur_nom'] = $this->utilisateur->nom;
                $_SESSION['utilisateur_role'] = $this->utilisateur->role;
                
                if($this->utilisateur->role == 'admin') {
                    header("Location: index.php?controller=admin&action=dashboard");
                } else {
                    header("Location: index.php?controller=livre&action=liste");
                }
                exit();
            } else {
                $erreur = "Email ou mot de passe incorrect";
            }
        }
        
        include 'views/auth/connexion.php';
    }
    // Méthode pour gérer l'inscription des nouveaux utilisateurs
    public function inscription() {
        if($_POST) {
            $this->utilisateur->nom = $_POST['nom'];
            $this->utilisateur->email = $_POST['email'];
            $this->utilisateur->mot_de_passe = $_POST['mot_de_passe'];
            $this->utilisateur->role = 'user';
            
            if(!$this->utilisateur->emailExiste()) {
                if($this->utilisateur->creer()) {
                    $succes = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                } else {
                    $erreur = "Erreur lors de l'inscription";
                }
            } else {
                $erreur = "Cet email est déjà utilisé";
            }
        }
        
        include 'views/auth/inscription.php';
    }
    // Méthode pour gérer la déconnexion des utilisateurs
    public function deconnexion() {
        session_destroy();
        header("Location: index.php?controller=auth&action=connexion");
        exit();
    }
    // Méthodes utilitaires pour vérifier l'état de connexion et les rôles des utilisateurs 
    public static function estConnecte() {
        return isset($_SESSION['utilisateur_id']);
    }
    // Vérifie si l'utilisateur connecté est un administrateur
    public static function estAdmin() {
        return isset($_SESSION['utilisateur_role']) && $_SESSION['utilisateur_role'] == 'admin';
    }
    // Redirige vers la page de connexion si l'utilisateur n'est pas connecté
    public static function verifierConnexion() {
        if(!self::estConnecte()) {
            header("Location: index.php?controller=auth&action=connexion");
            exit();
        }
    }
    // Redirige vers la liste des livres si l'utilisateur connecté n'est pas un administrateur
    public static function verifierAdmin() {
        self::verifierConnexion();
        if(!self::estAdmin()) {
            header("Location: index.php?controller=livre&action=liste");
            exit();
        }
    }
}
?>