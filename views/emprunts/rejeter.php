<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-times"></i> Rejeter la demande d'emprunt</h1>
    <a href="index.php?controller=admin&action=demandesEmprunt" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour aux demandes
    </a>
</div>

<?php if(isset($erreur)): ?>
    <div class="alert alert-danger"><?php echo $erreur; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-danger text-white">
                <h5><i class="fas fa-exclamation-triangle"></i> Confirmation de rejet</h5>
            </div>
            <div class="card-body">
                <?php
                // Récupérer les détails de l'emprunt
                $this->emprunt->lireUn();
                $stmt = $this->emprunt->lireUn();
                ?>
                
                <div class="alert alert-warning">
                    <strong>Attention :</strong> Vous êtes sur le point de rejeter cette demande d'emprunt.
                </div>
                
                <div class="mb-3">
                    <strong>Détails de la demande :</strong>
                    <ul class="list-unstyled mt-2">
                        <li><strong>Livre :</strong> Information du livre sera affichée</li>
                        <li><strong>Utilisateur :</strong> Information de l'utilisateur sera affichée</li>
                        <li><strong>Date de demande :</strong> <?php echo date('d/m/Y H:i', strtotime($this->emprunt->date_demande)); ?></li>
                    </ul>
                </div>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="motif_rejet" class="form-label">Motif du rejet *</label>
                        <textarea class="form-control" id="motif_rejet" name="motif_rejet" rows="4" 
                                  placeholder="Veuillez expliquer la raison du rejet..." required></textarea>
                        <div class="form-text">Ce motif sera visible par l'utilisateur.</div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php?controller=admin&action=demandesEmprunt" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Annuler
                        </a>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-times"></i> Confirmer le rejet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>