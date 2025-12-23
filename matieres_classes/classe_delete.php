
<?php
require_once '../includes/functions.php';
if (isset($_GET['id'])) {
    global $pdo;
    $id = intval($_GET['id']);
    // Vérifier s'il y a des étudiants liés à cette classe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiant WHERE id_classe = ?");
    $stmt->execute([$id]);
    $count = $stmt->fetchColumn();
    if ($count > 0) {
        echo '<div style="margin:2em;" class="alert alert-danger">Suppression impossible : des étudiants sont encore inscrits dans cette classe.<br><a href="classe_liste.php" class="btn btn-secondary mt-2">Retour</a></div>';
        exit;
    }
    // Si aucun étudiant, on peut supprimer
    $stmt = $pdo->prepare("DELETE FROM classe WHERE id_classe = ?");
    $stmt->execute([$id]);
    header('Location: classe_liste.php');
    exit;
} else {
    echo "ID de classe manquant.";
}
?>
