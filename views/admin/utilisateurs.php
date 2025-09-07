<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-users"></i> Gestion des utilisateurs</h1>
</div>

<div class="table-responsive">
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Date d'inscription</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($utilisateurs as $utilisateur): ?>
                <tr>
                    <td><?php echo $utilisateur['id']; ?></td>
                    <td><?php echo htmlspecialchars($utilisateur['nom']); ?></td>
                    <td><?php echo htmlspecialchars($utilisateur['email']); ?></td>
                    <td>
                        <?php if($utilisateur['role'] == 'admin'): ?>
                            <span class="badge bg-warning">Administrateur</span>
                        <?php else: ?>
                            <span class="badge bg-primary">Utilisateur</span>
                        <?php endif; ?>
                    </td>
                    <td><?php echo date('d/m/Y H:i', strtotime($utilisateur['date_creation'])); ?></td>
                    <td>
                        <?php if($utilisateur['id'] != $_SESSION['utilisateur_id']): ?>
                            <div class="btn-group" role="group">
                                <button class="btn btn-info btn-sm" title="Voir profil">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-warning btn-sm" title="Modifier">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <?php if($utilisateur['role'] != 'admin'): ?>
                                    <button class="btn btn-danger btn-sm" title="Supprimer"
                                            onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <span class="badge bg-secondary">Vous</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php if(empty($utilisateurs)): ?>
    <div class="text-center">
        <p class="lead">Aucun utilisateur enregistré.</p>
    </div>
<?php endif; ?>

<?php include 'views/layout/footer.php'; ?>