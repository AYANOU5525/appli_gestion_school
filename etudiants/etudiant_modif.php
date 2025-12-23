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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'id_etudiant' => $id,
        'matricule' => $_POST['matricule'],
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'date_naissance' => $_POST['date_naissance'],
        'contact' => $_POST['contact'],
        'email' => $_POST['email'],
        'adresse' => $_POST['adresse'],
        'id_classe' => $_POST['id_classe']
    ];

    $sql = "UPDATE etudiant SET 
            matricule = :matricule, 
            nom = :nom, 
            prenom = :prenom, 
            date_naissance = :date_naissance, 
            contact = :contact, 
            email = :email, 
            adresse = :adresse, 
            id_classe = :id_classe 
            WHERE id_etudiant = :id_etudiant";
    
    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        header('Location: etudiant_details.php?id=' . $id);
        exit;
    } else {
        $error = "Erreur lors de la modification";
    }
}

$classes = getClasses();
?>

<h2>Modifier l'Étudiant</h2>

<form method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Matricule</label>
                <input type="text" class="form-control" name="matricule" value="<?= htmlspecialchars($etudiant['matricule']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" class="form-control" name="nom" value="<?= htmlspecialchars($etudiant['nom']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" class="form-control" name="prenom" value="<?= htmlspecialchars($etudiant['prenom']) ?>" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Date de naissance</label>
                <input type="date" class="form-control" name="date_naissance" value="<?= htmlspecialchars($etudiant['date_naissance']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Contact</label>
                <input type="text" class="form-control" name="contact" value="<?= htmlspecialchars($etudiant['contact']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($etudiant['email']) ?>">
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Adresse</label>
                <textarea class="form-control" name="adresse" rows="3"><?= htmlspecialchars($etudiant['adresse']) ?></textarea>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Classe</label>
                <select class="form-select" name="id_classe" required>
                    <option value="">Sélectionner une classe</option>
                    <?php foreach ($classes as $classe): ?>
                    <option value="<?= $classe['id_classe'] ?>" <?= $classe['id_classe'] == $etudiant['id_classe'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($classe['nom_classe']) ?> 
                        <small class="text-muted">(<?= htmlspecialchars($classe['nom_filiere']) ?> - <?= htmlspecialchars($classe['nom_niveau']) ?>)</small>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="etudiant_details.php?id=<?= $id ?>" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>