<?php include 'views/layout/header.php'; ?>
<!-- page de connexion -->
<div class="row justify-content-center" 
       style="background-image: url('public/images/photo2.jpeg'); 
            background-size: cover; 
            background-position: center; 
            min-height: 100vh;
        ">
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0"><i class="fas fa-sign-in-alt"></i> Connexion</h4>
            </div>
            <div class="card-body">
                
                <?php if(isset($erreur)): ?>
                    <div class="alert alert-danger"><?php echo $erreur; ?></div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
                
                <hr>
                <div class="text-center">
                    <p>Pas encore de compte ? <a href="index.php?controller=auth&action=inscription">S'inscrire</a></p>
                </div>
                
                <div class="mt-3">
                    <small class="text-muted">
                        <strong>Comptes de test :</strong><br>
                        Admin: admin@library.com / password<br>
                        User: user@library.com / password
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'views/layout/footer.php'; ?>