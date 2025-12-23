<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérification de connexion
if (!isset($_SESSION['user_id'])) {
    header('Location: /Gestion_ecole/login.php');
    exit();
}

// Détection du chemin de base pour les liens
$current_dir = dirname($_SERVER['PHP_SELF']);
$base_url = (strpos($current_dir, 'etudiants') !== false ||
    strpos($current_dir, 'enseignants') !== false ||
    strpos($current_dir, 'matieres_classes') !== false ||
    strpos($current_dir, 'bulletins') !== false ||
    strpos($current_dir, 'finances') !== false ||
    strpos($current_dir, 'filieres') !== false ||
    strpos($current_dir, 'niveaux') !== false ||
    strpos($current_dir, 'parcours') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion Scolaire</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?>assets/css/style.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?= $base_url ?>index.php">
                <i class="bi bi-mortarboard-fill me-2"></i>ESAMOD
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="etudiantsDropdown" role="button" data-bs-toggle="dropdown">
                            Étudiants
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= $base_url ?>etudiants/etudiant_liste.php">Liste</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>etudiants/etudiant_ajout.php">Ajouter</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="enseignantsDropdown" role="button" data-bs-toggle="dropdown">
                            Enseignants
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= $base_url ?>enseignants/enseignant_liste.php">Liste</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>enseignants/enseignant_ajout.php">Ajouter</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="matieresDropdown" role="button" data-bs-toggle="dropdown">
                            Matières & Classes
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= $base_url ?>matieres_classes/matiere_liste.php">Matières</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>matieres_classes/classe_liste.php">Classes</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>filieres/filiere_liste.php">Filières</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>niveaux/niveau_liste.php">Niveaux</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>parcours/parcours_liste.php">Parcours</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="bulletinsDropdown" role="button" data-bs-toggle="dropdown">
                            Bulletins
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= $base_url ?>bulletins/bulletin_liste.php">Liste</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>bulletins/bulletin_ajout.php">Ajouter</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>bulletins/note_saisie_choix_classe.php">Saisie des notes</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="financesDropdown" role="button" data-bs-toggle="dropdown">
                            Finances
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="<?= $base_url ?>finances/paiement_liste.php">Paiements</a></li>
                            <li><a class="dropdown-item" href="<?= $base_url ?>finances/depense_liste.php">Dépenses</a></li>
                        </ul>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <span class="text-white me-3 d-none d-lg-inline">
                        <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($_SESSION['user_name']) ?>
                    </span>
                    <a href="<?= $base_url ?>logout.php" class="btn btn-outline-light btn-sm">
                        <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
                    </a>
                </div>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?= $_SESSION['message_type'] ?? 'info' ?> alert-dismissible fade show shadow-sm" role="alert">
                <?php
                $icon = 'info-circle';
                if ($_SESSION['message_type'] == 'success') $icon = 'check-circle';
                if ($_SESSION['message_type'] == 'danger') $icon = 'exclamation-triangle';
                if ($_SESSION['message_type'] == 'warning') $icon = 'exclamation-circle';
                ?>
                <i class="bi bi-<?= $icon ?> me-2"></i>
                <?= $_SESSION['message'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php
            unset($_SESSION['message']);
            unset($_SESSION['message_type']);
            ?>
        <?php endif; ?>