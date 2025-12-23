<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

$id_cours = isset($_GET['id_cours']) ? $_GET['id_cours'] : null;

if (!$id_cours) {
    header('Location: ../cours/cours_liste.php');
    exit;
}

// Récupérer les informations du cours
$sql = "SELECT c.*, e.id_enseignant, e.nom AS nom_enseignant, e.prenom AS prenom_enseignant, 
               m.nom_matiere, cl.nom_classe
        FROM cours c
        JOIN enseignement en ON c.id_enseignement = en.id_enseignement
        JOIN enseignant e ON en.id_enseignant = e.id_enseignant
        JOIN matiere m ON en.id_matiere = m.id_matiere
        JOIN classe cl ON c.id_classe = cl.id_classe
        WHERE c.id_cours = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id_cours]);
$cours = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cours) {
    header('Location: ../cours/cours_liste.php');
    exit;
}

// Récupérer la présence existante de l'enseignant
$presence = $pdo->prepare("
    SELECT * 
    FROM presence_enseignant 
    WHERE id_cours = ?
");
$presence->execute([$id_cours]);
$presence = $presence->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $statut = $_POST['statut'];
    
    if ($presence) {
        // Mise à jour de la présence existante
        $sql = "UPDATE presence_enseignant SET statut = ? WHERE id_presence = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$statut, $presence['id_presence']]);
    } else {
        // Création d'une nouvelle présence
        $sql = "INSERT INTO presence_enseignant (id_cours, id_enseignant, statut) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_cours, $cours['id_enseignant'], $statut]);
    }
    
    // Redirection ou message de succès
    $success = "Présence de l'enseignant enregistrée avec succès!";
}
?>

<h2>Gestion de la Présence de l'Enseignant</h2>
<div class="card mb-4">
    <div class="card-body">
        <h5>Cours: <?= htmlspecialchars($cours['nom_matiere']) ?></h5>
        <p>Date: <?= date('d/m/Y', strtotime($cours['date_cours'])) ?>, Heure: <?= date('H:i', strtotime($cours['heure_debut'])) ?> - <?= date('H:i', strtotime($cours['heure_fin'])) ?></p>
        <p>Classe: <?= htmlspecialchars($cours['nom_classe']) ?></p>
        <p>Enseignant: <?= htmlspecialchars($cours['prenom_enseignant'] . ' ' . $cours['nom_enseignant']) ?></p>
    </div>
</div>

<?php if (isset($success)): ?>
<div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<form method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Statut de présence</label>
                <select class="form-select" name="statut" required>
                    <option value="Présent" <?= ($presence && $presence['statut'] == 'Présent') ? 'selected' : '' ?>>Présent</option>
                    <option value="Absent" <?= ($presence && $presence['statut'] == 'Absent') ? 'selected' : '' ?>>Absent</option>
                    <option value="Retard" <?= ($presence && $presence['statut'] == 'Retard') ? 'selected' : '' ?>>Retard</option>
                    <option value="Excusé" <?= ($presence && $presence['statut'] == 'Excusé') ? 'selected' : '' ?>>Excusé</option>
                </select>
            </div>
        </div>
    </div>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="../cours/cours_liste.php" class="btn btn-secondary">Retour</a>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>