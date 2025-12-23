<?php
// This file will handle the HTML display of the bulletin.
require_once '../includes/header.php';
require_once '../config/database.php'; // $pdo connection is now available
require_once '../includes/functions.php';

// Fetch bulletin and notes data here as needed for the HTML display
// This part will need to be populated based on how bulletin data is passed or fetched for the view

$id_bulletin = isset($_GET['id']) ? intval($_GET['id']) : 0;

$bulletin = [];
$notes = [];
$anneeUniv = '2023-2024'; // Placeholder, replace with actual logic to fetch
$semestreLib = 'Semestre 1'; // Placeholder
$creditsObtenus = 0; // Placeholder
$creditsTotaux = 0; // Placeholder
$totalClasse = 0; // Placeholder

if ($id_bulletin > 0) {
    // Récupérer infos bulletin + étudiant + classe, filière, parcours
    $sql = "SELECT b.id_bulletin, b.periode, b.moyenne, b.rang, b.mention, b.appreciation,
                   e.nom, e.prenom, e.matricule, c.nom_classe,
                   f.nom_filiere, p.nom_parcours
            FROM bulletin b
            JOIN etudiant e ON b.id_etudiant = e.id_etudiant
            JOIN classe c ON e.id_classe = c.id_classe
            LEFT JOIN filiere f ON e.id_filiere = f.id_filiere
            LEFT JOIN parcours p ON e.id_parcours = p.id_parcours
            WHERE b.id_bulletin = ?";
    $stmt = $pdo->prepare($sql); // Use $pdo->prepare
    $stmt->execute([$id_bulletin]); // PDO execute with array
    $bulletin = $stmt->fetch(PDO::FETCH_ASSOC); // PDO fetch_assoc

    // Récupérer les notes de ce bulletin
    $sqlNotes = "SELECT m.nom_matiere, m.coefficient, n.note_cc, n.note_exam, n.moyenne_matiere
                 FROM note n
                 JOIN matiere m ON n.id_matiere = m.id_matiere
                 WHERE n.id_bulletin = ?";
    $stmt2 = $pdo->prepare($sqlNotes); // Use $pdo->prepare
    $stmt2->execute([$id_bulletin]); // PDO execute with array
    $notes = $stmt2->fetchAll(PDO::FETCH_ASSOC); // Fetch all notes

    // Calculate credits
    foreach ($notes as $n) {
        $creditsTotaux += ($n['coefficient'] ?? 0);
        if (isset($n['moyenne_matiere']) && (float)($n['moyenne_matiere'] ?? 0) >= 10) { // Assuming 10 is passing grade
            $creditsObtenus += ($n['coefficient'] ?? 0);
        }
    }

    // Get total students in class for rang (This would require more complex logic based on the full class data)
    // For now, let's just use a placeholder
    $sqlTotalClass = "SELECT COUNT(*) AS total FROM etudiant WHERE id_classe = (SELECT id_classe FROM etudiant WHERE id_etudiant = ?)";
    $stmtTotalClass = $pdo->prepare($sqlTotalClass); // Use $pdo->prepare
    $stmtTotalClass->execute([$bulletin['id_etudiant'] ?? 0]); // PDO execute with array
    $totalClasseData = $stmtTotalClass->fetch(PDO::FETCH_ASSOC); // PDO fetch_assoc
    $totalClasse = $totalClasseData['total'] ?? 0;
}


?>
<style>
/* Styles spécifiques au relevé, inspirés du modèle fourni */
* { box-sizing: border-box; }
.grade-report { background: #fff; width: 100%; max-width: 900px; margin: 0 auto; border-radius: 12px; box-shadow: 0 8px 24px rgba(0,0,0,0.1); overflow: hidden; }
.grade-report .header { background: linear-gradient(135deg, #1a237e, #283593); color: #fff; padding: 24px; text-align: center; }
.grade-report .university { font-size: 22px; font-weight: 700; margin-bottom: 6px; }
.grade-report .title { font-size: 18px; opacity: 0.95; }
.grade-report .student-info { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; background-color: #3949ab; padding: 16px; color: #fff; }
.grade-report .info-item { display: flex; flex-direction: column; }
.grade-report .info-label { font-size: 12px; opacity: 0.85; margin-bottom: 4px; }
.grade-report .info-value { font-size: 16px; font-weight: 500; }
.grades-table { width: 100%; border-collapse: collapse; }
.grades-table th { background-color: #e8eaf6; padding: 12px; text-align: left; font-weight: 600; color: #1a237e; border-bottom: 2px solid #c5cae9; }
.grades-table td { padding: 12px; border-bottom: 1px solid #eee; }
.grades-table tr:nth-child(even) { background-color: #f9f9fc; }
.subject { font-weight: 500; }
.grade { text-align: center; } /* Removed font-weight: 700 here as it's set by classes */
.excellent { color: #2e7d32; font-weight: 700; }
.good { color: #689f38; font-weight: 700; }
.average { color: #f57c00; font-weight: 700; }
.poor { color: #d32f2f; font-weight: 700; }
.credit { text-align: center; }
.summary { padding: 16px; background-color: #f9f9fc; display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.summary-item { padding: 14px; background: #fff; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
.summary-title { font-size: 13px; color: #666; margin-bottom: 8px; }
.summary-value { font-size: 22px; font-weight: 700; color: #1a237e; }
.gpa-scale { font-size: 12px; color: #888; margin-top: 4px; }
.footer { padding: 16px; text-align: center; color: #666; font-size: 12px; border-top: 1px solid #eee; }
@media (max-width: 600px) { .grade-report .student-info, .summary { grid-template-columns: 1fr; } .grades-table { font-size: 14px; } .grades-table th, .grades-table td { padding: 10px; } }
.actions-top { display:flex; justify-content:flex-end; padding: 12px; }
.text-center { text-align: center; }
</style>

<div class="actions-top">
	<button class="btn btn-outline-secondary" onclick="window.print()"><i class="bi bi-printer"></i> Imprimer</button>
</div>

<div class="grade-report">
	<div class="header">
		<div class="university">ÉCOLE SUPÉRIEURE DES ARTS ET DE LA MODE</div>
		<div class="title">RELEVÉ DE NOTES OFFICIEL</div>
	</div>

	<div class="student-info">
		<div class="info-item">
			<span class="info-label">NOM</span>
			<span class="info-value"><?= htmlspecialchars($bulletin['nom'] ?? '') ?></span>
		</div>
		<div class="info-item">
			<span class="info-label">PRÉNOM</span>
			<span class="info-value"><?= htmlspecialchars($bulletin['prenom'] ?? '') ?></span>
		</div>
		<div class="info-item">
			<span class="info-label">N° ÉTUDIANT</span>
			<span class="info-value"><?= htmlspecialchars($bulletin['matricule'] ?? '') ?></span>
		</div>
		<div class="info-item">
			<span class="info-label">FILIÈRE</span>
			<span class="info-value"><?= htmlspecialchars($bulletin['nom_filiere'] ?? '') ?></span>
		</div>
		<div class="info-item">
			<span class="info-label">PARCOURS</span>
			<span class="info-value"><?= htmlspecialchars($bulletin['nom_parcours'] ?? '') ?></span>
		</div>
		<div class="info-item">
			<span class="info-label">ANNÉE UNIVERSITAIRE</span>
			<span class="info-value"><?= htmlspecialchars($anneeUniv) ?></span>
		</div>
		<div class="info-item">
			<span class="info-label">SEMESTRE</span>
			<span class="info-value"><?= htmlspecialchars($semestreLib) ?></span>
		</div>
	</div>

	<table class="grades-table">
		<thead>
			<tr>
				<th>Matière</th>
				<th>Crédits</th>
				<th>Note</th>
				<th>Appréciation</th>
			</tr>
		</thead>
		<tbody>
			<?php if (empty($notes)): ?>
			<tr><td colspan="4" class="text-center">Aucune note disponible pour ce bulletin.</td></tr>
			<?php else: ?>
			<?php foreach ($notes as $n): ?>
			<?php $mm = isset($n['moyenne_matiere']) ? (float)$n['moyenne_matiere'] : 0.0; $cls = classeNoteCss($mm); ?>
			<tr>
				<td class="subject"><?= htmlspecialchars($n['nom_matiere'] ?? '') ?></td>
				<td class="credit"><?= htmlspecialchars($n['coefficient'] ?? '') ?></td>
				<td class="grade <?= $cls ?>"><?= number_format($mm, 1) ?></td>
				<td><?= appreciationTexte($mm) ?></td>
			</tr>
			<?php endforeach; ?>
			<?php endif; ?>
		</tbody>
	</table>

	<div class="summary">
		<div class="summary-item">
			<div class="summary-title">MOYENNE GÉNÉRALE</div>
			<div class="summary-value"><?= number_format((float)($bulletin['moyenne'] ?? 0), 2) ?>/20</div>
		</div>
		<div class="summary-item">
			<div class="summary-title">CRÉDITS OBTENUS</div>
			<div class="summary-value"><?= number_format($creditsObtenus, 0) ?>/<?= number_format($creditsTotaux, 0) ?></div>
		</div>
		<div class="summary-item">
			<div class="summary-title">MENTION</div>
			<div class="summary-value"><?= htmlspecialchars($bulletin['mention'] ?? '') ?></div>
		</div>
		<div class="summary-item">
			<div class="summary-title">RANG</div>
			<div class="summary-value"><?= (int)($bulletin['rang'] ?? 0) ?>ème/<?= (int)$totalClasse ?></div>
			<div class="gpa-scale">Période: <?= htmlspecialchars($bulletin['periode'] ?? '') ?></div>
		</div>
	</div>

	<div class="footer">
		Relevé généré électroniquement le <?= date('d/m/Y') ?> - Valide sans signature
	</div>
</div>

<?php require_once '../includes/footer.php'; ?>
