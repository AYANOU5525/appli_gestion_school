# Système de Gestion de l'École de Stylisme et Modélisme

## 🎯 Description
Application web PHP complète pour la gestion d'une école spécialisée en stylisme et modélisme, incluant la gestion des étudiants, enseignants, notes, bulletins et finances. L'école propose un parcours licence sur 3 ans.

## 🚀 Installation et Test

### Prérequis
- Serveur web (Apache/Nginx) avec PHP 7.4+
- MySQL/MariaDB
- WAMP/XAMPP

### Configuration
1. **Base de données** : Le fichier `config/database.php` est déjà configuré pour WAMP
2. **Dépendances** : Bootstrap 5 et Bootstrap Icons sont chargés via CDN

### 🎯 Démarrage Rapide
1. **Importez la base** : Utilisez `gestion_ecole.sql` (déjà configuré pour le stylisme)
2. **Testez les menus** : Vérifiez que `test_dropdown.php` fonctionne
3. **Gérez vos classes** : Accédez au module "Gérer les Classes"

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
