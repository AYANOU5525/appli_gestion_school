<?php
require_once '../includes/functions.php';

if (!isset($_GET['id'])) { echo 'ID manquant'; exit; }
$id = intval($_GET['id']);

// Vérifier dépendances (étudiants)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiant WHERE id_parcours = ?");
$stmt->execute([$id]);
$countEtu = (int)$stmt->fetchColumn();


$stmt = $pdo->prepare("DELETE FROM parcours WHERE id_parcours = ?");
$stmt->execute([$id]);
header('Location: parcours_liste.php');
exit;


