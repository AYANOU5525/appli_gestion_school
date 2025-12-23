<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$id_etudiant = isset($_GET['id_etudiant']) ? $_GET['id_etudiant'] : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_etudiant' => $_POST['id_etudiant'],
        'date_paiement' => $_POST['date_paiement'],
        'montant' => $_POST['montant'],
        'motif' => $_POST['motif'],
        'methode' => $_POST['methode']
    ];

    $sql = "INSERT INTO paiement (id_etudiant, date_paiement, montant, motif, methode) 
            VALUES (:id_etudiant, :date_paiement, :montant, :motif, :methode)";

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        $_SESSION['message'] = "Paiement enregistré avec succès !";
        $_SESSION['message_type'] = "success";
        header('Location: paiement_liste.php');
        exit;
    } else {
        $_SESSION['message'] = "Erreur lors de l'enregistrement du paiement.";
        $_SESSION['message_type'] = "danger";
    }
}

// Récupérer les informations de l'étudiant
$etudiant = null;
if ($id_etudiant) {
    $etudiant = getEtudiantById($id_etudiant);
}
?>

<h2>Enregistrer un Paiement</h2>

<form method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Étudiant</label>
                <select class="form-select" name="id_etudiant" required>
                    <option value="">Sélectionner un étudiant</option>
                    <?php
                    $etudiants = $pdo->query("SELECT id_etudiant, CONCAT(nom, ' ', prenom) AS nom_complet FROM etudiant ORDER BY nom, prenom")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($etudiants as $e): ?>
                        <option value="<?= $e['id_etudiant'] ?>" <?= $id_etudiant == $e['id_etudiant'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($e['nom_complet']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Date de paiement</label>
                <input type="date" class="form-control" name="date_paiement" value="<?= date('Y-m-d') ?>" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Montant (€)</label>
                <input type="number" step="0.01" min="0" class="form-control" name="montant" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Motif</label>
                <input type="text" class="form-control" name="motif" required>
            </div>
        </div>
        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Méthode de paiement</label>
                <select class="form-select" name="methode" required>
                    <option value="Espèces">Espèces</option>
                    <option value="Chèque">Chèque</option>
                    <option value="Virement">Virement</option>
                    <option value="Carte bancaire">Carte bancaire</option>
                    <option value="Mobile Money">Mobile Money</option>
                </select>
            </div>
        </div>
    </div>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="paiement_liste.php" class="btn btn-secondary">Annuler</a>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>