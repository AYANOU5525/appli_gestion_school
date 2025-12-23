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

// Récupérer les étudiants de la classe
$etudiants = $pdo->prepare("
    SELECT * 
    FROM etudiant 
    WHERE id_classe = ?
    ORDER BY nom, prenom
");
$etudiants->execute([$cours['id_classe']]);
$etudiants = $etudiants->fetchAll(PDO::FETCH_ASSOC);

// Récupérer les présences existantes
$presences = $pdo->prepare("
    SELECT id_etudiant, statut 
    FROM presence_etudiant 
    WHERE id_cours = ?
");
$presences->execute([$id_cours]);
$presences = $presences->fetchAll(PDO::FETCH_KEY_PAIR); // [id_etudiant => statut]

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Supprimer les anciennes présences
    $pdo->prepare("DELETE FROM presence_etudiant WHERE id_cours = ?")->execute([$id_cours]);
    
    // Enregistrer les nouvelles présences
    foreach ($_POST['presence'] as $id_etudiant => $statut) {
        $sql = "INSERT INTO presence_etudiant (id_cours, id_etudiant, statut) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_cours, $id_etudiant, $statut]);
    }
    
    // Redirection ou message de succès
    $success = "Présences enregistrées avec succès!";
}
?>

<h2>Gestion des Présences des Étudiants</h2>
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
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Étudiant</th>
                <th>Statut</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($etudiants as $etudiant): ?>
            <tr>
                <td><?= htmlspecialchars($etudiant['prenom'] . ' ' . $etudiant['nom']) ?></td>
                <td>
                    <select class="form-select" name="presence[<?= $etudiant['id_etudiant'] ?>]">
                        <option value="Présent" <?= (isset($presences[$etudiant['id_etudiant']]) && $presences[$etudiant['id_etudiant']] == 'Présent') ? 'selected' : '' ?>>Présent</option>
                        <option value="Absent" <?= (isset($presences[$etudiant['id_etudiant']]) && $presences[$etudiant['id_etudiant']] == 'Absent') ? 'selected' : '' ?>>Absent</option>
                        <option value="Retard" <?= (isset($presences[$etudiant['id_etudiant']]) && $presences[$etudiant['id_etudiant']] == 'Retard') ? 'selected' : '' ?>>Retard</option>
                        <option value="Excusé" <?= (isset($presences[$etudiant['id_etudiant']]) && $presences[$etudiant['id_etudiant']] == 'Excusé') ? 'selected' : '' ?>>Excusé</option>
                    </select>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
        <button type="submit" class="btn btn-primary">Enregistrer</button>
        <a href="../cours/cours_liste.php" class="btn btn-secondary">Retour</a>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>