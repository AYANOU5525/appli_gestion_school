<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$parcours = $pdo->query("SELECT * FROM parcours ORDER BY nom_parcours")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Parcours</h2>
<a href="parcours_ajout.php" class="btn btn-primary mb-3">Ajouter un parcours</a>

<table class="table table-striped table-bordered">
	<thead>
		<tr>
			<th>Nom</th>
			<th>Actions</th>
		</tr>
	</thead>
	<tbody>
		<?php foreach ($parcours as $p): ?>
		<tr>
			<td><?= htmlspecialchars($p['nom_parcours']) ?></td>
			<td>
				<a href="parcours_ajout.php?id=<?= $p['id_parcours'] ?>" class="btn btn-warning btn-sm">Modifier</a>
				<a href="parcours_delete.php?id=<?= $p['id_parcours'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce parcours ?');">Supprimer</a>
			</td>
		</tr>
		<?php endforeach; ?>
	</tbody>
</table>

<?php require_once '../includes/footer.php'; ?>


