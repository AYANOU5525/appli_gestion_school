<?php require_once 'includes/header.php'; ?>

<div class="row">
    <div class="col-12">
        <div class="alert alert-info">
            <h4>Test des Menus Déroulants</h4>
            <p>Cette page permet de tester le bon fonctionnement des menus déroulants dans la navigation.</p>
            <p><strong>Instructions :</strong> Cliquez sur les différents modules dans le menu de navigation pour vérifier que les listes déroulantes s'ouvrent correctement.</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Modules à tester</h5>
            </div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">
                        <i class="bi bi-people-fill text-primary"></i>
                        <strong>Étudiants</strong> - Liste et Ajout
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-person-workspace text-success"></i>
                        <strong>Enseignants</strong> - Liste et Ajout
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-book text-warning"></i>
                        <strong>Matières & Classes</strong> - Matières et Classes
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-journal-text text-info"></i>
                        <strong>Bulletins</strong> - Liste et Ajout
                    </li>
                    <li class="list-group-item">
                        <i class="bi bi-cash-stack text-danger"></i>
                        <strong>Finances</strong> - Paiements et Dépenses
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Fonctionnalités attendues</h5>
            </div>
            <div class="card-body">
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i>
                    <strong>Menus déroulants fonctionnels</strong>
                </div>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i>
                    <strong>Navigation responsive</strong>
                </div>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i>
                    <strong>Interface moderne avec Bootstrap 5</strong>
                </div>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i>
                    <strong>Styles personnalisés appliqués</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12 text-center">
        <a href="index.php" class="btn btn-primary">
            <i class="bi bi-house"></i> Retour à l'accueil
        </a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
