<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-book"></i> Gestion des livres</h1>
    <a href="index.php?controller=livre&action=ajouter" class="btn btn-success">
        <i class="fas fa-plus"></i> Ajouter un livre
    </a>
</div>

<?php if(isset($_GET['message'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php
        switch($_GET['message']) {
            case 'supprime':
                echo "Livre supprimé avec succès !";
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
            case 'suppression':
                echo "Erreur lors de la suppression du livre.";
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
                <th>ID</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Genre</th>
                <th>Année</th>
                <th>Stock</th>
                <th>Disponibles</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($livres as $livre): ?>
                <tr>
                    <td><?php echo $livre['id']; ?></td>
                    <td>
                        <strong><?php echo htmlspecialchars($livre['titre']); ?></strong>
                        <?php if($livre['isbn']): ?>
                            <br><small class="text-muted">ISBN: <?php echo htmlspecialchars($livre['isbn']); ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?php echo htmlspecialchars($livre['auteur']); ?></td>
                    <td><?php echo htmlspecialchars($livre['genre']); ?></td>
                    <td><?php echo $livre['annee_publication']; ?></td>
                    <td><?php echo $livre['nombre_exemplaires']; ?></td>
                    <td><?php echo $livre['exemplaires_disponibles']; ?></td>
                    <td>
                        <?php if($livre['exemplaires_disponibles'] > 0): ?>
                            <span class="badge bg-success">Disponible</span>
                        <?php else: ?>
                            <span class="badge bg-danger">Rupture de stock</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div class="btn-group" role="group">
                            <a href="index.php?controller=livre&action=details&id=<?php echo $livre['id']; ?>" 
                               class="btn btn-info btn-sm" title="Voir détails">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="index.php?controller=livre&action=modifier&id=<?php echo $livre['id']; ?>" 
                               class="btn btn-warning btn-sm" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="index.php?controller=livre&action=supprimer&id=<?php echo $livre['id']; ?>" 
                               class="btn btn-danger btn-sm" title="Supprimer"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce livre ?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if(empty($livres)): ?>
    <div class="text-center">
        <p class="lead">Aucun livre dans la bibliothèque.</p>
        <a href="index.php?controller=livre&action=ajouter" class="btn btn-success">
            <i class="fas fa-plus"></i> Ajouter le premier livre
        </a>
    </div>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>