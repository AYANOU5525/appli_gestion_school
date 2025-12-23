<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$niveau = null;
if (isset($_GET['id'])) {
	$stmt = $pdo->prepare("SELECT * FROM niveau WHERE id_niveau = ?");
	$stmt->execute([$_GET['id']]);
	$niveau = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$data = [
		'nom_niveau' => $_POST['nom_niveau'],
		'description' => $_POST['description']
	];
	if ($niveau) {
		$data['id_niveau'] = $niveau['id_niveau'];
		$sql = "UPDATE niveau SET nom_niveau = :nom_niveau, description = :description WHERE id_niveau = :id_niveau";
	} else {
		$sql = "INSERT INTO niveau (nom_niveau, description) VALUES (:nom_niveau, :description)";
	}
	$stmt = $pdo->prepare($sql);
	if ($stmt->execute($data)) { header('Location: niveau_liste.php'); exit; }
	else { $error = "Erreur lors de l'enregistrement"; }
}
?>

<h2><?= $niveau ? 'Modifier' : 'Ajouter' ?> un Niveau</h2>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post">
	<div class="mb-3">
		<label class="form-label">Nom</label>
		<input type="text" class="form-control" name="nom_niveau" value="<?= $niveau ? htmlspecialchars($niveau['nom_niveau']) : '' ?>" required>
	</div>
	<div class="mb-3">
		<label class="form-label">Description</label>
		<textarea class="form-control" name="description" rows="3"><?= $niveau ? htmlspecialchars($niveau['description']) : '' ?></textarea>
	</div>
	<button type="submit" class="btn btn-primary"><?= $niveau ? 'Modifier' : 'Ajouter' ?></button>
	<a href="niveau_liste.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>


