<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification de l'unicité du matricule
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiant WHERE matricule = ?");
    $stmt->execute([$_POST['matricule']]);
    if ($stmt->fetchColumn() > 0) {
        $_SESSION['message'] = "Le matricule existe déjà. Veuillez en choisir un autre.";
        $_SESSION['message_type'] = "danger";
    } else {
        // Traitement du formulaire
        $data = [
            'matricule' => $_POST['matricule'],
            'nom' => $_POST['nom'],
            'prenom' => $_POST['prenom'],
            'date_naissance' => $_POST['date_naissance'],
            'contact' => $_POST['contact'],
            'email' => $_POST['email'],
            'adresse' => $_POST['adresse'],
            'id_filiere' => $_POST['id_filiere'],
            'id_niveau' => $_POST['id_niveau'],
            'id_parcours' => $_POST['id_parcours']
        ];

        $sql = "INSERT INTO etudiant (matricule, nom, prenom, date_naissance, contact, email, adresse, id_filiere, id_niveau, id_parcours) 
                VALUES (:matricule, :nom, :prenom, :date_naissance, :contact, :email, :adresse, :id_filiere, :id_niveau, :id_parcours)";

        $stmt = $pdo->prepare($sql);
        if ($stmt->execute($data)) {
            $_SESSION['message'] = "Étudiant ajouté avec succès !";
            $_SESSION['message_type'] = "success";
            header('Location: etudiant_liste.php');
            exit;
        } else {
            $_SESSION['message'] = "Erreur lors de l'ajout de l'étudiant.";
            $_SESSION['message_type'] = "danger";
        }
    }
}

$filieres = $pdo->query("SELECT * FROM filiere ORDER BY nom_filiere")->fetchAll(PDO::FETCH_ASSOC);
$niveaux = $pdo->query("SELECT * FROM niveau ORDER BY id_niveau")->fetchAll(PDO::FETCH_ASSOC);
$parcours = $pdo->query("SELECT * FROM parcours ORDER BY nom_parcours")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Ajouter un Étudiant</h2>

<form method="post" enctype="multipart/form-data">
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label class="form-label">Matricule</label>
                <input type="text" class="form-control" name="matricule" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nom</label>
                <input type="text" class="form-control" name="nom" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Prénom</label>
                <input type="text" class="form-control" name="prenom" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Date de naissance</label>
                <input type="date" class="form-control" name="date_naissance" required>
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
                <label class="form-label">Adresse</label>
                <textarea class="form-control" name="adresse" rows="3"></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Filière</label>
                <select class="form-select" name="id_filiere" required>
                    <option value="">Sélectionner une filière</option>
                    <?php foreach ($filieres as $f): ?>
                        <option value="<?= $f['id_filiere'] ?>"><?= htmlspecialchars($f['nom_filiere']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Niveau</label>
                <select class="form-select" name="id_niveau" required>
                    <option value="">Sélectionner un niveau</option>
                    <?php foreach ($niveaux as $n): ?>
                        <option value="<?= $n['id_niveau'] ?>"><?= htmlspecialchars($n['nom_niveau']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Parcours</label>
                <select class="form-select" name="id_parcours" required>
                    <option value="">Sélectionner un parcours</option>
                    <?php foreach ($parcours as $p): ?>
                        <option value="<?= $p['id_parcours'] ?>"><?= htmlspecialchars($p['nom_parcours']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Photo</label>
                <input type="file" class="form-control" name="photo">
            </div>
        </div>
    </div>
    <button type="submit" class="btn btn-primary">Enregistrer</button>
    <a href="etudiant_liste.php" class="btn btn-secondary">Annuler</a>
</form>

<?php require_once '../includes/footer.php'; ?>