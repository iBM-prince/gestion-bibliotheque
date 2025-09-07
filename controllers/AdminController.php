<?php
require_once 'dao/DAO.php';
require_once 'models/Livre.php';
require_once 'models/Utilisateur.php';
require_once 'models/Emprunt.php';
require_once 'controllers/AuthController.php';


class AdminController {
    private $dao;

    public function __construct() {
        $this->dao = new DAO();
    }
    //on  vérifie que l'utilisateur est admin puis on affiche le nombre de livres, d'utilisateurs, d'emprunts et de demandes en attente
    public function dashboard() {
        AuthController::verifierAdmin();
        
        // Statistiques pour le tableau de bord admin 
        $livre = new Livre($this->dao->getConnection());
        $utilisateur = new Utilisateur($this->dao->getConnection());
        $emprunt = new Emprunt($this->dao->getConnection());
        
        $stmt_livres = $livre->lire();
        $total_livres = $stmt_livres->rowCount();
        
        $stmt_utilisateurs = $utilisateur->lire();
        $total_utilisateurs = $stmt_utilisateurs->rowCount();
        
        $stmt_emprunts = $emprunt->lire();
        $total_emprunts = $stmt_emprunts->rowCount();
        
        $stmt_demandes = $emprunt->lireDemandesEnAttente();
        $demandes_attente = $stmt_demandes->rowCount();
        
        include 'views/admin/dashboard.php';
    }
    // on verifie que l'utilisateur est admin on recupere tout les livres via le model livre et on les affiche dans la vue livres.php
    public function livres() {
        AuthController::verifierAdmin();
        
        $livre = new Livre($this->dao->getConnection());
        $stmt = $livre->lire();
        $livres = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include 'views/admin/livres.php';
    }
    // on verifie que l'utilisateur est admin on recupere tout les utilisateurs via le model utilisateur et on les affiche dans la vue utilisateurs.php
    public function utilisateurs() {
        AuthController::verifierAdmin();
        
        $utilisateur = new Utilisateur($this->dao->getConnection());
        $stmt = $utilisateur->lire();
        $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include 'views/admin/utilisateurs.php';
    }
    // on verifie que l'utilisateur est admin on recupere tout les emprunts via le model emprunt et on les affiche dans la vue emprunts.php
    public function emprunts() {
        AuthController::verifierAdmin();
        
        $emprunt = new Emprunt($this->dao->getConnection());
        $stmt = $emprunt->lire();
        $emprunts = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include 'views/admin/emprunts.php';
    }
    // on verifie que l'utilisateur est admin on recupere tout les demandes d'emprunt en attente via le model emprunt et on les affiche dans la vue demandes_emprunt.php
    public function demandesEmprunt() {
        AuthController::verifierAdmin();
        
        $emprunt = new Emprunt($this->dao->getConnection());
        $stmt = $emprunt->lireDemandesEnAttente();
        $demandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        include 'views/admin/demandes_emprunt.php';
    }
}
?>