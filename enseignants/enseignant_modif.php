<?php
require_once '../includes/header.php';
require_once '../config/database.php'; // Ajout de la connexion PDO

if (!isset($_GET['id'])) {
    header('Location: enseignant_liste.php');
    exit;
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM enseignant WHERE id_enseignant = ?");
$stmt->execute([$id]);
$enseignant = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$enseignant) {
    header('Location: enseignant_liste.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_enseignant' => $id,
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'contact' => $_POST['contact'],
        'email' => $_POST['email'],
        'specialite' => $_POST['specialite']
    ];

    $sql = "UPDATE enseignant SET 
            nom = :nom, 
            prenom = :prenom, 
            contact = :contact, 
            email = :email, 
            specialite = :specialite 
            WHERE id_enseignant = :id_enseignant";
    
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: enseignant_liste.php');
        exit;
    } else {
        $error = "Erreur lors de la modification";
    }
}
?>

<h2>Modifier l'Enseignant</h2>

<form method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($enseignant['nom']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" class="form-control" name="prenom" value="<?= htmlspecialchars($enseignant['prenom']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spécialité</label>
                <input type="text" class="form-control" name="specialite" value="<?= htmlspecialchars($enseignant['specialite']) ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Contact</label>
                <input type="text" class="form-control" name="contact" value="<?= htmlspecialchars($enseignant['contact']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($enseignant['email']) ?>">
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="enseignant_liste.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>