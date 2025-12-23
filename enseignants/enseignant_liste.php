<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$stmt = $pdo->query("SELECT * FROM enseignant ORDER BY nom, prenom");
$enseignants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Enseignants</h2>
<a href="enseignant_ajout.php" class="btn btn-primary mb-3">Ajouter un enseignant</a>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Spécialité</th>
            <th>Contact</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($enseignants as $enseignant): ?>
        <tr>
            <td><?= htmlspecialchars($enseignant['nom']) ?></td>
            <td><?= htmlspecialchars($enseignant['prenom']) ?></td>
            <td><?= htmlspecialchars($enseignant['specialite']) ?></td>
            <td><?= htmlspecialchars($enseignant['contact']) ?></td>
            <td>
                <a href="enseignant_modif.php?id=<?= $enseignant['id_enseignant'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>