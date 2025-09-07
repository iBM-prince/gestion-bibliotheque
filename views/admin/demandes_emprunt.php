<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-clock"></i> Demandes d'emprunt en attente</h1>
</div>

<?php if(isset($_GET['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        switch($_GET['message']) {
            case 'accepte':
                echo "Demande d'emprunt acceptée avec succès !";
                break;
            case 'rejete':
                echo "Demande d'emprunt rejetée.";
                break;
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Utilisateur</th>
                <th>Livre</th>
                <th>Auteur</th>
                <th>Date demande</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($demandes as $demande): ?>
                <tr>
                    <td><?php echo htmlspecialchars($demande['nom_utilisateur']); ?></td>
                    <td><?php echo htmlspecialchars($demande['titre_livre']); ?></td>
                    <td><?php echo htmlspecialchars($demande['auteur']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($demande['date_demande'])); ?></td>
                    <td>
                        <a href="index.php?controller=emprunt&action=accepter&id=<?php echo $demande['id']; ?>" 
                           class="btn btn-success btn-sm"
                           onclick="return confirm('Accepter cette demande d\'emprunt ?')">
                            <i class="fas fa-check"></i> Accepter
                        </a>
                        <a href="index.php?controller=emprunt&action=rejeter&id=<?php echo $demande['id']; ?>" 
                           class="btn btn-danger btn-sm">
                            <i class="fas fa-times"></i> Rejeter
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if(empty($demandes)): ?>
    <div class="text-center">
        <p class="lead">Aucune demande d'emprunt en attente.</p>
    </div>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>