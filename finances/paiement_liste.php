<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Récupérer les paramètres de filtre
$id_etudiant = isset($_GET['etudiant']) ? $_GET['etudiant'] : null;
$date_debut = isset($_GET['date_debut']) ? $_GET['date_debut'] : null;
$date_fin = isset($_GET['date_fin']) ? $_GET['date_fin'] : null;

// Construire la requête SQL
$sql = "SELECT p.*, e.nom, e.prenom, c.nom_classe 
        FROM paiement p
        JOIN etudiant e ON p.id_etudiant = e.id_etudiant
        LEFT JOIN classe c ON e.id_classe = c.id_classe
        WHERE 1=1";

$params = [];

if ($id_etudiant) {
    $sql .= " AND p.id_etudiant = ?";
    $params[] = $id_etudiant;
}

if ($date_debut) {
    $sql .= " AND p.date_paiement >= ?";
    $params[] = $date_debut;
}

if ($date_fin) {
    $sql .= " AND p.date_paiement <= ?";
    $params[] = $date_fin;
}

$sql .= " ORDER BY p.date_paiement DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer la liste des étudiants pour le filtre
$etudiants = $pdo->query("SELECT id_etudiant, CONCAT(nom, ' ', prenom) AS nom_complet FROM etudiant ORDER BY nom, prenom")->fetchAll(PDO::FETCH_ASSOC);

// Calculer le total des paiements
$total = 0;
foreach ($paiements as $p) {
    $total += $p['montant'];
}
?>

<h2>Historique des Paiements</h2>
<a href="paiement_ajout.php" class="btn btn-primary mb-3">Nouveau paiement</a>

<div class="card mb-4">
    <div class="card-body">
        <form method="get" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Étudiant</label>
                <select class="form-select" name="etudiant">
                    <option value="">Tous les étudiants</option>
                    <?php foreach ($etudiants as $etudiant): ?>
                    <option value="<?= $etudiant['id_etudiant'] ?>" <?= $id_etudiant == $etudiant['id_etudiant'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($etudiant['nom_complet']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date de début</label>
                <input type="date" class="form-control" name="date_debut" value="<?= htmlspecialchars($date_debut) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Date de fin</label>
                <input type="date" class="form-control" name="date_fin" value="<?= htmlspecialchars($date_fin) ?>">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary me-2">Filtrer</button>
                <a href="paiement_liste.php" class="btn btn-secondary">Réinitialiser</a>
            </div>
        </form>
    </div>
</div>

<div class="alert alert-info mb-4">
    <strong>Total des paiements:</strong> <?= number_format($total, 2) ?> €
</div>

<table class="table table-striped table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Étudiant</th>
            <th>Classe</th>
            <th>Montant</th>
            <th>Motif</th>
            <th>Méthode</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($paiements as $paiement): ?>
        <tr>
            <td><?= date('d/m/Y', strtotime($paiement['date_paiement'])) ?></td>
            <td><?= htmlspecialchars($paiement['prenom'] . ' ' . $paiement['nom']) ?></td>
            <td><?= htmlspecialchars($paiement['nom_classe']) ?></td>
            <td><?= number_format($paiement['montant'], 2) ?> €</td>
            <td><?= htmlspecialchars($paiement['motif']) ?></td>
            <td><?= htmlspecialchars($paiement['methode']) ?></td>
            <td>
                <a href="../etudiants/etudiant_details.php?id=<?= $paiement['id_etudiant'] ?>" class="btn btn-sm btn-info">Détails</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>