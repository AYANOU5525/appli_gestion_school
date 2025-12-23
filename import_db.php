<?php
require_once 'config/database.php';

try {
    $sql = file_get_contents('gestion_ecole.sql');

    // Suppression des commentaires et des lignes vides pour éviter les erreurs PDO
    $sql = preg_replace('/--.*\n/', '', $sql);
    $sql = preg_replace('/\/\*.*?\*\//s', '', $sql);

    // Découpage par point-virgule (attention aux points-virgules dans les données, mais ici c'est un dump standard)
    $queries = explode(';', $sql);

    $count = 0;
    foreach ($queries as $query) {
        $query = trim($query);
        if (!empty($query)) {
            $pdo->exec($query);
            $count++;
        }
    }

    echo "Importation réussie ! $count requêtes exécutées.";
} catch (Exception $e) {
    die("Erreur d'importation : " . $e->getMessage());
}
