<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$filieres = $pdo->query("SELECT * FROM filiere ORDER BY nom_filiere")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Filières</h2>
<a href="filiere_ajout.php" class="btn btn-primary mb-3">Ajouter une filière</a>

<table class="table table-striped table-bordered">
	<thead>
		<tr>
			<th>Nom</th>
			<th>Description</th>
			<th>Actions</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($filieres as $filiere): ?>
		<tr>
			<td><?= htmlspecialchars($filiere['nom_filiere']) ?></td>
			<td><?= htmlspecialchars($filiere['description']) ?></td>
			<td>
				<a href="filiere_ajout.php?id=<?= $filiere['id_filiere'] ?>" class="btn btn-warning btn-sm">Modifier</a>
				<a href="filiere_delete.php?id=<?= $filiere['id_filiere'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette filière ?');">Supprimer</a>
			</td>
		</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<?php require_once '../includes/footer.php'; ?>


