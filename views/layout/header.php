<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Système de Gestion de Bibliothèque</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
        }
        .badge-disponible {
            background-color: #28a745;
        }
        .badge-rupture {
            background-color: #dc3545;
        }
        .sidebar {
            min-height: calc(100vh - 56px);
            background-color: #f8f9fa;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-book"></i> Bibliothèque
            </a>
            <!-- si le role c'est admin on affiche un bonjour + le nom, le role  et un lien de deconnexion -->
            <?php if(isset($_SESSION['utilisateur_id'])): ?>
                <div class="navbar-nav ms-auto">
                    <span class="navbar-text me-3">
                        Bonjour, <?php echo htmlspecialchars($_SESSION['utilisateur_nom']); ?>
                        <?php if($_SESSION['utilisateur_role'] == 'admin'): ?>
                            <span class="badge bg-warning">Admin</span>
                        <?php endif; ?>
                    </span>
                    <a class="nav-link" href="index.php?controller=auth&action=deconnexion">
                        <i class="fas fa-sign-out-alt"></i> Déconnexion
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </nav>

    <?php if(isset($_SESSION['utilisateur_id'])): ?>
        <div class="container-fluid">
            <div class="row">
                <nav class="col-md-2 d-md-block sidebar">
                    <div class="position-sticky pt-3">
                        <ul class="nav flex-column">
                            <?php if($_SESSION['utilisateur_role'] == 'admin'): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?controller=admin&action=dashboard">
                                        <i class="fas fa-tachometer-alt"></i> Dashboard
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?controller=admin&action=livres">
                                        <i class="fas fa-book"></i> Gestion Livres
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?controller=admin&action=utilisateurs">
                                        <i class="fas fa-users"></i> Utilisateurs
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?controller=admin&action=demandesEmprunt">
                                        <i class="fas fa-clock"></i> Demandes d'emprunt
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?controller=admin&action=emprunts">
                                        <i class="fas fa-exchange-alt"></i> Tous les emprunts
                                    </a>
                                </li>
                            <?php else: ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?controller=livre&action=liste">
                                        <i class="fas fa-list"></i> Catalogue
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" href="index.php?controller=emprunt&action=mesEmprunts">
                                        <i class="fas fa-bookmark"></i> Mes emprunts
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>
                </nav>
                <main class="col-md-10 ms-sm-auto px-md-4">
    <?php else: ?>
        <div class="container mt-4">
    <?php endif; ?>