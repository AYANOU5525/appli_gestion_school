<?php
require_once '../config/database.php';

function getEtudiants() {
    global $pdo;
    $stmt = $pdo->query("SELECT e.*, c.nom_classe, f.nom_filiere, n.nom_niveau 
                         FROM etudiant e 
                         LEFT JOIN classe c ON e.id_classe = c.id_classe
                         LEFT JOIN filiere f ON c.id_filiere = f.id_filiere
                         LEFT JOIN niveau n ON c.id_niveau = n.id_niveau");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getEtudiantById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT e.*, c.nom_classe, f.nom_filiere, n.nom_niveau 
                           FROM etudiant e 
                           LEFT JOIN classe c ON e.id_classe = c.id_classe 
                           LEFT JOIN filiere f ON c.id_filiere = f.id_filiere
                           LEFT JOIN niveau n ON c.id_niveau = n.id_niveau
                           WHERE e.id_etudiant = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function getClasses() {
    global $pdo;
    $stmt = $pdo->query("SELECT *
                         FROM classe c
                         LEFT JOIN filiere f ON c.id_filiere = f.id_filiere
                         LEFT JOIN niveau n ON c.id_niveau = n.id_niveau
                         ORDER BY f.nom_filiere, n.id_niveau");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getClassesByFiliere($id_filiere = null) {
    global $pdo;
    $sql = "SELECT c.*, f.nom_filiere, n.nom_niveau 
             FROM classe c
             LEFT JOIN filiere f ON c.id_filiere = f.id_filiere
             LEFT JOIN niveau n ON c.id_niveau = n.id_niveau";
    
    if ($id_filiere) {
        $sql .= " WHERE c.id_filiere = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id_filiere]);
    } else {
        $stmt = $pdo->query($sql);
    }
    
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function appreciationTexte($moyenne) {
    if ($moyenne >= 18) return 'Excellent';
    if ($moyenne >= 16) return 'Très Bien';
    if ($moyenne >= 14) return 'Bien';
    if ($moyenne >= 12) return 'Assez Bien';
    if ($moyenne >= 10) return 'Passable';
    return 'Insuffisant';
}

function classeNoteCss($moyenne) {
    if ($moyenne >= 18) return 'excellent';
    if ($moyenne >= 14) return 'good';
    if ($moyenne >= 10) return 'average';
    return 'poor';
}

// Ajoutez d'autres fonctions utilitaires selon les besoins
?>