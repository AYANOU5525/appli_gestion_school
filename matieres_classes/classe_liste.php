<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$stmt = $pdo->query("SELECT c.*, f.nom_filiere, n.nom_niveau 
                     FROM classe c
                     LEFT JOIN filiere f ON c.id_filiere = f.id_filiere
                     LEFT JOIN niveau n ON c.id_niveau = n.id_niveau
                     ORDER BY c.nom_classe");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filieres = $pdo->query("SELECT * FROM filiere")->fetchAll(PDO::FETCH_ASSOC);
$niveaux = $pdo->query("SELECT * FROM niveau")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Classes</h2>
<a href="classe_ajout.php" class="btn btn-primary mb-3">Ajouter une classe</a>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Classe</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($classes as $classe): ?>
        <tr>
            <td><?= htmlspecialchars($classe['nom_classe']) ?></td>
            <td>
                <a href="classe_ajout.php?id=<?= $classe['id_classe'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                <a href="classe_delete.php?id=<?= $classe['id_classe'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer cette classe ?');">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>