<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$parc = null;
if (isset($_GET['id'])) {
	$stmt = $pdo->prepare("SELECT * FROM parcours WHERE id_parcours = ?");
	$stmt->execute([$_GET['id']]);
	$parc = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$data = [ 'nom_parcours' => $_POST['nom_parcours'] ];
	if ($parc) {
		$data['id_parcours'] = $parc['id_parcours'];
		$sql = "UPDATE parcours SET nom_parcours = :nom_parcours WHERE id_parcours = :id_parcours";
	} else {
		$sql = "INSERT INTO parcours (nom_parcours) VALUES (:nom_parcours)";
	}
	$stmt = $pdo->prepare($sql);
	if ($stmt->execute($data)) { header('Location: parcours_liste.php'); exit; }
	else { $error = "Erreur lors de l'enregistrement"; }
}
?>

<h2><?= $parc ? 'Modifier' : 'Ajouter' ?> un Parcours</h2>
<?php if (!empty($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="post">
	<div class="mb-3">
		<label class="form-label">Nom</label>
		<input type="text" class="form-control" name="nom_parcours" value="<?= $parc ? htmlspecialchars($parc['nom_parcours']) : '' ?>" required>
	</div>
	<button type="submit" class="btn btn-primary"><?= $parc ? 'Modifier' : 'Ajouter' ?></button>
	<a href="parcours_liste.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>


