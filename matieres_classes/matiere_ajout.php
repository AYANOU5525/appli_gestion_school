<?php
require_once '../includes/functions.php';

$filieres = $pdo->query("SELECT * FROM filiere")->fetchAll(PDO::FETCH_ASSOC);
$niveaux = $pdo->query("SELECT * FROM niveau")->fetchAll(PDO::FETCH_ASSOC);

$matiere = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM matiere WHERE id_matiere = ?");
    $stmt->execute([$_GET['id']]);
    $matiere = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nom_matiere' => $_POST['nom_matiere'],
        'code' => $_POST['code'],
        'coefficient' => $_POST['coefficient'],
        'id_filiere' => $_POST['id_filiere'],
        'id_niveau' => $_POST['id_niveau']
    ];

    if ($matiere) {
        // Modification
        $data['id_matiere'] = $matiere['id_matiere'];
        $sql = "UPDATE matiere SET 
                nom_matiere = :nom_matiere, 
                code = :code, 
                coefficient = :coefficient,
                id_filiere = :id_filiere,
                id_niveau = :id_niveau
                WHERE id_matiere = :id_matiere";
    } else {
        // Ajout
        $sql = "INSERT INTO matiere (nom_matiere, code, coefficient, id_filiere, id_niveau) 
                VALUES (:nom_matiere, :code, :coefficient, :id_filiere, :id_niveau)";
    }
    
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: matiere_liste.php');
        exit;
    } else {
        $error = "Erreur lors de " . ($matiere ? "la modification" : "l'ajout") . " de la matière";
    }
}
?>
<?php require_once '../includes/header.php'; ?>

<h2><?= $matiere ? 'Modifier' : 'Ajouter' ?> une Matière</h2>

<form method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nom de la matière</label>
                <input type="text" class="form-control" name="nom_matiere" value="<?= $matiere ? htmlspecialchars($matiere['nom_matiere']) : '' ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Code</label>
                <input type="text" class="form-control" name="code" value="<?= $matiere ? htmlspecialchars($matiere['code']) : '' ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Filière</label>
                <select class="form-select" name="id_filiere" required>
                    <option value="">Sélectionner une filière</option>
                    <?php foreach ($filieres as $filiere): ?>
                    <option value="<?= $filiere['id_filiere'] ?>" <?= ($matiere && isset($matiere['id_filiere']) && $matiere['id_filiere'] == $filiere['id_filiere']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($filiere['nom_filiere']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Niveau</label>
                <select class="form-select" name="id_niveau" required>
                    <option value="">Sélectionner un niveau</option>
                    <?php foreach ($niveaux as $niveau): ?>
                    <option value="<?= $niveau['id_niveau'] ?>" <?= ($matiere && isset($matiere['id_niveau']) && $matiere['id_niveau'] == $niveau['id_niveau']) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($niveau['nom_niveau']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Coefficient</label>
                <input type="number" step="0.01" class="form-control" name="coefficient" value="<?= $matiere ? $matiere['coefficient'] : '1' ?>" required>
            </div>
        </div>
        
    </div>
    <div class="row">
        
    <button type="submit" class="btn btn-primary"><?= $matiere ? 'Modifier' : 'Ajouter' ?></button>
    <a href="matiere_liste.php" class="btn btn-secondary">Annuler</a>

</form>
<?php require_once '../includes/footer.php'; ?>