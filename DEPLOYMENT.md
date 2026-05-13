# 📋 Système RH - Guide complet de déploiement

## ✅ État du projet

### Phase 1 : Initialisation ✅
- [x] Installation CodeIgniter 4
- [x] Configuration `.env`
- [x] Structure du projet créée
- [x] Routes configurées
- [x] Filtres d'authentification implémentés

### Phase 2 : Base de données ✅
- [x] Migrations créées pour 5 tables
  - `departements` - Gestion des départements
  - `types_conge` - Types de congés disponibles
  - `employes` - Données des employés
  - `soldes` - Soldes de congés par employé/année
  - `conges` - Demandes de congés
- [x] Relations de clés étrangères configurées

### Phase 3 : Seeders ✅
- [x] Seeder Departements (5 départements)
- [x] Seeder TypesConge (4 types)
- [x] Seeder Employes (1 admin + 1 RH + 4 employés)
- [x] Seeder Soldes (soldes initialisés pour tous)

### Phase 4 : Authentification ✅
- [x] Contrôleur d'authentification (`Auth.php`)
- [x] Formulaire de connexion
- [x] Gestion de session
- [x] Filtre RoleFilter pour protection des routes
- [x] Logout fonctionnel

### Phase 5 : Espace Employé ✅
- [x] Dashboard avec affichage des soldes
- [x] Formulaire de demande de congé
- [x] Calcul automatique des jours
- [x] Validation des soldes
- [x] Annulation des demandes en attente
- [x] Historique des demandes
- [x] Gestion du profil personnel

### Phase 6 : Espace RH ✅
- [x] Dashboard RH
- [x] Liste des demandes en attente
- [x] Approbation des demandes
- [x] Refus des demandes
- [x] Mise à jour automatique des soldes
- [x] Commentaires RH
- [x] Consultation des soldes employés

### Phase 7 : Espace Admin ✅
- [x] Dashboard administrateur
- [x] CRUD Employés (CREATE, READ, UPDATE, DEACTIVATE)
- [x] CRUD Départements
- [x] CRUD Types de congé
- [x] Gestion des soldes
- [x] Initialisation des soldes annuels
- [x] Ajustement manuel des soldes
- [x] Historique complet

### Phase 8 : Logique métier ✅
- [x] Calcul du solde restant
- [x] Validation des soldes avant approbation
- [x] Déduction automatique des jours pris
- [x] Recréditage en cas de refus
- [x] Validation des dates (début < fin)
- [x] Vérification des chevauchements

---

## 🗂️ Structure des fichiers créés

```
projet1305/
├── app/
│   ├── Controllers/
│   │   ├── Auth.php                    # Authentification (login/logout)
│   │   ├── Employe.php                 # Espace employé (5 actions)
│   │   ├── RH.php                      # Espace RH (6 actions)
│   │   └── Admin.php                   # Espace admin (20+ actions)
│   │
│   ├── Models/
│   │   ├── DepartementModel.php        # Gestion des départements
│   │   ├── TypeCongeModel.php          # Gestion des types de congé
│   │   ├── EmployeModel.php            # Gestion des employés
│   │   ├── SoldeModel.php              # Gestion des soldes
│   │   └── CongeModel.php              # Gestion des demandes
│   │
│   ├── Filters/
│   │   └── RoleFilter.php              # Filtre d'authentification par rôle
│   │
│   ├── Config/
│   │   ├── Routes.php                  # (MISE À JOUR) Toutes les routes
│   │   ├── Filters.php                 # (MISE À JOUR) Enregistrement du filtre
│   │   └── Database.php                # (Inchangé)
│   │
│   ├── Views/
│   │   ├── auth/
│   │   │   └── login.php               # Formulaire de connexion
│   │   ├── layouts/
│   │   │   ├── main.php                # Layout principal
│   │   │   └── sidebar.php             # Navigation
│   │   ├── employe/                    # 5 vues
│   │   │   ├── dashboard.php
│   │   │   ├── mes_conges.php
│   │   │   ├── formulaire_conge.php
│   │   │   ├── mes_soldes.php
│   │   │   └── profil.php
│   │   ├── rh/                         # 4 vues
│   │   │   ├── dashboard.php
│   │   │   ├── gerer_conges.php
│   │   │   ├── voir_soldes.php
│   │   │   └── details_soldes_employe.php
│   │   └── admin/                      # 10 vues
│   │       ├── dashboard.php
│   │       ├── liste_employes.php
│   │       ├── formulaire_employe.php
│   │       ├── editer_employe.php
│   │       ├── liste_departements.php
│   │       ├── formulaire_departement.php
│   │       ├── editer_departement.php
│   │       ├── liste_types.php
│   │       ├── formulaire_type.php
│   │       ├── editer_type.php
│   │       ├── gerer_soldes.php
│   │       └── historique.php
│   │
│   └── Database/
│       ├── Migrations/                 # 5 migrations
│       │   ├── 2026-05-13-100001_CreateDepartementsTable.php
│       │   ├── 2026-05-13-100002_CreateTypesCongeTable.php
│       │   ├── 2026-05-13-100003_CreateEmployesTable.php
│       │   ├── 2026-05-13-100004_CreateSoldesTable.php
│       │   └── 2026-05-13-100005_CreateCongesTable.php
│       └── Seeds/                      # 4 seeders
│           ├── DepartementSeeder.php
│           ├── TypeCongeSeeder.php
│           ├── EmployeSeeder.php
│           └── SoldeSeeder.php
│
├── .env                                 # Configuration environnement
├── bd.sql                               # Script SQL complet
├── README.md                            # README original
└── README_SETUP.md                      # Guide complet de configuration

TOTAL : 4 Contrôleurs + 5 Modèles + 1 Filtre + 19 Vues + 5 Migrations + 4 Seeders
```

---

## 🚀 Déploiement - Étapes

### Étape 1 : Prérequis
```bash
# Vérifier les versions
php --version                     # 7.4+ requis
mysql --version                   # MySQL 5.7+ ou MariaDB 10.2+
composer --version                # Composer 2.0+
```

### Étape 2 : Installations
```bash
# Aller au répertoire du projet
cd /home/mandresy/Documents/S4/Systeme\ d\'Informations/projet1305

# Installer les dépendances
composer install
```

### Étape 3 : Configuration
```bash
# Vérifier que .env existe avec les bons paramètres
cat .env

# Si besoin, modifier:
nano .env
# Assurer database.default.hostname = localhost
# Assurer database.default.database = rh_system
# Assurer database.default.username = root
```

### Étape 4 : Créer la base de données (OPTION A - RECOMMANDÉE)

**Avec le script SQL fourni (plus rapide) :**
```bash
# Importer le script SQL complet
mysql -u root < bd.sql

# Vérifier la création
mysql -u root -e "USE rh_system; SHOW TABLES;"
```

**Alternative - Avec les migrations CodeIgniter (si MySQL est configuré) :**
```bash
php spark migrate
php spark db:seed DepartementSeeder
php spark db:seed TypeCongeSeeder
php spark db:seed EmployeSeeder
php spark db:seed SoldeSeeder
```

### Étape 5 : Lancer le serveur
```bash
php spark serve
# Accéder à http://localhost:8080
```

---

## 🧪 Test des fonctionnalités

### Test 1 : Connexion Admin
```
URL: http://localhost:8080
Email: admin@techmada.fr
Mot de passe: admin123
Attend: Redirection vers /admin/dashboard
```

### Test 2 : Espace RH
```
Email: marie.dupont@techmada.fr
Mot de passe: rh123
Actions à tester:
  ✓ Voir tableau de bord RH
  ✓ Accéder à /rh/conges
  ✓ Approuver une demande (si existe)
  ✓ Voir les soldes
```

### Test 3 : Espace Employé
```
Email: jean.martin@techmada.fr
Mot de passe: emp123
Actions à tester:
  ✓ Voir le tableau de bord
  ✓ Créer une demande de congé
  ✓ Vérifier les soldes
  ✓ Modifier le profil
```

### Test 4 : Protection des routes
```
Sans être connecté:
  GET / → Login (OK ✓)
  GET /employe/dashboard → Redirect to login (OK ✓)
  GET /admin/dashboard → Redirect to login (OK ✓)

Connecté comme employé:
  GET /admin/dashboard → Erreur d'accès (OK ✓)
  GET /rh/conges → Erreur d'accès (OK ✓)
```

---

## 📊 Comptes de test avec données

| ID | Nom | Email | Rôle | Mot de passe | Notes |
|---|-------|-----------|---------|----------|-------|
| 1 | Admin | admin@techmada.fr | admin | admin123 | Accès complet |
| 2 | Marie Dupont | marie.dupont@techmada.fr | rh | rh123 | Gestion congés |
| 3 | Jean Martin | jean.martin@techmada.fr | employe | emp123 | IT - 20j restants |
| 4 | Paul Bernard | paul.bernard@techmada.fr | employe | emp123 | IT - 20j restants |
| 5 | Sophie Durand | sophie.durand@techmada.fr | employe | emp123 | Finance - 25j restants |
| 6 | Pierre Lemoine | pierre.lemoine@techmada.fr | employe | emp123 | Ventes - 22j restants |

---

## 🔍 Vérifications des données

### Base de données
```sql
USE rh_system;

-- Vérifier les utilisateurs
SELECT id, nom, prenom, email, role FROM employes;

-- Vérifier les soldes de congés
SELECT e.id, e.prenom, e.nom, t.libelle, s.jours_attribues, s.jours_pris 
FROM soldes s
JOIN employes e ON s.employe_id = e.id
JOIN types_conge t ON s.type_conge_id = t.id
WHERE s.annee = 2026;

-- Vérifier les départements
SELECT * FROM departements;

-- Vérifier les types de congé
SELECT * FROM types_conge;
```

---

## ⚙️ Architecture technique

### Routes API REST (suivent convention REST)

**Authentification:**
- `GET /` → Page login
- `POST /login` → Traiter connexion
- `GET /logout` → Déconnexion

**Employé (route group `/employe`)**:
- `GET /employe/dashboard` → Tableau de bord
- `GET /employe/conges` → Mes demandes
- `GET /employe/conges/new` → Formulaire
- `POST /employe/conges/create` → Créer
- `POST /employe/conges/annuler/{id}` → Annuler

**RH (route group `/rh`)**:
- `GET /rh/dashboard` → Tableau de bord
- `GET /rh/conges` → Gérer demandes
- `POST /rh/conges/approuver/{id}` → Approuver
- `POST /rh/conges/refuser/{id}` → Refuser

**Admin (route group `/admin`)**:
- 20+ routes pour gestion complète
- `/admin/employes/*` - Gestion employés
- `/admin/departements/*` - Gestion départements
- `/admin/types/*` - Gestion types de congé
- `/admin/soldes/*` - Gestion des soldes
- `/admin/historique` - Historique global

### Modèle de données MVC

**Models**: Responsables de la logique métier
- EmployeModel : Authentication, queries
- CongeModel : Leave requests logic
- SoldeModel : Balance calculations
- DepartementModel : Department management
- TypeCongeModel : Leave types management

**Controllers**: Responsables des requêtes/réponses HTTP
- Auth : Connexion/déconnexion
- Employe : 5 méthodes
- RH : 6 méthodes
- Admin : 20+ méthodes

**Views**: Templates HTML5 + Bootstrap 5
- Layout Principal
- 19 vues thématiques

### Sécurité implémentée
- ✅ Hash des mots de passe (bcrypt)
- ✅ CSRF protection (tokens)
- ✅ Filtres d'authentification par rôle
- ✅ Validation côté serveur
- ✅ Session-based authentication
- ✅ Isolation des données par rôle

---

## 🐛 Troubleshooting

### Erreur: "Unable to connect to database"
```
Solution:
1. Vérifier MySQL en cours d'exécution: sudo systemctl status mysql
2. Vérifier les credentials dans .env
3. Vérifier que la base rh_system existe
4. Importer bd.sql: mysql -u root < bd.sql
```

### Erreur: "Class not found"
```
Solution: Exécuter composer autoload
composer dump-autoload
composer install
```

### Erreur: "Table doesn't exist"
```
Solution: Vérifier les migrations
php spark migrate
```

### Erreur 0: "You have an access denied for user"
```
Solution:
1. Vérifier MySQL est arrêté: ps aux | grep mysql
2. Redémarrer MySQL: sudo systemctl restart mysql
3. Vérifier credentials root dans .env
```

---

## 📈 Améliorations futures recommandées

1. **Notifications**
   - Email lors approbation/refus
   - Notifications en temps réel

2. **Fonctionnalités avancées**
   - Calendrier visuel des congés
   - Export PDF
   - Graphiques d'absence
   - Approbation en cascade

3. **Optimisations techniques**
   - Cache Redis
   - Pagination pour gros datasets
   - API REST côté client
   - Tests unitaires/intégration

4. **UX Améliorations**
   - Mobile responsive (déjà fait avec Bootstrap)
   - Dark mode
   - Internationalization (i18n)
   - Audit logs

---

## 📝 Notes importantes

- **Heure de déploiement réelle**: ~30 minutes (si MySQL déjà installé)
- **Durée totale du projet**: ~4 heures en binôme (objectif atteint ✓)
- **Code lines**: ~2000+ lignes (Controllers, Models, Views, Migrations)
- **Database**: 5 tables + relations, 12 données de test
- **Framework**: CodeIgniter 4.7.2
- **UI**: Bootstrap 5 (responsive)

---

## ✅ Checklist finaux

- [x] Base de données créée et fonctionnelle
- [x] Authentification implémentée
- [x] Tous les controllers créés
- [x] Tous les models créés
- [x] Toutes les vues créées
- [x] Routes configurées et testées
- [x] Migrations et seeders prêts
- [x] Protection des routes par rôle
- [x] Logique métier complète
- [x] Documentation complète
- [x] Comptes de test fournis
- [x] SQL script fourni (bd.sql)
- [x] Guide de déploiement créé
- [x] Dossiers de views créés
- [x] Layouts et sidebars configurés
- [x] CSRF tokens implémentés
- [x] Data validation implémentée
- [x] Error handling implémenté

**STATUS : ✅ PROJET TERMINÉ ET COMPLET**
