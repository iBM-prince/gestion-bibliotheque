<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-tachometer-alt"></i> Dashboard Administrateur</h1>
</div>

<div class="row">
    <!-- Carte affichant le nombre total de livres -->
    <div class="col-md-3">
        <div class="card text-white bg-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_livres; ?></h4>
                        <p>Livres</p>
                    </div>
                    <div>
                        <i class="fas fa-book fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="index.php?controller=admin&action=livres" class="text-white">
                    Voir tous <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- Carte affichant le nombre total d'Utilisateurs -->
    <div class="col-md-3">
        <div class="card text-white bg-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_utilisateurs; ?></h4>
                        <p>Utilisateurs</p>
                    </div>
                    <div>
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="index.php?controller=admin&action=utilisateurs" class="text-white">
                    Voir tous <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- Carte affichant le nombre total d'Emprunts -->
    <div class="col-md-3">
        <div class="card text-white bg-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $total_emprunts; ?></h4>
                        <p>Emprunts</p>
                    </div>
                    <div>
                        <i class="fas fa-exchange-alt fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="index.php?controller=admin&action=emprunts" class="text-white">
                    Voir tous <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    <!-- Carte affichant les demandes en attente -->
    <div class="col-md-3">
        <div class="card text-white bg-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4><?php echo $demandes_attente; ?></h4>
                        <p>Demandes en attente</p>
                    </div>
                    <div>
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <a href="index.php?controller=admin&action=demandesEmprunt" class="text-white">
                    Traiter <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-clock"></i> Demandes d'emprunt récentes</h5>
            </div>
            <div class="card-body">
                <?php if($demandes_attente > 0): ?>
                    <p>Il y a <strong><?php echo $demandes_attente; ?></strong> demande(s) d'emprunt en attente de traitement.</p>
                    <a href="index.php?controller=admin&action=demandesEmprunt" class="btn btn-warning">
                        <i class="fas fa-tasks"></i> Traiter les demandes
                    </a>
                <?php else: ?>
                    <p class="text-muted">Aucune demande d'emprunt en attente.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>