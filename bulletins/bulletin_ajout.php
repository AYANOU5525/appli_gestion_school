<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

// Données pour le formulaire
$filieres = $pdo->query("SELECT * FROM filiere ORDER BY nom_filiere")->fetchAll(PDO::FETCH_ASSOC);
$niveaux = $pdo->query("SELECT * FROM niveau ORDER BY id_niveau")->fetchAll(PDO::FETCH_ASSOC);
$parcoursList = $pdo->query("SELECT * FROM parcours ORDER BY nom_parcours")->fetchAll(PDO::FETCH_ASSOC);

$message = '';

function calculerMention($moyenne) {
	if ($moyenne === null) return '';
	if ($moyenne >= 16) return 'Excellent';
	if ($moyenne >= 14) return 'Bien';
	if ($moyenne >= 12) return 'Assez Bien';
	if ($moyenne >= 10) return 'Passable';
	return 'Insuffisant';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$periode = trim(isset($_POST['periode']) ? $_POST['periode'] : '');
	$id_filiere = intval(isset($_POST['id_filiere']) ? $_POST['id_filiere'] : 0);
	$id_niveau = intval(isset($_POST['id_niveau']) ? $_POST['id_niveau'] : 0);
	$id_parcours = intval(isset($_POST['id_parcours']) ? $_POST['id_parcours'] : 0);
	
	if (!$periode || !$id_filiere || !$id_niveau || !$id_parcours || empty($_FILES['fichier']['tmp_name'])) {
		$message = '<div class="alert alert-danger">Veuillez remplir tous les champs et sélectionner un fichier.</div>';
	} else {
		// Lire le CSV: entêtes attendues: matricule,code_matiere,note_cc,note_exam
		$f = fopen($_FILES['fichier']['tmp_name'], 'r');
		if (!$f) {
			$message = '<div class="alert alert-danger">Impossible de lire le fichier.</div>';
		} else {
			$header = fgetcsv($f, 0, ';');
			if (!$header) $header = fgetcsv($f, 0, ',');
			$delimiter = isset($header[0]) && strpos(implode('|',$header), ';') !== false ? ';' : ',';
			if (!$header || count($header) < 4) {
				$message = '<div class="alert alert-danger">Entêtes CSV invalides. Attendu: matricule,code_matiere,note_cc,note_exam</div>';
			} else {
				// Normaliser entêtes
				$headersLower = array_map(function($h){ return strtolower(trim($h)); }, $header);
				$idxMat = array_search('matricule', $headersLower);
				$idxCode = array_search('code_matiere', $headersLower);
				$idxCc   = array_search('note_cc', $headersLower);
				$idxEx   = array_search('note_exam', $headersLower);
				if ($idxMat === false || $idxCode === false || $idxCc === false || $idxEx === false) {
					$message = '<div class="alert alert-danger">Entêtes CSV manquantes. Attendu: matricule, code_matiere, note_cc, note_exam</div>';
				} else {
					$nbLignes = 0; $nbNotes = 0; $erreurs = [];
					// Préparer cache matières et étudiants
					$cacheMatieres = [];
					$cacheEtudiants = [];
					
					while (($row = fgetcsv($f, 0, $delimiter)) !== false) {
						$nbLignes++;
						$matricule = trim(isset($row[$idxMat]) ? $row[$idxMat] : '');
						$codeMatiere = trim(isset($row[$idxCode]) ? $row[$idxCode] : '');
						$noteCc = (isset($row[$idxCc]) && is_numeric($row[$idxCc])) ? (float)$row[$idxCc] : null;
						$noteEx = (isset($row[$idxEx]) && is_numeric($row[$idxEx])) ? (float)$row[$idxEx] : null;
						if ($matricule === '' || $codeMatiere === '' || $noteCc === null || $noteEx === null) {
							$erreurs[] = "Ligne $nbLignes: données incomplètes";
							continue;
						}
						// Étudiant par matricule + filière/niveau/parcours
						if (!isset($cacheEtudiants[$matricule])) {
							$stmt = $pdo->prepare("SELECT e.* FROM etudiant e JOIN classe c ON e.id_classe = c.id_classe WHERE e.matricule = ? AND c.id_filiere = ? AND c.id_niveau = ? AND e.id_parcours = ?");
							$stmt->execute([$matricule, $id_filiere, $id_niveau, $id_parcours]);
							$cacheEtudiants[$matricule] = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
						}
						$etudiant = $cacheEtudiants[$matricule];
						if (!$etudiant) { $erreurs[] = "Ligne $nbLignes: étudiant $matricule introuvable (filière/niveau/parcours)"; continue; }
						// Matière par code
						if (!isset($cacheMatieres[$codeMatiere])) {
							$stmt = $pdo->prepare("SELECT * FROM matiere WHERE code = ?");
							$stmt->execute([$codeMatiere]);
							$cacheMatieres[$codeMatiere] = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
						}
						$matiere = $cacheMatieres[$codeMatiere];
						if (!$matiere) { $erreurs[] = "Ligne $nbLignes: matière $codeMatiere introuvable"; continue; }
						
						// Récupérer/Créer bulletin pour (etudiant, periode)
						$stmt = $pdo->prepare("SELECT * FROM bulletin WHERE id_etudiant = ? AND periode = ?");
						$stmt->execute([$etudiant['id_etudiant'], $periode]);
						$bulletin = $stmt->fetch(PDO::FETCH_ASSOC);
						if (!$bulletin) {
							$stmt = $pdo->prepare("INSERT INTO bulletin (id_etudiant, periode, moyenne, rang, mention, appreciation) VALUES (?, ?, 0, NULL, '', '')");
							$stmt->execute([$etudiant['id_etudiant'], $periode]);
							$bulletinId = $pdo->lastInsertId();
						} else {
							$bulletinId = $bulletin['id_bulletin'];
						}
						
						// Insérer/mettre à jour note par matière
						$moyenneMatiere = round(($noteCc + $noteEx) / 2, 2);
						$stmt = $pdo->prepare("SELECT id_note FROM note WHERE id_bulletin = ? AND id_matiere = ?");
						$stmt->execute([$bulletinId, $matiere['id_matiere']]);
						$existing = $stmt->fetch(PDO::FETCH_ASSOC);
						if ($existing) {
							$stmt = $pdo->prepare("UPDATE note SET note_cc = ?, note_exam = ?, moyenne_matiere = ? WHERE id_note = ?");
							$stmt->execute([$noteCc, $noteEx, $moyenneMatiere, $existing['id_note']]);
						} else {
							$stmt = $pdo->prepare("INSERT INTO note (id_bulletin, id_matiere, note_cc, note_exam, moyenne_matiere) VALUES (?, ?, ?, ?, ?)");
							$stmt->execute([$bulletinId, $matiere['id_matiere'], $noteCc, $noteEx, $moyenneMatiere]);
						}
						$nbNotes++;
					}
					fclose($f);

					// Recalcul des moyennes et rangs pour la filière/niveau/parcours et la période
					$stmt = $pdo->prepare("SELECT b.id_bulletin, e.id_etudiant 
						FROM bulletin b 
						JOIN etudiant e ON b.id_etudiant = e.id_etudiant 
						JOIN classe c ON e.id_classe = c.id_classe
						WHERE c.id_filiere = ? AND c.id_niveau = ? AND e.id_parcours = ? AND b.periode = ?");
					$stmt->execute([$id_filiere, $id_niveau, $id_parcours, $periode]);
					$bulletinsClasse = $stmt->fetchAll(PDO::FETCH_ASSOC);
					$listeMoyennes = [];
					foreach ($bulletinsClasse as $b) {
						$stmtM = $pdo->prepare("SELECT n.moyenne_matiere, m.coefficient FROM note n JOIN matiere m ON n.id_matiere = m.id_matiere WHERE n.id_bulletin = ?");
						$stmtM->execute([$b['id_bulletin']]);
						$notes = $stmtM->fetchAll(PDO::FETCH_ASSOC);
						$total = 0; $coef = 0;
						foreach ($notes as $n) { $total += (float)$n['moyenne_matiere'] * (float)$n['coefficient']; $coef += (float)$n['coefficient']; }
						$moy = $coef > 0 ? round($total / $coef, 2) : 0;
						$listeMoyennes[$b['id_bulletin']] = $moy;
					}
					// Rangs
					arsort($listeMoyennes); // desc
					$rang = 1;
					foreach ($listeMoyennes as $idB => $moy) {
						$mention = calculerMention($moy);
						$stmtU = $pdo->prepare("UPDATE bulletin SET moyenne = ?, mention = ?, rang = ? WHERE id_bulletin = ?");
						$stmtU->execute([$moy, $mention, $rang, $idB]);
						$rang++;
					}

					$details = $nbNotes . ' note(s) importée(s).';
					if ($erreurs) { $details .= ' Erreurs: ' . count($erreurs) . ' (voir ci-dessous).'; }
					$message = '<div class="alert alert-success">Import terminé. ' . htmlspecialchars($details) . '</div>';
				}
			}
		}
	}
}
?>

<h2>Importer une Fiche de Notes</h2>

<?php if ($message) { echo $message; } ?>

<div class="alert alert-info">
	Format CSV attendu (séparateur ; ou ,) avec entêtes: <code>matricule, code_matiere, note_cc, note_exam</code>.
	<a href="modele_fiche_notes.csv" download>Télécharger un modèle</a>
</div>

<form method="post" enctype="multipart/form-data" class="row g-3">
	<div class="col-md-3">
		<label class="form-label">Période</label>
		<input type="text" name="periode" class="form-control" placeholder="Ex: Semestre 1 - 2024/2025" required>
	</div>
	<div class="col-md-3">
		<label class="form-label">Filière</label>
		<select name="id_filiere" class="form-select" required>
			<option value="">Sélectionner une filière</option>
			<?php foreach ($filieres as $f): ?>
			<option value="<?= $f['id_filiere'] ?>"><?= htmlspecialchars($f['nom_filiere']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-3">
		<label class="form-label">Niveau</label>
		<select name="id_niveau" class="form-select" required>
			<option value="">Sélectionner un niveau</option>
			<?php foreach ($niveaux as $n): ?>
			<option value="<?= $n['id_niveau'] ?>"><?= htmlspecialchars($n['nom_niveau']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-3">
		<label class="form-label">Parcours</label>
		<select name="id_parcours" class="form-select" required>
			<option value="">Sélectionner un parcours</option>
			<?php foreach ($parcoursList as $p): ?>
			<option value="<?= $p['id_parcours'] ?>"><?= htmlspecialchars($p['nom_parcours']) ?></option>
			<?php endforeach; ?>
		</select>
	</div>
	<div class="col-md-12">
		<label class="form-label">Fichier CSV</label>
		<input type="file" name="fichier" accept=".csv,text/csv" class="form-control" required>
	</div>
	<div class="col-12">
		<button type="submit" class="btn btn-primary">Importer</button>
		<a href="bulletin_liste.php" class="btn btn-secondary">Retour à la liste</a>
	</div>
</form>

<?php if (!empty($erreurs)): ?>
<div class="mt-4">
	<h5>Erreurs d'import</h5>
	<ul class="text-danger">
		<?php foreach ($erreurs as $err): ?>
		<li><?= htmlspecialchars($err) ?></li>
		<?php endforeach; ?>
	</ul>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>


