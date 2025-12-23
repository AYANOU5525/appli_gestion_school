<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Utilitaires
function calculerMentionLocal($moyenne) {
	if ($moyenne === null) return '';
	if ($moyenne >= 16) return 'Excellent';
	if ($moyenne >= 14) return 'Bien';
	if ($moyenne >= 12) return 'Assez Bien';
	if ($moyenne >= 10) return 'Passable';
	return 'Insuffisant';
}

// Filtres
$id_filiere = isset($_REQUEST['id_filiere']) ? intval($_REQUEST['id_filiere']) : 0;
$id_niveau = isset($_REQUEST['id_niveau']) ? intval($_REQUEST['id_niveau']) : 0;
$periode = isset($_REQUEST['periode']) ? trim($_REQUEST['periode']) : '';
$id_matiere = isset($_REQUEST['id_matiere']) ? intval($_REQUEST['id_matiere']) : 0;

// Données pour les sélecteurs
$filieres = $pdo->query("SELECT * FROM filiere ORDER BY nom_filiere")->fetchAll(PDO::FETCH_ASSOC);
$niveaux = $pdo->query("SELECT * FROM niveau ORDER BY id_niveau")->fetchAll(PDO::FETCH_ASSOC);

// Charger matières en fonction de la classe (filière/niveau de la classe)
$matieres = [];
{
	$params = [];
	$sqlMat = "SELECT * FROM matiere WHERE 1=1";
	if ($id_filiere) { $sqlMat .= " AND (id_filiere = ? OR id_filiere IS NULL)"; $params[] = $id_filiere; }
	if ($id_niveau) { $sqlMat .= " AND (id_niveau = ? OR id_niveau IS NULL)"; $params[] = $id_niveau; }
	$sqlMat .= " ORDER BY nom_matiere";
	if ($params) { $stmt = $pdo->prepare($sqlMat); $stmt->execute($params); }
	else { $stmt = $pdo->query($sqlMat); }
	$matieres = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$etudiants = [];
if ($id_filiere && $id_niveau) {
	$stmt = $pdo->prepare("SELECT e.* FROM etudiant e JOIN classe c ON e.id_classe = c.id_classe WHERE c.id_filiere = ? AND c.id_niveau = ? ORDER BY e.nom, e.prenom");
	$stmt->execute([$id_filiere, $id_niveau]);
	$etudiants = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$message = '';

// Traitement soumission des notes
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['sauvegarder']) && $id_filiere && $id_niveau && $id_matiere && $periode) {
	$devoirs = isset($_POST['devoir']) ? $_POST['devoir'] : [];
	$interros = isset($_POST['interro']) ? $_POST['interro'] : [];
	$exams = isset($_POST['exam']) ? $_POST['exam'] : [];

	$nbMaj = 0; $erreurs = [];
	foreach ($etudiants as $etu) {
		$eid = $etu['id_etudiant'];
		$dv = isset($devoirs[$eid]) && $devoirs[$eid] !== '' ? floatval($devoirs[$eid]) : null;
		$iq = isset($interros[$eid]) && $interros[$eid] !== '' ? floatval($interros[$eid]) : null;
		$ex = isset($exams[$eid]) && $exams[$eid] !== '' ? floatval($exams[$eid]) : null;
		if ($dv === null && $iq === null && $ex === null) { continue; }
		// Validation basique
		foreach (['Devoir'=>$dv,'Interrogation'=>$iq,'Composition'=>$ex] as $label=>$val) {
			if ($val !== null && ($val < 0 || $val > 20)) { $erreurs[] = $etu['matricule'] . " - $label hors bornes (0-20)"; }
		}
		if (!empty($erreurs)) { continue; }
		// Calcul CC = moyenne devoir/interro si disponibles
		$cc = null;
		if ($dv !== null && $iq !== null) { $cc = round(($dv + $iq)/2, 2); }
		elseif ($dv !== null) { $cc = $dv; }
		elseif ($iq !== null) { $cc = $iq; }
		$exam = $ex !== null ? $ex : null;

		// Bulletin (etudiant, periode)
		$stmt = $pdo->prepare("SELECT * FROM bulletin WHERE id_etudiant = ? AND periode = ?");
		$stmt->execute([$eid, $periode]);
		$bulletin = $stmt->fetch(PDO::FETCH_ASSOC);
		if (!$bulletin) {
			$stmt = $pdo->prepare("INSERT INTO bulletin (id_etudiant, periode, moyenne, rang, mention, appreciation) VALUES (?, ?, 0, NULL, '', '')");
			$stmt->execute([$eid, $periode]);
			$bulletinId = $pdo->lastInsertId();
		} else { $bulletinId = $bulletin['id_bulletin']; }

		// Note par matière
		$stmt = $pdo->prepare("SELECT id_note FROM note WHERE id_bulletin = ? AND id_matiere = ?");
		$stmt->execute([$bulletinId, $id_matiere]);
		$exist = $stmt->fetch(PDO::FETCH_ASSOC);
		// Recalcul moyenne_matiere si on a au moins une des deux infos
		$mm = null;
		if ($cc !== null && $exam !== null) { $mm = round(($cc + $exam)/2, 2); }
		elseif ($cc !== null) { $mm = $cc; }
		elseif ($exam !== null) { $mm = $exam; }
		if ($exist) {
			// Mettre à jour champs fournis uniquement
			$fields = [];$values = [];
			if ($cc !== null) { $fields[] = 'note_cc = ?'; $values[] = $cc; }
			if ($exam !== null) { $fields[] = 'note_exam = ?'; $values[] = $exam; }
			if ($mm !== null) { $fields[] = 'moyenne_matiere = ?'; $values[] = $mm; }
			if ($fields) {
				$sqlU = "UPDATE note SET ".implode(', ', $fields)." WHERE id_note = ?";
				$values[] = $exist['id_note'];
				$up = $pdo->prepare($sqlU); $up->execute($values); $nbMaj++;
			}
		} else {
			// Insérer si on a au moins cc ou exam
			if ($cc !== null || $exam !== null) {
				$stmt = $pdo->prepare("INSERT INTO note (id_bulletin, id_matiere, note_cc, note_exam, moyenne_matiere) VALUES (?, ?, ?, ?, ?)");
				$stmt->execute([$bulletinId, $id_matiere, $cc, $exam, $mm]);
				$nbMaj++;
			}
		}
	}

	// Recalcul moyennes/rangs pour la filière/niveau et la période
	if ($id_filiere && $id_niveau) {
		$stmt = $pdo->prepare("SELECT b.id_bulletin FROM bulletin b JOIN etudiant e ON b.id_etudiant = e.id_etudiant JOIN classe c ON e.id_classe = c.id_classe WHERE c.id_filiere = ? AND c.id_niveau = ? AND b.periode = ?");
		$stmt->execute([$id_filiere, $id_niveau, $periode]);
		$bulletinsClasse = $stmt->fetchAll(PDO::FETCH_ASSOC);
		$listeMoy = [];
		foreach ($bulletinsClasse as $b) {
			$stmtM = $pdo->prepare("SELECT n.moyenne_matiere, m.coefficient FROM note n JOIN matiere m ON n.id_matiere = m.id_matiere WHERE n.id_bulletin = ?");
			$stmtM->execute([$b['id_bulletin']]);
			$notes = $stmtM->fetchAll(PDO::FETCH_ASSOC);
			$total = 0; $coef = 0;
			foreach ($notes as $n) { $total += (float)$n['moyenne_matiere'] * (float)$n['coefficient']; $coef += (float)$n['coefficient']; }
			$moy = $coef > 0 ? round($total / $coef, 2) : 0;
			$listeMoy[$b['id_bulletin']] = $moy;
		}
		arsort($listeMoy);
		$r = 1;
		foreach ($listeMoy as $idB => $moy) {
			$mention = calculerMentionLocal($moy);
			$u = $pdo->prepare("UPDATE bulletin SET moyenne = ?, mention = ?, rang = ? WHERE id_bulletin = ?");
			$u->execute([$moy, $mention, $r, $idB]);
			$r++;
		}
	}

	$detail = $nbMaj . ' enregistrement(s) mis à jour.';
	if (!empty($erreurs)) { $detail .= ' Erreurs: '.count($erreurs); }
	$message = '<div class="alert alert-success">Saisie enregistrée. ' . htmlspecialchars($detail) . '</div>';
}
?>

<h2>Saisie des notes par filière, niveau et matière</h2>

<?php if ($message) { echo $message; } ?>

<form method="get" class="row g-3 mb-3">
	<div class="col-md-4">
		<label class="form-label">Filière</label>
		<select name="id_filiere" class="form-select" required>
			<option value="">Sélectionner une filière</option>
			<?php foreach ($filieres as $f): ?>
			<option value="<?= $f['id_filiere'] ?>" <?= $id_filiere == $f['id_filiere'] ? 'selected' : '' ?>><?= htmlspecialchars($f['nom_filiere']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-4">
		<label class="form-label">Niveau</label>
		<select name="id_niveau" class="form-select" required>
			<option value="">Sélectionner un niveau</option>
			<?php foreach ($niveaux as $n): ?>
			<option value="<?= $n['id_niveau'] ?>" <?= $id_niveau == $n['id_niveau'] ? 'selected' : '' ?>><?= htmlspecialchars($n['nom_niveau']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-4">
		<label class="form-label">Période</label>
		<input type="text" name="periode" class="form-control" placeholder="Ex: Semestre 1 - 2024/2025" value="<?= htmlspecialchars($periode) ?>" required>
	</div>
	<div class="col-md-4">
		<label class="form-label">Matière</label>
		<select name="id_matiere" class="form-select" required>
			<option value="">Sélectionner une matière</option>
			<?php foreach ($matieres as $m): ?>
			<option value="<?= $m['id_matiere'] ?>" <?= $id_matiere == $m['id_matiere'] ? 'selected' : '' ?>><?= htmlspecialchars($m['nom_matiere']) ?> (coef <?= htmlspecialchars($m['coefficient']) ?>)</option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-12">
		<button class="btn btn-primary" type="submit">Charger les étudiants</button>
	</div>
</form>

<?php if ($id_filiere && $id_niveau && $id_matiere && $periode && $etudiants): ?>
<?php
// Pré-chargement des notes existantes pour pré-remplir les champs
$prefill = [];
foreach ($etudiants as $etu) {
	$stmt = $pdo->prepare("SELECT n.note_cc, n.note_exam FROM note n 
		JOIN bulletin b ON n.id_bulletin = b.id_bulletin 
		WHERE b.id_etudiant = ? AND b.periode = ? AND n.id_matiere = ?");
	$stmt->execute([$etu['id_etudiant'], $periode, $id_matiere]);
	$prefill[$etu['id_etudiant']] = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<form method="post">
	<input type="hidden" name="id_filiere" value="<?= (int)$id_filiere ?>">
	<input type="hidden" name="id_niveau" value="<?= (int)$id_niveau ?>">
	<input type="hidden" name="periode" value="<?= htmlspecialchars($periode) ?>">
	<input type="hidden" name="id_matiere" value="<?= (int)$id_matiere ?>">
	<table class="table table-bordered table-striped">
		<thead>
			<tr>
				<th>Matricule</th>
				<th>Nom & Prénom</th>
				<th style="width: 160px;">Devoir</th>
				<th style="width: 180px;">Interrogation</th>
				<th style="width: 200px;">Composition (fin de période)</th>
			</tr>
		</thead>
		<tbody>
			<?php foreach ($etudiants as $etu): $p = isset($prefill[$etu['id_etudiant']]) ? $prefill[$etu['id_etudiant']] : null; $cc = $p ? (float)$p['note_cc'] : null; $ex = $p ? (float)$p['note_exam'] : null; ?>
			<tr>
				<td><?= htmlspecialchars($etu['matricule']) ?></td>
				<td><?= htmlspecialchars($etu['nom']) . ' ' . htmlspecialchars($etu['prenom']) ?></td>
				<td><input type="number" step="0.01" min="0" max="20" class="form-control" name="devoir[<?= (int)$etu['id_etudiant'] ?>]" value="<?= $cc !== null ? htmlspecialchars($cc) : '' ?>" placeholder="/20"></td>
				<td><input type="number" step="0.01" min="0" max="20" class="form-control" name="interro[<?= (int)$etu['id_etudiant'] ?>]" value="<?= $cc !== null ? htmlspecialchars($cc) : '' ?>" placeholder="/20"></td>
				<td><input type="number" step="0.01" min="0" max="20" class="form-control" name="exam[<?= (int)$etu['id_etudiant'] ?>]" value="<?= $ex !== null ? htmlspecialchars($ex) : '' ?>" placeholder="/20"></td>
			</tr>
			<?php endforeach; ?>
		</tbody>
	</table>
	<div class="mt-3">
		<button type="submit" name="sauvegarder" value="1" class="btn btn-success">Enregistrer les notes</button>
		<a href="note_saisie.php" class="btn btn-secondary">Réinitialiser</a>
	</div>
</form>
<?php elseif ($id_filiere && $id_niveau && $periode && !$id_matiere): ?>
<div class="alert alert-warning">Veuillez sélectionner une matière pour continuer.</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>


