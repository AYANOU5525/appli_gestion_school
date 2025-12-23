<?php
require_once '../config/database.php';
require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'nom' => $_POST['nom'],
        'prenom' => $_POST['prenom'],
        'contact' => $_POST['contact'],
        'email' => $_POST['email'],
        'specialite' => $_POST['specialite']
    ];

    $sql = "INSERT INTO enseignant (nom, prenom, contact, email, specialite) 
            VALUES (:nom, :prenom, :contact, :email, :specialite)";

    $stmt = $pdo->prepare($sql);
    if ($stmt->execute($data)) {
        $_SESSION['message'] = "Enseignant ajouté avec succès !";
        $_SESSION['message_type'] = "success";
        header('Location: enseignant_liste.php');
        exit;
    } else {
        $_SESSION['message'] = "Erreur lors de l'ajout de l'enseignant.";
        $_SESSION['message_type'] = "danger";
    }
}
?>

<h2>Ajouter un Enseignant</h2>

<form method="post">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" class="form-control" name="nom" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" class="form-control" name="prenom" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Spécialité</label>
                <input type="text" class="form-control" name="specialite" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Contact</label>
                <input type="text" class="form-control" name="contact">
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" class="form-control" name="email">
            </div>
            <div class="mb-3">
                <label class="form-label">Photo</label>
                <input type="file" class="form-control" name="photo">
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="enseignant_liste.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>