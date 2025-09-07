<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-bookmark"></i> Mes emprunts</h1>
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

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Livre</th>
                <th>Auteur</th>
                <th>Date demande</th>
                <th>Date emprunt</th>
                <th>Date retour prévue</th>
                <th>Statut</th>
                <th>Motif rejet</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($emprunts as $emprunt): ?>
                <tr>
                    <td><?php echo htmlspecialchars($emprunt['titre_livre']); ?></td>
                    <td><?php echo htmlspecialchars($emprunt['auteur']); ?></td>
                    <td><?php echo date('d/m/Y H:i', strtotime($emprunt['date_demande'])); ?></td>
                    <td>
                        <?php echo $emprunt['date_emprunt'] ? date('d/m/Y', strtotime($emprunt['date_emprunt'])) : '-'; ?>
                    </td>
                    <td>
                        <?php echo $emprunt['date_retour_prevue'] ? date('d/m/Y', strtotime($emprunt['date_retour_prevue'])) : '-'; ?>
                    </td>
                    <td>
                        <?php
                        $badges = [
                            'en_attente' => 'warning',
                            'accepte' => 'success',
                            'rejete' => 'danger',
                            'en_cours' => 'info',
                            'termine' => 'secondary'
                        ];
                        $statuts = [
                            'en_attente' => 'En attente',
                            'accepte' => 'Accepté',
                            'rejete' => 'Rejeté',
                            'en_cours' => 'En cours',
                            'termine' => 'Terminé'
                        ];
                        ?>
                        <span class="badge bg-<?php echo $badges[$emprunt['statut']]; ?>">
                            <?php echo $statuts[$emprunt['statut']]; ?>
                        </span>
                    </td>
                    <td>
                        <?php echo $emprunt['motif_rejet'] ? htmlspecialchars($emprunt['motif_rejet']) : '-'; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if(empty($emprunts)): ?>
    <div class="text-center">
        <p class="lead">Vous n'avez aucun emprunt.</p>
        <a href="index.php?controller=livre&action=liste" class="btn btn-primary">
            <i class="fas fa-book"></i> Parcourir le catalogue
        </a>
    </div>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>