<?php
require_once '../includes/functions.php';

if (!isset($_GET['id'])) { echo 'ID manquant'; exit; }
$id = intval($_GET['id']);

// Vérifier dépendances (classes ou étudiants)
$stmt = $pdo->prepare("SELECT COUNT(*) FROM classe WHERE id_filiere = ?");
$stmt->execute([$id]);
$countClasse = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("SELECT COUNT(*) FROM etudiant WHERE id_filiere = ?");
$stmt->execute([$id]);
$countEtu = (int)$stmt->fetchColumn();

$stmt = $pdo->prepare("DELETE FROM filiere WHERE id_filiere = ?");
$stmt->execute([$id]);
header('Location: filiere_liste.php');
exit;