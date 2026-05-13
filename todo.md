# TODO — Enterprise TechMada | Système RH interne (CI4)

## 📌 Objectif du projet
Développer une application RH interne permettant :
- aux employés de demander des congés,
- aux responsables RH d’approuver/refuser,
- à l’administrateur de gérer le système,
- avec calcul automatique du solde de congés.

Stack :
- CodeIgniter 4
- MySQL
- Bootstrap/Tailwind (au choix)
- Auth session native CI4
- Architecture MVC propre

Durée cible : 4h en binôme

---

# ✅ PHASE 1 — Initialisation projet

## Setup environnement
- [ ] Installer CodeIgniter 4
- [ ] Configurer `.env`
- [ ] Configurer connexion MySQL
- [ ] Créer base de données
- [ ] Vérifier `php spark serve`

## Structure projet
- [ ] Créer layout principal
- [ ] Créer dossier :
  - [ ] `app/Views/employe`
  - [ ] `app/Views/rh`
  - [ ] `app/Views/admin`
- [ ] Configurer routes
- [ ] Configurer filtres Auth

---

# ✅ PHASE 2 — Base de données

## Migrations

### Table `departements`
- [ ] id
- [ ] nom
- [ ] description

### Table `types_conge`
- [ ] id
- [ ] libelle
- [ ] jours_annuels
- [ ] deductible

### Table `employes`
- [ ] id
- [ ] nom
- [ ] prenom
- [ ] email UNIQUE
- [ ] password
- [ ] role (`employe`, `rh`, `admin`)
- [ ] departement_id FK
- [ ] date_embauche
- [ ] actif

### Table `soldes`
- [ ] id
- [ ] employe_id FK
- [ ] type_conge_id FK
- [ ] annee
- [ ] jours_attribues
- [ ] jours_pris

### Table `conges`
- [ ] id
- [ ] employe_id FK
- [ ] type_conge_id FK
- [ ] date_debut
- [ ] date_fin
- [ ] nb_jours
- [ ] motif
- [ ] statut
- [ ] commentaire_rh
- [ ] created_at
- [ ] traite_par FK employes

---

# ✅ PHASE 3 — Seeders

## Seed admin
- [ ] Créer compte admin

## Seed RH
- [ ] Créer 1 ou 2 responsables RH

## Seed employés
- [ ] Créer plusieurs employés test

## Seed types congés
- [ ] Congé annuel
- [ ] Maladie
- [ ] Permission

## Seed soldes
- [ ] Initialiser soldes employés

---

# ✅ PHASE 4 — Authentification

## Login
- [ ] Formulaire login
- [ ] Vérification email/password
- [ ] password_hash obligatoire
- [ ] Session utilisateur

## Logout
- [ ] Déconnexion

## Protection routes
- [ ] Filtre employé
- [ ] Filtre RH
- [ ] Filtre admin

## Vérifications sécurité
- [ ] CSRF activé
- [ ] Validation formulaires
- [ ] Protection accès direct URL

---

# ✅ PHASE 5 — Espace Employé

## Dashboard employé
- [ ] Afficher infos utilisateur
- [ ] Afficher solde restant

## Demande de congé
- [ ] Formulaire demande
- [ ] Sélection type congé
- [ ] Date début
- [ ] Date fin
- [ ] Motif

## Calcul jours
- [ ] Calcul automatique nb jours
- [ ] Exclure weekends (bonus)
- [ ] Vérifier chevauchement dates

## Validation métier
- [ ] Vérifier solde suffisant
- [ ] Empêcher date début > date fin

## Mes demandes
- [ ] Liste des demandes
- [ ] Voir statut :
  - [ ] en_attente
  - [ ] approuvee
  - [ ] refusee
  - [ ] annulee

## Annulation
- [ ] Annuler demande en attente

## Profil
- [ ] Modifier nom
- [ ] Modifier mot de passe

---

# ✅ PHASE 6 — Espace RH

## Dashboard RH
- [ ] Statistiques simples
- [ ] Nombre demandes attente

## Gestion demandes
- [ ] Voir demandes en attente
- [ ] Filtrer par :
  - [ ] statut
  - [ ] département

## Traitement demande
- [ ] Approuver demande
- [ ] Refuser demande
- [ ] Ajouter commentaire RH

## Mise à jour du solde
### À l’approbation
- [ ] Déduire jours_pris

### Si refus / annulation après approbation
- [ ] Recréditer solde

## Consultation soldes
- [ ] Voir solde de chaque employé

---

# ✅ PHASE 7 — Espace Admin

## CRUD employés
- [ ] Ajouter employé
- [ ] Modifier employé
- [ ] Désactiver employé

## CRUD départements
- [ ] Ajouter département
- [ ] Modifier département
- [ ] Supprimer département

## CRUD types congés
- [ ] Ajouter type
- [ ] Modifier type
- [ ] Supprimer type

## Gestion soldes
- [ ] Initialiser solde annuel
- [ ] Ajuster solde manuellement

## Dashboard admin
- [ ] Absences du mois
- [ ] Statistiques globales

## Historique
- [ ] Voir toutes les demandes

---

# ✅ PHASE 8 — Logique métier critique

## Calcul du solde
Formule :
```php
$nb_jours_restant = $jours_attribues - $jours_pris;