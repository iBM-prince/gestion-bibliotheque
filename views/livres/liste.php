<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-book"></i> Catalogue des livres</h1>
</div>

<?php if(isset($_GET['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        switch($_GET['message']) {
            case 'demande_envoyee':
                echo "Votre demande d'emprunt a été envoyée avec succès !";
                break;
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if(isset($_GET['erreur'])): ?>
    <div class="alert alert-danger alert-dismissible fade show">
        <?php
        switch($_GET['erreur']) {
            case 'rupture_stock':
                echo "Ce livre n'est plus disponible actuellement.";
                break;
            case 'demande_existante':
                echo "Vous avez déjà une demande en cours pour ce livre.";
                break;
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="row">
    <?php foreach($livres as $livre): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <h5 class="card-title"><?php echo htmlspecialchars($livre['titre']); ?></h5>
                    <p class="card-text">
                        <strong>Auteur:</strong> <?php echo htmlspecialchars($livre['auteur']); ?><br>
                        <strong>Genre:</strong> <?php echo htmlspecialchars($livre['genre']); ?><br>
                        <strong>Année:</strong> <?php echo $livre['annee_publication']; ?>
                    </p>
                    
                    <div class="mb-2">
                        <?php if($livre['exemplaires_disponibles'] > 0): ?>
                            <span class="badge badge-disponible">
                                <?php echo $livre['exemplaires_disponibles']; ?> disponible(s)
                            </span>
                        <?php else: ?>
                            <span class="badge badge-rupture">Rupture de stock</span>
                        <?php endif; ?>
                    </div>
                    
                    <p class="card-text">
                        <small class="text-muted">
                            <?php echo substr(htmlspecialchars($livre['description']), 0, 100); ?>...
                        </small>
                    </p>
                </div>
                <div class="card-footer">
                    <a href="index.php?controller=livre&action=details&id=<?php echo $livre['id']; ?>" 
                       class="btn btn-primary btn-sm">
                        <i class="fas fa-eye"></i> Voir détails
                    </a>
                    
                    <?php if($livre['exemplaires_disponibles'] > 0): ?>
                        <a href="index.php?controller=emprunt&action=demander&livre_id=<?php echo $livre['id']; ?>" 
                           class="btn btn-success btn-sm"
                           onclick="return confirm('Voulez-vous demander l\'emprunt de ce livre ?')">
                            <i class="fas fa-bookmark"></i> Emprunter
                        </a>
                    <?php else: ?>
                        <button class="btn btn-secondary btn-sm" disabled>
                            <i class="fas fa-times"></i> Indisponible
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php if(empty($livres)): ?>
    <div class="text-center">
        <p class="lead">Aucun livre disponible dans le catalogue.</p>
    </div>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>