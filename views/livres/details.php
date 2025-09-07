<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-book-open"></i> Détails du livre</h1>
    <a href="index.php?controller=livre&action=liste" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour au catalogue
    </a>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <h3 class="card-title"><?php echo htmlspecialchars($this->livre->titre); ?></h3>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Auteur:</strong></div>
                    <div class="col-sm-9"><?php echo htmlspecialchars($this->livre->auteur); ?></div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>ISBN:</strong></div>
                    <div class="col-sm-9"><?php echo htmlspecialchars($this->livre->isbn); ?></div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Genre:</strong></div>
                    <div class="col-sm-9"><?php echo htmlspecialchars($this->livre->genre); ?></div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Année de publication:</strong></div>
                    <div class="col-sm-9"><?php echo $this->livre->annee_publication; ?></div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Disponibilité:</strong></div>
                    <div class="col-sm-9">
                        <?php if($this->livre->exemplaires_disponibles > 0): ?>
                            <span class="badge badge-disponible">
                                <?php echo $this->livre->exemplaires_disponibles; ?> sur <?php echo $this->livre->nombre_exemplaires; ?> disponible(s)
                            </span>
                        <?php else: ?>
                            <span class="badge badge-rupture">Rupture de stock</span>
                        <?php endif; ?>
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-sm-3"><strong>Description:</strong></div>
                    <div class="col-sm-9"><?php echo nl2br(htmlspecialchars($this->livre->description)); ?></div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-bookmark"></i> Actions</h5>
            </div>
            <div class="card-body">
                <?php if($this->livre->exemplaires_disponibles > 0): ?>
                    <a href="index.php?controller=emprunt&action=demander&livre_id=<?php echo $this->livre->id; ?>" 
                       class="btn btn-success w-100 mb-2"
                       onclick="return confirm('Voulez-vous demander l\'emprunt de ce livre ?')">
                        <i class="fas fa-bookmark"></i> Demander l'emprunt
                    </a>
                <?php else: ?>
                    <button class="btn btn-secondary w-100 mb-2" disabled>
                        <i class="fas fa-times"></i> Livre indisponible
                    </button>
                    <div class="alert alert-warning">
                        <small><i class="fas fa-exclamation-triangle"></i> Ce livre est actuellement en rupture de stock.</small>
                    </div>
                <?php endif; ?>
                
                <?php if(AuthController::estAdmin()): ?>
                    <hr>
                    <h6>Actions administrateur:</h6>
                    <a href="index.php?controller=livre&action=modifier&id=<?php echo $this->livre->id; ?>" 
                       class="btn btn-warning btn-sm w-100 mb-1">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="index.php?controller=livre&action=supprimer&id=<?php echo $this->livre->id; ?>" 
                       class="btn btn-danger btn-sm w-100"
                       onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>