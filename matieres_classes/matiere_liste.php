<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$stmt = $pdo->query("SELECT m.*, f.nom_filiere, n.nom_niveau 
                     FROM matiere m
                     LEFT JOIN filiere f ON m.id_filiere = f.id_filiere
                     LEFT JOIN niveau n ON m.id_niveau = n.id_niveau
                     ORDER BY m.nom_matiere");
$matieres = $stmt->fetchAll(PDO::FETCH_ASSOC);

$filieres = $pdo->query("SELECT * FROM filiere")->fetchAll(PDO::FETCH_ASSOC);
$niveaux = $pdo->query("SELECT * FROM niveau")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Matières</h2>
<a href="matiere_ajout.php" class="btn btn-primary mb-3">Ajouter une matière</a>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4"> 
                <label class="form-label">Filière</label>
                <select class="form-select" name="filiere">
                    <option value="">Toutes les filières</option>
                    <?php foreach ($filieres as $filiere): ?>
                    <option value="<?= $filiere['id_filiere'] ?>" <?= isset($_GET['filiere']) && $_GET['filiere'] == $filiere['id_filiere'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($filiere['nom_filiere']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Niveau</label>
                <select class="form-select" name="niveau">
                    <option value="">Tous les niveaux</option>
                    <?php foreach ($niveaux as $niveau): ?>
                    <option value="<?= $niveau['id_niveau'] ?>" <?= isset($_GET['niveau']) && $_GET['niveau'] == $niveau['id_niveau'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($niveau['nom_niveau']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filtrer</button>
                <a href="matiere_liste.php" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Code</th>
            <th>Matière</th>
            <th>Coefficient</th>
            <th>Filière / Niveau</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($matieres as $matiere): ?>
        <tr>
            <td><?= htmlspecialchars($matiere['code']) ?></td>
            <td><?= htmlspecialchars($matiere['nom_matiere']) ?></td>
            <td><?= $matiere['coefficient'] ?></td>
            <td><?= htmlspecialchars($matiere['nom_filiere']) ?> - <?= htmlspecialchars($matiere['nom_niveau']) ?></td>
            <td>
                <a href="matiere_ajout.php?id=<?= $matiere['id_matiere'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>