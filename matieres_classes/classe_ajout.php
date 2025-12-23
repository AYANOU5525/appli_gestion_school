<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$classe = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM classe WHERE id_classe = ?");
    $stmt->execute([$_GET['id']]);
    $classe = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nom_classe' => $_POST['nom_classe'],
    ];

    if ($classe) {
        // Modification
        $data['id_classe'] = $classe['id_classe'];
        $sql = "UPDATE classe SET 
                nom_classe = :nom_classe, 
                WHERE id_classe = :id_classe";
    } else {
        // Ajout
        $sql = "INSERT INTO classe (nom_classe) 
                VALUES (:nom_classe)";
    }
    
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: classe_liste.php');
        exit;
    } else {
        $error = "Erreur lors de " . ($classe ? "la modification" : "l'ajout") . " de la classe";
    }
}
?>

<h2><?= $classe ? 'Modifier' : 'Ajouter' ?> une Classe</h2>

<form method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nom de la classe</label>
                <input type="text" class="form-control" name="nom_classe" value="<?= $classe ? htmlspecialchars($classe['nom_classe']) : '' ?>" required>
                <button type="submit" class="btn btn-primary"><?= $classe ? 'Modifier' : 'Ajouter' ?></button>
    <a href="classe_liste.php" class="btn btn-secondary">Annuler</a>
            </div>
        </div>
    
</form>

<?php require_once '../includes/footer.php'; ?>