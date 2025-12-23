<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

if (!isset($_GET['id'])) {
    header('Location: etudiant_liste.php');
    exit;
}

$id = $_GET['id'];
$etudiant = getEtudiantById($id);

if (!$etudiant) {
    header('Location: etudiant_liste.php');
    exit;
}

// Récupérer les bulletins de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM bulletin WHERE id_etudiant = ? ORDER BY periode DESC");
$stmt->execute([$id]);
$bulletins = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les paiements de l'étudiant
$stmt = $pdo->prepare("SELECT * FROM paiement WHERE id_etudiant = ? ORDER BY date_paiement DESC");
$stmt->execute([$id]);
$paiements = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Profil de l'Étudiant</h2>
    <a href="etudiant_modif.php?id=<?= $id ?>" class="btn btn-warning">Modifier</a>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body text-center">
                <img src="../uploads/<?= $etudiant['photo'] ?: 'default.png' ?>" class="rounded-circle mb-3" width="150" height="150">
                <h4><?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></h4>
                <p class="text-muted"><?= htmlspecialchars($etudiant['nom_classe'] ) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5>Informations Personnelles</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Matricule:</strong> <?= htmlspecialchars($etudiant['matricule']) ?></p>
                        <p><strong>Date de naissance:</strong> <?= date('d/m/Y', strtotime($etudiant['date_naissance'])) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($etudiant['email']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Contact:</strong> <?= htmlspecialchars($etudiant['contact']) ?></p>
                        <p><strong>Adresse:</strong> <?= htmlspecialchars($etudiant['adresse']) ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>Bulletins</h5>
            </div>
            <div class="card-body">
                <?php if ($bulletins): ?>
                <div class="list-group">
                    <?php foreach ($bulletins as $bulletin): ?>
                    <a href="../bulletins/bulletin_pdf.php?id=<?= $bulletin['id_bulletin'] ?>" class="list-group-item list-group-item-action">
                        <?= htmlspecialchars($bulletin['periode']) ?> - Moyenne: <?= $bulletin['moyenne'] ?>
                        <span class="badge bg-<?= $bulletin['mention'] == 'Excellent' ? 'success' : ($bulletin['mention'] == 'Bien' ? 'primary' : 'warning') ?> float-end">
                            <?= $bulletin['mention'] ?>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p>Aucun bulletin disponible</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5>Paiements</h5>
                <a href="../finances/paiement_ajout.php?id_etudiant=<?= $id ?>" class="btn btn-sm btn-primary">Ajouter</a>
            </div>
            <div class="card-body">
                <?php if ($paiements): ?>
                <div class="list-group">
                    <?php foreach ($paiements as $paiement): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong><?= date('d/m/Y', strtotime($paiement['date_paiement'])) ?></strong>
                                <div class="text-muted"><?= htmlspecialchars($paiement['motif']) ?></div>
                            </div>
                            <div class="text-end">
                                <?= number_format($paiement['montant'], 2) ?> FCFA
                                <div class="text-muted"><?= htmlspecialchars($paiement['methode']) ?></div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p>Aucun paiement enregistré</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>