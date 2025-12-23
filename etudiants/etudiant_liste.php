<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$etudiants = getEtudiants();
?>

<h2>Liste des Étudiants</h2>
<a href="etudiant_ajout.php" class="btn btn-primary mb-3">Ajouter un étudiant</a>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Matricule</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($etudiants as $etudiant): ?>
        <tr>
            <td><?= htmlspecialchars($etudiant['matricule']) ?></td>
            <td><?= htmlspecialchars($etudiant['nom']) ?></td>
            <td><?= htmlspecialchars($etudiant['prenom']) ?></td>
            <td>
                <a href="etudiant_details.php?id=<?= $etudiant['id_etudiant'] ?>" class="btn btn-info btn-sm">Détails</a>
                <a href="etudiant_modif.php?id=<?= $etudiant['id_etudiant'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<?php require_once '../includes/footer.php'; ?>