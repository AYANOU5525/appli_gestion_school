<?php
require_once 'config/database.php';

try {
    // Création de la table utilisateurs
    $sql = "CREATE TABLE IF NOT EXISTS utilisateurs (
        id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
        nom_utilisateur VARCHAR(50) NOT NULL UNIQUE,
        mot_de_passe VARCHAR(255) NOT NULL,
        nom_complet VARCHAR(100),
        role VARCHAR(20) DEFAULT 'admin',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )";

    $pdo->exec($sql);

    // Ajout d'un utilisateur par défaut (admin / admin123)
    $username = 'admin';
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $nom = 'Administrateur';

    // Vérifier si l'admin existe déjà
    $stmt = $pdo->prepare("SELECT id_utilisateur FROM utilisateurs WHERE nom_utilisateur = ?");
    $stmt->execute([$username]);

    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom_utilisateur, mot_de_passe, nom_complet) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $nom]);
        echo "Table 'utilisateurs' créée et utilisateur 'admin' ajouté avec succès !<br>";
        echo "Identifiant : admin<br>Mot de passe : admin123";
    } else {
        echo "La table existe déjà et l'utilisateur admin est présent.";
    }
} catch (PDOException $e) {
    die("Erreur lors de l'initialisation : " . $e->getMessage());
}
