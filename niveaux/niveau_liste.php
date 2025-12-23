<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$niveaux = $pdo->query("SELECT * FROM niveau ORDER BY id_niveau")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Niveaux</h2>
<a href="niveau_ajout.php" class="btn btn-primary mb-3">Ajouter un niveau</a>

<table class="table table-striped table-bordered">
	<thead>
		<tr>
			<th>Nom</th>
			<th>Description</th>
			<th>Actions</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($niveaux as $niveau): ?>
		<tr>
			<td><?= htmlspecialchars($niveau['nom_niveau']) ?></td>
			<td><?= htmlspecialchars($niveau['description']) ?></td>
			<td>
				<a href="niveau_ajout.php?id=<?= $niveau['id_niveau'] ?>" class="btn btn-warning btn-sm">Modifier</a>
				<a href="niveau_delete.php?id=<?= $niveau['id_niveau'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce niveau ?');">Supprimer</a>
			</td>
		</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<?php require_once '../includes/footer.php'; ?>


