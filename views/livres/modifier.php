<?php include 'views/layout/header.php'; ?>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2"><i class="fas fa-edit"></i> Modifier le livre</h1>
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
                                <input type="text" class="form-control" id="titre" name="titre" 
                                       value="<?php echo htmlspecialchars($this->livre->titre); ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="auteur" class="form-label">Auteur *</label>
                                <input type="text" class="form-control" id="auteur" name="auteur" 
                                       value="<?php echo htmlspecialchars($this->livre->auteur); ?>" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="isbn" class="form-label">ISBN</label>
                                <input type="text" class="form-control" id="isbn" name="isbn" 
                                       value="<?php echo htmlspecialchars($this->livre->isbn); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="genre" class="form-label">Genre</label>
                                <select class="form-control" id="genre" name="genre">
                                    <option value="">Sélectionner un genre</option>
                                    <?php
                                    $genres = ['Fiction', 'Science-Fiction', 'Philosophie', 'Classique', 'Histoire', 'Biographie', 'Essai', 'Poésie', 'Théâtre', 'Autre'];
                                    foreach($genres as $genre) {
                                        $selected = ($this->livre->genre == $genre) ? 'selected' : '';
                                        echo "<option value=\"$genre\" $selected>$genre</option>";
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="annee_publication" class="form-label">Année de publication</label>
                                <input type="number" class="form-control" id="annee_publication" name="annee_publication" 
                                       value="<?php echo $this->livre->annee_publication; ?>"
                                       min="1000" max="<?php echo date('Y'); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="nombre_exemplaires" class="form-label">Nombre d'exemplaires *</label>
                                <input type="number" class="form-control" id="nombre_exemplaires" name="nombre_exemplaires" 
                                       value="<?php echo $this->livre->nombre_exemplaires; ?>" min="1" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="exemplaires_disponibles" class="form-label">Exemplaires disponibles *</label>
                                <input type="number" class="form-control" id="exemplaires_disponibles" name="exemplaires_disponibles" 
                                       value="<?php echo $this->livre->exemplaires_disponibles; ?>" min="0" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($this->livre->description); ?></textarea>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save"></i> Modifier le livre
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>