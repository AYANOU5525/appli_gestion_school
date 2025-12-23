<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Récupérer les paramètres de filtre
$date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : null;
$date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : null;
$motif = isset($_GET['motif']) ? $_GET['motif'] : null;

// Construire la requête SQL
$sql = "SELECT * FROM depense WHERE 1=1";
$params = [];

if ($date_debut) {
    $sql .= " AND date_depense >= ?";
    $params[] = $date_debut;
}

if ($date_fin) {
    $sql .= " AND date_depense <= ?";
    $params[] = $date_fin;
}

if ($motif) {
    $sql .= " AND motif LIKE ?";
    $params[] = "%$motif%";
}

$sql .= " ORDER BY date_depense DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$depenses = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Calculer le total des dépenses
$total = 0;
foreach ($depenses as $d) {
    $total += $d['montant'];
}
?>

<h2>Liste des Dépenses</h2>
<a href="depense_ajout.php" class="btn btn-primary mb-3">Ajouter une dépense</a>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Date de début</label>
                <input type="date" class="form-control" name="date_debut" value="<?= htmlspecialchars($date_debut) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date de fin</label>
                <input type="date" class="form-control" name="date_fin" value="<?= htmlspecialchars($date_fin) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Motif</label>
                <input type="text" class="form-control" name="motif" value="<?= htmlspecialchars($motif) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filtrer</button>
                <a href="depense_liste.php" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-info mb-4">
    <strong>Total des dépenses:</strong> <?= number_format($total, 2) ?> €
</div>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Montant</th>
            <th>Motif</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($depenses as $depense): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($depense['date_depense'])) ?></td>
            <td><?= number_format($depense['montant'], 2) ?> €</td>
            <td><?= htmlspecialchars($depense['motif']) ?></td>
            <td>
                <a href="depense_ajout.php?id=<?= $depense['id_depense'] ?>" class="btn btn-warning btn-sm">Modifier</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>