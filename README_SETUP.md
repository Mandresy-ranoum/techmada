# 🏢 Système RH - Enterprise TechMada

## 📋 Vue d'ensemble

Application de gestion des ressources humaines construite avec **CodeIgniter 4** et **MySQL**.

### Fonctionnalités
- ✅ Gestion des demandes de congés
- ✅ Calcul automatique des soldes
- ✅ Authentification par rôles (Admin, RH, Employé)
- ✅ Gestion des employés et départements
- ✅ Historique des congés et approbations

---

## 🚀 Installation

### Prérequis
- PHP 7.4+ avec extensions MySQLi
- MySQL 5.7+ ou MariaDB 10.2+
- Composer
- Git

### Étapes d'installation

#### 1. Cloner le projet (si nécessaire)
```bash
git clone <repo-url>
cd projet1305
```

#### 2. Installer les dépendances
```bash
composer install
```

#### 3. Configurer l'environnement
```bash
cp env .env
```

Modifiez `.env` avec vos paramètres MySQL :
```env
CI_ENVIRONMENT = development
database.default.hostname = localhost
database.default.database = rh_system
database.default.username = root
database.default.password = 
```

#### 4. Créer la base de données

**Option A : Importer le fichier SQL (Recommandé)**

```bash
# Assurez-vous que MySQL/MariaDB est en cours d'exécution
mysql -u root -p < bd.sql
```

**Option B : Utiliser les migrations CodeIgniter**

```bash
php spark migrate
```

#### 5. Charger les données de test (Seeders)

```bash
php spark db:seed DepartementSeeder
php spark db:seed TypeCongeSeeder
php spark db:seed EmployeSeeder
php spark db:seed SoldeSeeder
```

#### 6. Démarrer le serveur développement

```bash
php spark serve
```

L'application sera accessible à : **http://localhost:8080**

---

## 👤 Comptes de test

| Rôle | Email | Mot de passe | Département |
|------|-------|--------------|-------------|
| **Admin** | admin@techmada.fr | admin123 | RH |
| **RH** | marie.dupont@techmada.fr | rh123 | RH |
| **Employé** | jean.martin@techmada.fr | emp123 | Informatique |
| **Employé** | paul.bernard@techmada.fr | emp123 | Informatique |
| **Employé** | sophie.durand@techmada.fr | emp123 | Finance |
| **Employé** | pierre.lemoine@techmada.fr | emp123 | Ventes |

---

## 📁 Structure du projet

```
projet1305/
├── app/
│   ├── Controllers/          # Contrôleurs (Auth, Employe, RH, Admin)
│   ├── Models/               # Modèles Eloquent
│   ├── Views/
│   │   ├── auth/             # Authentification
│   │   ├── employe/          # Espace employé
│   │   ├── rh/               # Espace RH
│   │   ├── admin/            # Espace administrateur
│   │   └── layouts/          # Templates principaux
│   ├── Filters/              # Filtres (authentification, rôles)
│   ├── Config/
│   │   ├── Routes.php        # Configuration des routes
│   │   ├── Filters.php       # Configuration des filtres
│   │   └── Database.php      # Configuration BDD
│   └── Database/
│       ├── Migrations/       # Migrations SQL
│       └── Seeds/            # Seeders
├── public/
│   └── index.php             # Entrée de l'application
├── system/                   # Framework CI4
├── writable/                 # Fichiers temporaires
├── .env                      # Configuration environnement
├── bd.sql                    # Script SQL complet
└── composer.json             # Dépendances PHP
```

---

## 🔐 Authentification et Sécurité

### Filtre de rôle
L'application utilise un filtre `RoleFilter` pour protéger les routes :

- `/employe/*` → Accessible aux employés uniquement
- `/rh/*` → Accessible aux RH et admins
- `/admin/*` → Accessible aux admins uniquement

### Mot de passe
Les mots de passe sont hashés avec bcrypt (`PASSWORD_BCRYPT`).

---

## 📊 Fonctionnalités principales

### 👤 Espace Employé
- Voir le tableau de bord avec soldes
- Soumettre une demande de congé
- Voir ses demandes en attente/approuvées
- Annuler une demande en attente
- Gérer son profil (nom, mot de passe)

### 👔 Espace RH
- Tableau de bord avec statistiques
- Valider/refuser les demandes de congé
- Ajouter des commentaires
- Consulter les soldes des employés
- Déduits automatiquement les jours approuvés

### ⚙️ Espace Admin
- Gestion complète des employés (CRUD)
- Gestion des départements
- Gestion des types de congé
- Gestion des soldes annuels
- Historique complet des demandes

---

## 🗄️ Modèle de données

### Tables principales

**employes**
- id, nom, prenom, email, password, role, departement_id, date_embauche, actif

**conges**
- id, employe_id, type_conge_id, date_debut, date_fin, nb_jours, motif, statut, commentaire_rh, traite_par

**soldes**
- id, employe_id, type_conge_id, annee, jours_attribues, jours_pris

**types_conge**
- id, libelle, jours_annuels, deductible

**departements**
- id, nom, description

---

## 🛠️ Routes principales

| Méthode | Route | Description |
|---------|-------|-------------|
| GET | `/` | Page de connexion |
| POST | `/login` | Traiter la connexion |
| GET | `/logout` | Déconnexion |
| GET | `/employe/dashboard` | Tableau de bord employé |
| GET | `/rh/conges` | Gérer les demandes RH |
| GET | `/admin/employes` | Lister les employés |

---

## 🐛 Dépannage

### Erreur : "Unable to connect to the database"
1. Vérifiez que MySQL/MariaDB est en cours d'exécution
2. Vérifiez les paramètres dans `.env`
3. Assurez-vous que la base de données existe

### Erreur : "Table doesn't exist"
Exécutez les migrations :
```bash
php spark migrate
```

### Erreur : "Access denied for user"
Vérifiez les identifiants MySQL dans `.env` et ajustez si nécessaire.

---

## 📝 Notes de développement

- L'application utilise **CodeIgniter 4** avec Architecture MVC
- Bootstrap 5 pour le design réactif
- Modèles avec timestamps automatiques
- Filtres pour l'authentification et les rôles
- Validation côté serveur sur tous les formulaires

---

## 🎯 Améliorations futures possibles
- Envoi d'emails de notification
- Export PDF des demandes
- Calendrier visuel des congés
- Graphiques d'absence par département
- Approbation en cascade
- Notifications en temps réel

---

## 📄 Licence
Propriétaire - Enterprise TechMada

## 👨‍💻 Développement
Créé comme exercice académique pour le cours Système d'Informations.

**Durée estimée du déploiement : 4 heures en binôme**
