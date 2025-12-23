<?php require_once 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <div class="jumbotron bg-light p-5 rounded">
            <h1 class="display-4">Bienvenue dans le Système de Gestion de <br> l'École Supérieur des Arts et de la Mode</h1>
            <p class="lead">Gérez efficacement vos étudiants, enseignants, notes et finances en un seul endroit.</p>
            <hr class="my-4">
            <p>Utilisez le menu de navigation ci-dessus pour accéder aux différentes fonctionnalités du système.</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-2">Étudiants</h5>
                <p class="card-text">Gestion des profils étudiants</p>
                <a href="etudiants/etudiant_liste.php" class="btn btn-primary">Accéder</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-person-workspace text-success" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-2">Enseignants</h5>
                <p class="card-text">Gestion du personnel enseignant</p>
                <a href="enseignants/enseignant_liste.php" class="btn btn-success">Accéder</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-journal-text text-warning" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-2">Bulletins</h5>
                <p class="card-text">Gestion des notes et bulletins</p>
                <a href="bulletins/bulletin_liste.php" class="btn btn-warning">Accéder</a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-cash-stack text-info" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-2">Finances</h5>
                <p class="card-text">Suivi des paiements et dépenses</p>
                <a href="finances/paiement_liste.php" class="btn btn-info">Accéder</a>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card text-center">
            <div class="card-body">
                <i class="bi bi-book text-danger" style="font-size: 3rem;"></i>
                <h5 class="card-title mt-2">Classes de Licence</h5>
                <p class="card-text">Gestion des 3 niveaux de licence en stylisme et modélisme</p>
                <div class="d-grid gap-2">
                    <a href="matieres_classes/classe_liste.php" class="btn btn-danger">Gérer les Classes</a>
                    <a href="matieres_classes/init_classes.php" class="btn btn-outline-danger">Initialiser les Classes</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>