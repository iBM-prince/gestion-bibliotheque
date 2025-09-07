<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-plus"></i> Ajouter un livre</h1>
    <a href="index.php?controller=admin&action=livres" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> Retour à la liste
    </a>
</div>

<?php if(isset($erreur)): ?>
    <div class="alert alert-danger"><?php echo $erreur; ?></div>
<?php endif; ?>

<?php if(isset($succes)): ?>
    <div class="alert alert-success"><?php echo $succes; ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="titre" class="form-label">Titre *</label>
                                <input type="text" class="form-control" id="titre" name="titre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="auteur" class="form-label">Auteur *</label>
                                <input type="text" class="form-control" id="auteur" name="auteur" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="isbn" class="form-label">ISBN</label>
                                <input type="text" class="form-control" id="isbn" name="isbn">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre</label>
                                <select class="form-control" id="genre" name="genre">
                                    <option value="">Sélectionner un genre</option>
                                    <option value="Fiction">Fiction</option>
                                    <option value="Science-Fiction">Science-Fiction</option>
                                    <option value="Philosophie">Philosophie</option>
                                    <option value="Classique">Classique</option>
                                    <option value="Histoire">Histoire</option>
                                    <option value="Biographie">Biographie</option>
                                    <option value="Essai">Essai</option>
                                    <option value="Poésie">Poésie</option>
                                    <option value="Théâtre">Théâtre</option>
                                    <option value="Autre">Autre</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="annee_publication" class="form-label">Année de publication</label>
                                <input type="number" class="form-control" id="annee_publication" name="annee_publication" 
                                       min="1000" max="<?php echo date('Y'); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombre_exemplaires" class="form-label">Nombre d'exemplaires *</label>
                                <input type="number" class="form-control" id="nombre_exemplaires" name="nombre_exemplaires" 
                                       min="1" value="1" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save"></i> Ajouter le livre
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>