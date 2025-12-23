<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$filiere = null;
if (isset($_GET['id'])) {
	$stmt = $pdo->prepare("SELECT * FROM filiere WHERE id_filiere = ?");
	$stmt->execute([$_GET['id']]);
	$filiere = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$data = [
		'nom_filiere' => $_POST['nom_filiere'],
		'description' => $_POST['description']
	];
	if ($filiere) {
		$data['id_filiere'] = $filiere['id_filiere'];
		$sql = "UPDATE filiere SET nom_filiere = :nom_filiere, description = :description WHERE id_filiere = :id_filiere";
	} else {
		$sql = "INSERT INTO filiere (nom_filiere, description) VALUES (:nom_filiere, :description)";
	}
	$stmt = $pdo->prepare($sql);
	if ($stmt->execute($data)) { header('Location: filiere_liste.php'); exit; }
	else { $error = "Erreur lors de l'enregistrement"; }
}
?>

<h2><?= $filiere ? 'Modifier' : 'Ajouter' ?> une Filière</h2>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post">
	<div class="mb-3">
		<label class="form-label">Nom</label>
		<input type="text" class="form-control" name="nom_filiere" value="<?= $filiere ? htmlspecialchars($filiere['nom_filiere']) : '' ?>" required>
	</div>
	<div class="mb-3">
		<label class="form-label">Description</label>
		<textarea class="form-control" name="description" rows="3"><?= $filiere ? htmlspecialchars($filiere['description']) : '' ?></textarea>
	</div>
	<button type="submit" class="btn btn-primary"><?= $filiere ? 'Modifier' : 'Ajouter' ?></button>
	<a href="filiere_liste.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>


