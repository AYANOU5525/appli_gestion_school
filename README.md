# Système de Gestion de l'École de Stylisme et Modélisme

## 🎯 Description
Application web PHP complète pour la gestion d'une école spécialisée en stylisme et modélisme, incluant la gestion des étudiants, enseignants, notes, bulletins et finances. L'école propose un parcours licence sur 3 ans.

## 🚀 Installation et Test

### Prérequis
- Serveur web (Apache/Nginx) avec PHP 7.4+
- MySQL/MariaDB
- WAMP/XAMPP (déjà configuré dans votre environnement)

### Configuration
1. **Base de données** : Le fichier `config/database.php` est déjà configuré pour WAMP
2. **Dépendances** : Bootstrap 5 et Bootstrap Icons sont chargés via CDN

### 🎯 Démarrage Rapide
1. **Importez la base** : Utilisez `gestion_ecole.sql` (déjà configuré pour le stylisme)
2. **Testez les menus** : Vérifiez que `test_dropdown.php` fonctionne
3. **Gérez vos classes** : Accédez au module "Gérer les Classes"

### Test des Menus Déroulants
Le problème des menus déroulants qui ne s'ouvraient pas a été résolu en ajoutant :

1. **JavaScript Bootstrap** dans `includes/footer.php`
2. **Styles personnalisés** dans `assets/css/style.css`
3. **Page de test** : `test_dropdown.php`

### Initialisation des Classes
Les classes de licence en stylisme et modélisme (3 niveaux) sont automatiquement créées via :

1. **Base de données pré-configurée** : `gestion_ecole.sql` (déjà configuré pour le stylisme)
2. **Script PHP d'Initialisation** : `matieres_classes/init_classes.php` (pour nouvelles installations)
3. **Documentation** : `database/README.md`

## 📁 Structure du Projet

```
Gestion_ecole/
├── assets/
│   └── css/
│       └── style.css          # Styles personnalisés
├── bulletins/                 # Gestion des bulletins et notes
├── config/
│   ├── database.php          # Configuration base de données
│   └── ecole_info.php        # Configuration spécifique de l'école
├── database/                  # Scripts d'initialisation
│   ├── init_classes.sql       # Script SQL des classes
│   └── README.md              # Documentation des classes
├── enseignants/              # Gestion du personnel enseignant
├── etudiants/                # Gestion des étudiants
├── finances/                 # Gestion financière
├── includes/
│   ├── header.php            # En-tête avec navigation
│   ├── footer.php            # Pied de page avec scripts
│   └── functions.php         # Fonctions utilitaires
├── matieres_classes/         # Gestion des matières et classes
│   ├── classe_liste.php      # Liste des classes
│   ├── classe_ajout.php      # Ajout/modification de classes
│   └── init_classes.php      # Script d'initialisation PHP
├── index.php                 # Page d'accueil
├── test_dropdown.php         # Page de test des menus
├── gestion_ecole.sql         # Base de données existante
└── README.md                 # Ce fichier
```

## 🔧 Fonctionnalités

### ✅ Modules Implémentés
- **Étudiants** : CRUD complet avec photos
- **Enseignants** : Gestion du personnel
- **Matières & Classes** : Organisation pédagogique
- **Bulletins** : Calcul automatique des moyennes et mentions
- **Finances** : Suivi des paiements et dépenses

### 🎨 Interface
- **Bootstrap 5** pour un design moderne et responsive
- **Bootstrap Icons** pour les icônes
- **Styles personnalisés** pour une meilleure expérience utilisateur
- **Navigation déroulante** fonctionnelle

## 🧪 Test des Menus Déroulants

### Problème Résolu
Les menus déroulants ne fonctionnaient pas car il manquait :
- Le JavaScript Bootstrap 5
- Les scripts d'initialisation

### Solution Appliquée
1. Ajout de `bootstrap.bundle.min.js` dans le footer
2. Scripts personnalisés pour améliorer l'interactivité
3. Styles CSS pour une meilleure apparence

### Comment Tester
1. Ouvrir `index.php` dans votre navigateur
2. Cliquer sur les modules dans la navigation
3. Vérifier que les listes déroulantes s'ouvrent
4. Utiliser `test_dropdown.php` pour un test complet

## 🎯 Points Forts
- **Architecture modulaire** bien organisée
- **Interface utilisateur moderne** et intuitive
- **Calculs automatiques** des moyennes et mentions
- **Code sécurisé** avec PDO et requêtes préparées
- **Design responsive** pour tous les appareils

## 🔮 Améliorations Futures
- Système d'authentification
- Validation des données côté serveur
- Gestion des sessions
- Export des données en PDF/Excel
- API REST pour intégrations

## 📞 Support
Pour toute question ou problème, vérifiez d'abord :
1. Que tous les fichiers sont présents
2. Que la base de données est accessible
3. Que les permissions des fichiers sont correctes

---

**Note** : Ce projet est maintenant entièrement fonctionnel avec des menus déroulants opérationnels ! 🎉
