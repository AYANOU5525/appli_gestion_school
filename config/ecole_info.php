<?php
/**
 * Configuration spécifique de l'école de Stylisme et Modélisme
 */

// Informations de l'école
define('ECOLE_NOM', 'École de Stylisme et Modélisme');
define('ECOLE_DESCRIPTION', 'Formation en stylisme et modélisme de mode');
define('ECOLE_TYPE', 'École spécialisée');
define('ECOLE_NIVEAU', 'Licence (3 ans)');

// Structure des classes
define('NOMBRE_FILIERES', 1);
define('NOMBRE_NIVEAUX', 3);
define('NOMBRE_CLASSES', 3);

// Filières disponibles
$FILIERES = [
    [
        'id' => 1,
        'nom' => 'Stylisme et Modélisme',
        'description' => 'Formation en stylisme et modélisme de mode',
        'duree' => '3 ans',
        'diplome' => 'Licence'
    ]
];

// Niveaux disponibles
$NIVEAUX = [
    [
        'id' => 1,
        'nom' => 'Licence 1',
        'description' => 'Première année de licence',
        'annee' => '1ère année'
    ],
    [
        'id' => 2,
        'nom' => 'Licence 2',
        'description' => 'Deuxième année de licence',
        'annee' => '2ème année'
    ],
    [
        'id' => 3,
        'nom' => 'Licence 3',
        'description' => 'Troisième année de licence',
        'annee' => '3ème année'
    ]
];

// Classes générées (après migration)
$CLASSES = [
    [
        'id' => 1,
        'nom' => 'Licence 1 - Stylisme et Modélisme',
        'id_filiere' => 1,
        'id_niveau' => 1,
        'description' => 'Première année de licence en stylisme et modélisme'
    ],
    [
        'id' => 2,
        'nom' => 'Licence 2 - Stylisme et Modélisme',
        'id_filiere' => 1,
        'id_niveau' => 2,
        'description' => 'Deuxième année de licence en stylisme et modélisme'
    ],
    [
        'id' => 3,
        'nom' => 'Licence 3 - Stylisme et Modélisme',
        'id_filiere' => 1,
        'id_niveau' => 3,
        'description' => 'Troisième année de licence en stylisme et modélisme'
    ]
];

// Informations sur l'initialisation
define('INIT_SCRIPT_PHP', 'matieres_classes/init_classes.php');
define('INIT_SCRIPT_SQL', 'database/init_classes.sql');

// Fonction pour obtenir les informations de l'école
function getEcoleInfo() {
    return [
        'nom' => ECOLE_NOM,
        'description' => ECOLE_DESCRIPTION,
        'type' => ECOLE_TYPE,
        'niveau' => ECOLE_NIVEAU,
        'filieres' => $GLOBALS['FILIERES'],
        'niveaux' => $GLOBALS['NIVEAUX'],
        'classes' => $GLOBALS['CLASSES']
    ];
}

// Fonction pour obtenir une classe par son niveau
function getClasseByNiveau($niveau) {
    global $CLASSES;
    foreach ($CLASSES as $classe) {
        if ($classe['id_niveau'] == $niveau) {
            return $classe;
        }
    }
    return null;
}

// Fonction pour obtenir toutes les classes d'une filière
function getClassesByFiliere($id_filiere) {
    global $CLASSES;
    $result = [];
    foreach ($CLASSES as $classe) {
        if ($classe['id_filiere'] == $id_filiere) {
            $result[] = $classe;
        }
    }
    return $result;
}

// Fonction pour vérifier si la migration a été effectuée
function isMigrationComplete() {
    global $pdo;
    try {
        $stmt = $pdo->query("SELECT COUNT(*) as total FROM filiere WHERE nom_filiere = 'Stylisme et Modélisme'");
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['total'] > 0;
    } catch (PDOException $e) {
        return false;
    }
}
?>
