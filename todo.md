# TODO — Enterprise TechMada | Système RH interne (CI4)

## Binômes
- ETU004342 : Mandresy
- ETU004081 : Mendrika

---

#  PHASE 1 — Initialisation projet

## Setup environnement
- [x] Installer CodeIgniter 4 → Mandresy
- [x] Configurer `.env` → Mandresy
- [x] Configurer connexion MySQL → Mandresy
- [x] Créer base de données → Mandresy
- [x] Vérifier `php spark serve` → Mendrika

## Structure projet
- [x] Créer layout principal → Mendrika
- [x] Créer dossier :
  - [x] `app/Views/employe` → Mendrika
  - [x] `app/Views/rh` → Mendrika
  - [x] `app/Views/admin` → Mendrika
- [x] Configurer routes → Mandresy
- [x] Configurer filtres Auth → Mandresy

---

#  PHASE 2 — Base de données

## Migrations

### Table `departements`
- [x] id → Mandresy
- [x] nom → Mandresy
- [x] description → Mandresy

### Table `types_conge`
- [x] id → Mandresy
- [x] libelle → Mandresy
- [x] jours_annuels → Mandresy
- [x] deductible → Mandresy

### Table `employes`
- [x] id → Mendrika
- [x] nom → Mendrika
- [x] prenom → Mendrika
- [x] email UNIQUE → Mendrika
- [x] password → Mendrika
- [x] role (`employe`, `rh`, `admin`) → Mendrika
- [x] departement_id FK → Mendrika
- [x] date_embauche → Mendrika
- [x] actif → Mendrika

### Table `soldes`
- [x] id → Mandresy
- [x] employe_id FK → Mandresy
- [x] type_conge_id FK → Mandresy
- [x] annee → Mandresy
- [x] jours_attribues → Mandresy
- [x] jours_pris → Mandresy

### Table `conges`
- [x] id → Mendrika
- [x] employe_id FK → Mendrika
- [x] type_conge_id FK → Mendrika
- [x] date_debut → Mendrika
- [x] date_fin → Mendrika
- [x] nb_jours → Mendrika
- [x] motif → Mendrika
- [x] statut → Mendrika
- [x] commentaire_rh → Mendrika
- [x] created_at → Mendrika
- [x] traite_par FK employes → Mendrika

---

#  PHASE 3 — Seeders

## Seed admin
- [x] Créer compte admin → Mandresy

## Seed RH
- [x] Créer 1 ou 2 responsables RH → Mandresy

## Seed employés
- [x] Créer plusieurs employés test → Mendrika

## Seed types congés
- [x] Congé annuel → Mandresy
- [x] Maladie → Mandresy
- [x] Permission → Mandresy

## Seed soldes
- [x] Initialiser soldes employés → Mendrika

---

#  PHASE 4 — Authentification

## Login
- [x] Formulaire login → Mendrika
- [x] Vérification email/password → Mandresy
- [x] password_hash obligatoire → Mandresy
- [x] Session utilisateur → Mandresy

## Logout
- [x] Déconnexion → Mendrika

## Protection routes
- [x] Filtre employé → Mandresy
- [x] Filtre RH → Mandresy
- [x] Filtre admin → Mandresy

## Vérifications sécurité
- [x] CSRF activé → Mandresy
- [x] Validation formulaires → Mendrika
- [x] Protection accès direct URL → Mandresy

---

#  PHASE 5 — Espace Employé

## Dashboard employé
- [x] Afficher infos utilisateur → Mendrika
- [x] Afficher solde restant → Mandresy

## Demande de congé
- [x] Formulaire demande → Mendrika
- [x] Sélection type congé → Mendrika
- [x] Date début → Mendrika
- [x] Date fin → Mendrika
- [x] Motif → Mendrika

## Calcul jours
- [x] Calcul automatique nb jours → Mandresy
- [x] Exclure weekends (bonus) → Mandresy
- [x] Vérifier chevauchement dates → Mandresy

## Validation métier
- [x] Vérifier solde suffisant → Mandresy
- [x] Empêcher date début > date fin → Mandresy

## Mes demandes
- [x] Liste des demandes → Mendrika
- [x] Voir statut :
  - [x] en_attente → Mendrika
  - [x] approuvee → Mendrika
  - [x] refusee → Mendrika
  - [x] annulee → Mendrika

## Annulation
- [x] Annuler demande en attente → Mendrika

## Profil
- [x] Modifier nom → Mendrika
- [x] Modifier mot de passe → Mendrika

---

#  PHASE 6 — Espace RH

## Dashboard RH
- [x] Statistiques simples → Mandresy
- [x] Nombre demandes attente → Mandresy

## Gestion demandes
- [x] Voir demandes en attente → Mendrika
- [x] Filtrer par :
  - [x] statut → Mendrika
  - [x] département → Mendrika

## Traitement demande
- [x] Approuver demande → Mandresy
- [x] Refuser demande → Mandresy
- [x] Ajouter commentaire RH → Mendrika

## Mise à jour du solde
### À l’approbation
- [x] Déduire jours_pris → Mandresy

### Si refus / annulation après approbation
- [x] Recréditer solde → Mandresy

## Consultation soldes
- [x] Voir solde de chaque employé → Mendrika

---

#  PHASE 7 — Espace Admin

## CRUD employés
- [x] Ajouter employé → Mendrika
- [x] Modifier employé → Mendrika
- [x] Désactiver employé → Mendrika

## CRUD départements
- [x] Ajouter département → Mandresy
- [x] Modifier département → Mandresy
- [x] Supprimer département → Mandresy

## CRUD types congés
- [x] Ajouter type → Mandresy
- [x] Modifier type → Mandresy
- [x] Supprimer type → Mandresy

## Gestion soldes
- [x] Initialiser solde annuel → Mandresy
- [x] Ajuster solde manuellement → Mandresy

## Dashboard admin
- [x] Absences du mois → Mendrika
- [x] Statistiques globales → Mendrika

## Historique
- [x] Voir toutes les demandes → Mendrika

---

#  PHASE 8 — Logique métier critique

## Calcul du solde
- [x] Formule du solde → Mandresy

```php
$nb_jours_restant = $jours_attribues - $jours_pris;