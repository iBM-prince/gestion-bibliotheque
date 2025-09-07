<?php
// Démarrer la session pour gérer les utilisateurs connectés
session_start();

// Autoloader simple pour charger les classes automatiquement pour eviter les require_once répétitifs
spl_autoload_register(function ($class_name) {
    $directories = ['controllers/', 'models/', 'dao/'];
    foreach ($directories as $directory) {
        $file = $directory . $class_name . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Routeur simple basé sur les paramètres 'controller' et 'action' dans l'URL
$controller = isset($_GET['controller']) ? $_GET['controller'] : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'connexion';

// Redirection par défaut si on est connecté et qu'aucun controller n'est spécifié 
if(!isset($_GET['controller']) && isset($_SESSION['utilisateur_id'])) {
    if($_SESSION['utilisateur_role'] == 'admin') {
        header("Location: index.php?controller=admin&action=dashboard");
    } else {
        header("Location: index.php?controller=livre&action=liste");
    }
    exit();
}

// Gestion des routes et des actions associées 
try {
    // Instanciation des controllers et appel des méthodes en fonction des routes
    switch($controller) {
            // Routes pour l'authentification
        case 'auth':
            $authController = new AuthController();
            switch($action) {
                case 'connexion':
                    $authController->connexion();
                    break;
                case 'inscription':
                    $authController->inscription();
                    break;
                case 'deconnexion':
                    $authController->deconnexion();
                    break;
                default:
                    $authController->connexion();
            }
            break;
            // Routes pour la gestion des livres
        case 'livre':
            $livreController = new LivreController();
            switch($action) {
                case 'liste':
                    $livreController->liste();
                    break;
                case 'details':
                    $livreController->details();
                    break;
                case 'ajouter':
                    $livreController->ajouter();
                    break;
                case 'modifier':
                    $livreController->modifier();
                    break;
                case 'supprimer':
                    $livreController->supprimer();
                    break;
                default:
                    $livreController->liste();
            }
            break;
            // Routes pour la gestion des emprunts
        case 'emprunt':
            $empruntController = new EmpruntController();
            switch($action) {
                case 'demander':
                    $empruntController->demander();
                    break;
                case 'mesEmprunts':
                    $empruntController->mesEmprunts();
                    break;
                case 'accepter':
                    $empruntController->accepter();
                    break;
                case 'rejeter':
                    $empruntController->rejeter();
                    break;
                case 'retourner':
                    $empruntController->retourner();
                    break;
                default:
                    $empruntController->mesEmprunts();
            }
            break;
            // Routes réservées aux administrateurs
        case 'admin':
            $adminController = new AdminController();
            switch($action) {
                case 'dashboard':
                    $adminController->dashboard();
                    break;
                case 'livres':
                    $adminController->livres();
                    break;
                case 'utilisateurs':
                    $adminController->utilisateurs();
                    break;
                case 'emprunts':
                    $adminController->emprunts();
                    break;
                case 'demandesEmprunt':
                    $adminController->demandesEmprunt();
                    break;
                default:
                    $adminController->dashboard();
            }
            break;
            
        default:
            // Redirection par défaut si controller inconnu
            if(isset($_SESSION['utilisateur_id'])) {
                if($_SESSION['utilisateur_role'] == 'admin') {
                    header("Location: index.php?controller=admin&action=dashboard");
                } else {
                    header("Location: index.php?controller=livre&action=liste");
                }
            } else {
                header("Location: index.php?controller=auth&action=connexion");
            }
            exit();
    }
    // Gestion des erreurs 404 
} catch(Exception $e) {
    echo "Erreur: " . $e->getMessage();
}
?>
