<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$depense = null;
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM depense WHERE id_depense = ?");
    $stmt->execute([$_GET['id']]);
    $depense = $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'date_depense' => $_POST['date_depense'],
        'montant' => $_POST['montant'],
        'motif' => $_POST['motif']
    ];

    if ($depense) {
        // Modification
        $data['id_depense'] = $depense['id_depense'];
        $sql = "UPDATE depense SET 
                date_depense = :date_depense, 
                montant = :montant, 
                motif = :motif 
                WHERE id_depense = :id_depense";
    } else {
        // Ajout
        $sql = "INSERT INTO depense (date_depense, montant, motif) 
                VALUES (:date_depense, :montant, :motif)";
    }

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        $_SESSION['message'] = "Dépense " . ($depense ? "modifiée" : "ajoutée") . " avec succès !";
        $_SESSION['message_type'] = "success";
        header('Location: depense_liste.php');
        exit;
    } else {
        $_SESSION['message'] = "Erreur lors de " . ($depense ? "la modification" : "l'ajout") . " de la dépense.";
        $_SESSION['message_type'] = "danger";
    }
}
?>

<h2><?= $depense ? 'Modifier' : 'Ajouter' ?> une Dépense</h2>

<form method="post">
    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Date</label>
                <input type="date" class="form-control" name="date_depense" value="<?= $depense ? $depense['date_depense'] : date('Y-m-d') ?>" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Montant (€)</label>
                <input type="number" step="0.01" min="0" class="form-control" name="montant" value="<?= $depense ? $depense['montant'] : '' ?>" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Motif</label>
                <input type="text" class="form-control" name="motif" value="<?= $depense ? htmlspecialchars($depense['motif']) : '' ?>" required>
            </div>
        </div>
    </div>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
        <button type="submit" class="btn btn-primary"><?= $depense ? 'Modifier' : 'Ajouter' ?></button>
        <a href="depense_liste.php" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>