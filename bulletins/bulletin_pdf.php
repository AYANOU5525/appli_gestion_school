<?php
require('../fpdf/fpdf.php');
include("../config/database.php"); // $pdo connection is now available

// No need to check $conn, as $pdo is established by database.php

// Récupération de l'étudiant et du bulletin via GET (ex: bulletin_pdf.php?id=1)
$id_bulletin = isset($_GET['id']) ? intval($_GET['id']) : 0;

// If no bulletin ID, redirect or show error
if ($id_bulletin === 0) {
    die("ID de bulletin manquant.");
}

// Récupérer infos bulletin + étudiant + classe
$sql = "SELECT b.id_bulletin, b.periode, b.moyenne, b.rang, b.mention, b.appreciation,
               e.nom, e.prenom, e.matricule, c.nom_classe
        FROM bulletin b
        JOIN etudiant e ON b.id_etudiant = e.id_etudiant
        JOIN classe c ON e.id_classe = c.id_classe
        WHERE b.id_bulletin = ?";
$stmt = $pdo->prepare($sql); // Use $pdo->prepare

if ($stmt === false) {
    die("Erreur de préparation de la requête: " . implode(' ', $pdo->errorInfo())); // PDO error handling
}

$stmt->execute([$id_bulletin]); // PDO execute with array
$bulletin = $stmt->fetch(PDO::FETCH_ASSOC); // PDO fetch_assoc

if (!$bulletin) {
    die("Bulletin introuvable.");
}

// Récupérer les notes de ce bulletin
$sqlNotes = "SELECT m.nom_matiere, m.coefficient, n.note_cc, n.note_exam, n.moyenne_matiere
             FROM note n
             JOIN matiere m ON n.id_matiere = m.id_matiere
             WHERE n.id_bulletin = ?";
$stmt2 = $pdo->prepare($sqlNotes); // Use $pdo->prepare

if ($stmt2 === false) {
    die("Erreur de préparation de la requête pour les notes: " . implode(' ', $pdo->errorInfo())); // PDO error handling
}

$stmt2->execute([$id_bulletin]); // PDO execute with array
$notes = $stmt2->fetchAll(PDO::FETCH_ASSOC); // Fetch all notes for FPDF loop

// Création du PDF
$pdf = new FPDF();
$pdf->AddPage();

// En-tête
$pdf->SetFont('Arial','B',16);
$pdf->Cell(190,10,'Bulletin de notes - '.($bulletin['periode'] ?? ''),0,1,'C');
$pdf->Ln(5);

// Infos étudiant
$pdf->SetFont('Arial','',12);
$pdf->Cell(100,10,'Nom : '.($bulletin['nom'] ?? '').' '.($bulletin['prenom'] ?? ''),0,0);
$pdf->Cell(90,10,'Classe : '.($bulletin['nom_classe'] ?? ''),0,1);
$pdf->Cell(100,10,'Matricule : '.($bulletin['matricule'] ?? ''),0,1);
$pdf->Ln(5);

// Tableau des notes
$pdf->SetFont('Arial','B',12);
$pdf->Cell(60,10,'Matiere',1);
$pdf->Cell(25,10,'Coef',1);
$pdf->Cell(25,10,'CC',1);
$pdf->Cell(25,10,'Examen',1);
$pdf->Cell(25,10,'Moyenne',1);
$pdf->Cell(30,10,'Ponderee',1,1);

$pdf->SetFont('Arial','',12);

$totalCoef = 0;
$totalPoints = 0;

foreach($notes as $row) { // Loop through fetched notes array
    $ponderee = ($row['moyenne_matiere'] ?? 0) * ($row['coefficient'] ?? 0);
    $totalCoef += ($row['coefficient'] ?? 0);
    $totalPoints += $ponderee;

    $pdf->Cell(60,10,($row['nom_matiere'] ?? ''),1);
    $pdf->Cell(25,10,($row['coefficient'] ?? ''),1,0,'C');
    $pdf->Cell(25,10,($row['note_cc'] ?? ''),1,0,'C');
    $pdf->Cell(25,10,($row['note_exam'] ?? ''),1,0,'C');
    $pdf->Cell(25,10,($row['moyenne_matiere'] ?? ''),1,0,'C');
    $pdf->Cell(30,10,number_format($ponderee,2),1,1,'C');
}

// Moyenne générale
$moyenneGen = ($totalCoef > 0) ? $totalPoints / $totalCoef : 0;
$pdf->Ln(5);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(190,10,'Moyenne generale : '.number_format($moyenneGen,2),0,1,'R');

// Mention + appréciation
$pdf->SetFont('Arial','',12);
$pdf->MultiCell(190,10,'Mention : '.($bulletin['mention'] ?? ''));
$pdf->MultiCell(190,10,'Appreciation : '.($bulletin['appreciation'] ?? ''));

$pdf->Output();
?>


