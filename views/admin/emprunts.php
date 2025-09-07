<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-exchange-alt"></i> Tous les emprunts</h1>
</div>

<?php if(isset($_GET['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        switch($_GET['message']) {
            case 'accepte':
                echo "Emprunt accepté avec succès !";
                break;
            case 'rejete':
                echo "Demande d'emprunt rejetée.";
                break;
            case 'retourne':
                echo "Livre retourné avec succès !";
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
            case 'acceptation':
                echo "Erreur lors de l'acceptation de l'emprunt.";
                break;
            case 'retour':
                echo "Erreur lors du retour du livre.";
                break;
        }
        ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Filtres -->
<div class="card mb-3">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <input type="hidden" name="controller" value="admin">
            <input type="hidden" name="action" value="emprunts">
            
            <div class="col-md-3">
                <label for="statut" class="form-label">Statut</label>
                <select class="form-control" id="statut" name="statut">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'en_attente') ? 'selected' : ''; ?>>En attente</option>
                    <option value="accepte" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'accepte') ? 'selected' : ''; ?>>Accepté</option>
                    <option value="rejete" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'rejete') ? 'selected' : ''; ?>>Rejeté</option>
                    <option value="en_cours" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'en_cours') ? 'selected' : ''; ?>>En cours</option>
                    <option value="termine" <?php echo (isset($_GET['statut']) && $_GET['statut'] == 'termine') ? 'selected' : ''; ?>>Terminé</option>
                </select>
            </div>
            
            <div class="col-md-3">
                <label for="utilisateur" class="form-label">Utilisateur</label>
                <input type="text" class="form-control" id="utilisateur" name="utilisateur" 
                       value="<?php echo isset($_GET['utilisateur']) ? htmlspecialchars($_GET['utilisateur']) : ''; ?>"
                       placeholder="Nom de l'utilisateur">
            </div>
            
            <div class="col-md-3">
                <label for="livre" class="form-label">Livre</label>
                <input type="text" class="form-control" id="livre" name="livre" 
                       value="<?php echo isset($_GET['livre']) ? htmlspecialchars($_GET['livre']) : ''; ?>"
                       placeholder="Titre du livre">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Filtrer
                    </button>
                    <a href="index.php?controller=admin&action=emprunts" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Utilisateur</th>
                <th>Livre</th>
                <th>Date demande</th>
                <th>Date emprunt</th>
                <th>Date retour prévue</th>
                <th>Date retour effective</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($emprunts as $emprunt): ?>
                <tr>
                    <td><?php echo $emprunt['id']; ?></td>
                    <td><?php echo htmlspecialchars($emprunt['nom_utilisateur']); ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($emprunt['titre_livre']); ?></strong>
                        <br><small class="text-muted"><?php echo htmlspecialchars($emprunt['auteur']); ?></small>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($emprunt['date_demande'])); ?></td>
                    <td>
                        <?php echo $emprunt['date_emprunt'] ? date('d/m/Y', strtotime($emprunt['date_emprunt'])) : '-'; ?>
                    </td>
                    <td>
                        <?php 
                        if($emprunt['date_retour_prevue']) {
                            $date_retour = date('d/m/Y', strtotime($emprunt['date_retour_prevue']));
                            $is_late = (strtotime($emprunt['date_retour_prevue']) < time() && $emprunt['statut'] == 'accepte');
                            echo $is_late ? "<span class='text-danger'>$date_retour</span>" : $date_retour;
                        } else {
                            echo '-';
                        }
                        ?>
                    </td>
                    <td>
                        <?php echo $emprunt['date_retour_effective'] ? date('d/m/Y', strtotime($emprunt['date_retour_effective'])) : '-'; ?>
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
                        <div class="btn-group" role="group">
                            <?php if($emprunt['statut'] == 'en_attente'): ?>
                                <a href="index.php?controller=emprunt&action=accepter&id=<?php echo $emprunt['id']; ?>" 
                                   class="btn btn-success btn-sm" title="Accepter"
                                   onclick="return confirm('Accepter cette demande d\'emprunt ?')">
                                    <i class="fas fa-check"></i>
                                </a>
                                <a href="index.php?controller=emprunt&action=rejeter&id=<?php echo $emprunt['id']; ?>" 
                                   class="btn btn-danger btn-sm" title="Rejeter">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php elseif($emprunt['statut'] == 'accepte'): ?>
                                <a href="index.php?controller=emprunt&action=retourner&id=<?php echo $emprunt['id']; ?>" 
                                   class="btn btn-info btn-sm" title="Marquer comme retourné"
                                   onclick="return confirm('Marquer ce livre comme retourné ?')">
                                    <i class="fas fa-undo"></i>
                                </a>
                            <?php endif; ?>
                            
                            <?php if($emprunt['statut'] == 'rejete' && $emprunt['motif_rejet']): ?>
                                <button class="btn btn-warning btn-sm" title="Voir motif de rejet" 
                                        data-bs-toggle="modal" data-bs-target="#motifModal<?php echo $emprunt['id']; ?>">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <!-- Modal pour afficher le motif de rejet -->
                                <div class="modal fade" id="motifModal<?php echo $emprunt['id']; ?>" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Motif de rejet</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p><strong>Livre :</strong> <?php echo htmlspecialchars($emprunt['titre_livre']); ?></p>
                                                <p><strong>Utilisateur :</strong> <?php echo htmlspecialchars($emprunt['nom_utilisateur']); ?></p>
                                                <p><strong>Motif :</strong></p>
                                                <div class="alert alert-danger">
                                                    <?php echo nl2br(htmlspecialchars($emprunt['motif_rejet'])); ?>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fermer</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if(empty($emprunts)): ?>
    <div class="text-center">
        <p class="lead">Aucun emprunt trouvé.</p>
    </div>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>