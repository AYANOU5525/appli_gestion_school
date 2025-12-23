<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Filtres
$id_filiere = isset($_GET['id_filiere']) ? intval($_GET['id_filiere']) : 0;
$id_niveau = isset($_GET['id_niveau']) ? intval($_GET['id_niveau']) : 0;
$id_parcours = isset($_GET['id_parcours']) ? intval($_GET['id_parcours']) : 0;
$periode = isset($_GET['periode']) ? trim($_GET['periode']) : '';

// Données pour filtres
$filieres = $pdo->query("SELECT * FROM filiere ORDER BY nom_filiere")->fetchAll(PDO::FETCH_ASSOC);
$niveaux = $pdo->query("SELECT * FROM niveau ORDER BY id_niveau")->fetchAll(PDO::FETCH_ASSOC);
$parcoursList = $pdo->query("SELECT * FROM parcours ORDER BY nom_parcours")->fetchAll(PDO::FETCH_ASSOC);

// Requête des bulletins
$params = [];
$sql = "SELECT b.*, e.matricule, e.nom, e.prenom, f.nom_filiere, n.nom_niveau, p.nom_parcours 
        FROM bulletin b 
        JOIN etudiant e ON b.id_etudiant = e.id_etudiant 
        LEFT JOIN classe c ON e.id_classe = c.id_classe 
        LEFT JOIN filiere f ON c.id_filiere = f.id_filiere 
        LEFT JOIN niveau n ON c.id_niveau = n.id_niveau 
        LEFT JOIN parcours p ON e.id_parcours = p.id_parcours 
        WHERE 1=1";

if ($id_filiere) {
	$sql .= " AND c.id_filiere = ?";
	$params[] = $id_filiere;
}
if ($id_niveau) {
	$sql .= " AND c.id_niveau = ?";
	$params[] = $id_niveau;
}
if ($id_parcours) {
	$sql .= " AND e.id_parcours = ?";
	$params[] = $id_parcours;
}
if ($periode !== '') {
	$sql .= " AND b.periode = ?";
	$params[] = $periode;
}

$sql .= " ORDER BY b.periode DESC, f.nom_filiere, n.id_niveau, e.nom, e.prenom";

if ($params) {
	$stmt = $pdo->prepare($sql);
	$stmt->execute($params);
} else {
	$stmt = $pdo->query($sql);
}
$bulletins = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des Bulletins</h2>

<form class="row g-3 mb-3" method="get">
	<div class="col-md-4">
		<label class="form-label">Filière</label>
		<select name="id_filiere" class="form-select">
			<option value="">Toutes les filières</option>
			<?php foreach ($filieres as $filiere): ?>
			<option value="<?= $filiere['id_filiere'] ?>" <?= $id_filiere == $filiere['id_filiere'] ? 'selected' : '' ?>>
				<?= htmlspecialchars($filiere['nom_filiere']) ?>
			</option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-4">
		<label class="form-label">Niveau</label>
		<select name="id_niveau" class="form-select">
			<option value="">Tous les niveaux</option>
			<?php foreach ($niveaux as $niveau): ?>
			<option value="<?= $niveau['id_niveau'] ?>" <?= $id_niveau == $niveau['id_niveau'] ? 'selected' : '' ?>>
				<?= htmlspecialchars($niveau['nom_niveau']) ?>
			</option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-4">
		<label class="form-label">Parcours</label>
		<select name="id_parcours" class="form-select">
			<option value="">Tous les parcours</option>
			<?php foreach ($parcoursList as $p): ?>
			<option value="<?= $p['id_parcours'] ?>" <?= $id_parcours == $p['id_parcours'] ? 'selected' : '' ?>>
				<?= htmlspecialchars($p['nom_parcours']) ?>
			</option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-4">
		<label class="form-label">Période</label>
		<input type="text" name="periode" class="form-control" placeholder="Ex: Semestre 1 - 2024/2025" value="<?= htmlspecialchars($periode) ?>">
	</div>
	<div class="col-md-4 align-self-end">
		<button class="btn btn-primary" type="submit">Filtrer</button>
		<a class="btn btn-secondary" href="bulletin_liste.php">Réinitialiser</a>
		<a class="btn btn-success" href="bulletin_ajout.php">Importer des notes</a>
		<a class="btn btn-outline-primary" href="note_saisie.php">Saisie des notes</a>
	</div>
</form>

<div class="table-responsive">
	<table class="table table-striped">
		<thead>
			<tr>
				<th>Période</th>
				<th>Filière</th>
				<th>Niveau</th>
				<th>Parcours</th>
				<th>Matricule</th>
				<th>Étudiant</th>
				<th>Moyenne</th>
				<th>Mention</th>
				<th>Rang</th>
				<th>Actions</th>
			</tr>
		</thead>
		<tbody>
			<?php if (!$bulletins): ?>
			<tr><td colspan="8" class="text-center">Aucun bulletin trouvé</td></tr>
			<?php else: ?>
			<?php foreach ($bulletins as $b): ?>
			<tr>
				<td><?= htmlspecialchars($b['periode']) ?></td>
				<td><?= htmlspecialchars(isset($b['nom_filiere']) ? $b['nom_filiere'] : '') ?></td>
				<td><?= htmlspecialchars(isset($b['nom_niveau']) ? $b['nom_niveau'] : '') ?></td>
				<td><?= htmlspecialchars(isset($b['nom_parcours']) ? $b['nom_parcours'] : '') ?></td>
				<td><?= htmlspecialchars($b['matricule']) ?></td>
				<td><?= htmlspecialchars($b['nom']) . ' ' . htmlspecialchars($b['prenom']) ?></td>
				<td><?= number_format((float)$b['moyenne'], 2) ?></td>
				<td>
					<span class="badge bg-<?= $b['mention'] == 'Excellent' ? 'success' : ($b['mention'] == 'Bien' ? 'primary' : ($b['mention'] == 'Assez Bien' ? 'info' : ($b['mention'] == 'Passable' ? 'warning' : 'danger'))) ?>">
						<?= htmlspecialchars(isset($b['mention']) ? $b['mention'] : '') ?>
					</span>
				</td>
				<td><?= (int)$b['rang'] ?></td>
				<td>
					<a class="btn btn-sm btn-outline-secondary" href="bulletin_pdf.php?id=<?= $b['id_bulletin'] ?>">Voir/Imprimer</a>
				</td>
			</tr>
			<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>
</div>

<?php require_once '../includes/footer.php'; ?>


