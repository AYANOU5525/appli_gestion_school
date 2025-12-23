<?php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$matieres = [];
$sql = "SELECT m.id_matiere, m.nom_matiere, c.id_classe, c.nom_classe, f.nom_filiere, n.nom_niveau
        FROM matiere m
        JOIN classe_matiere cm ON m.id_matiere = cm.id_matiere
        JOIN classe c ON cm.id_classe = c.id_classe
        LEFT JOIN filiere f ON c.id_filiere = f.id_filiere
        LEFT JOIN niveau n ON c.id_niveau = n.id_niveau
        ORDER BY m.nom_matiere, f.nom_filiere, n.id_niveau, c.nom_classe";

$stmt = $pdo->query($sql);
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($result as $row) {
    $matieres[$row['id_matiere']]['nom_matiere'] = $row['nom_matiere'];
    $matieres[$row['id_matiere']]['classes'][] = [
        'id_classe' => $row['id_classe'],
        'nom_classe' => $row['nom_classe'],
        'nom_filiere' => $row['nom_filiere'],
        'nom_niveau' => $row['nom_niveau']
    ];
}

?>

<h2 class="mb-4">Saisie des notes par Classe et Matière</h2>

<?php if (empty($matieres)): ?>
    <div class="alert alert-info">Aucune matière ou classe n'est configurée pour la saisie des notes.</div>
<?php else: ?>
    <?php foreach ($matieres as $id_matiere => $matiere_data): ?>
        <div class="card mb-4">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">Matière : <?= htmlspecialchars($matiere_data['nom_matiere']) ?></h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th>Classe</th>
                                <th>Filière</th>
                                <th>Niveau</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($matiere_data['classes'] as $classe): ?>
                                <tr>
                                    <td><?= htmlspecialchars($classe['nom_classe']) ?></td>
                                    <td><?= htmlspecialchars($classe['nom_filiere']) ?></td>
                                    <td><?= htmlspecialchars($classe['nom_niveau']) ?></td>
                                    <td>
                                        <a href="note_saisie.php?id_matiere=<?= $id_matiere ?>&id_classe=<?= $classe['id_classe'] ?>" class="btn btn-primary btn-sm">
                                            <i class="bi bi-pencil-square"></i> Saisir notes
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
