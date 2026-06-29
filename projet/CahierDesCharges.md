# Cahier des Charges - Station A : Espace Candidat

**Version :** 1.0  
**Date :** Juin 2026  
**Plateforme d'Incubation et d'Accélération de Projets**

---

## Table des matières

1. [Présentation du projet](#1-présentation-du-projet)
2. [Objectifs](#2-objectifs)
3. [Acteurs et profils utilisateurs](#3-acteurs-et-profils-utilisateurs)
4. [Fonctionnalités détaillées](#4-fonctionnalités-détaillées)
5. [Spécifications techniques](#5-spécifications-techniques)
6. [Architecture et modèle de données](#6-architecture-et-modèle-de-données)
7. [Workflows fonctionnels](#7-workflows-fonctionnels)
8. [Diagrammes UML](#8-diagrammes-uml)
9. [Contraintes et exigences non fonctionnelles](#9-contraintes-et-exigences-non-fonctionnelles)

---

## 1. Présentation du projet

### 1.1 Contexte

**Station A** est une plateforme web de gestion des candidatures aux programmes d'incubation et d'accélération de projets. Elle permet aux porteurs de projets (candidats) de soumettre leur dossier complet, de suivre l'avancement de leur candidature, de communiquer avec l'administration, et de participer à des formations avec un système de pointage par QR code.

### 1.2 Problématique

La gestion manuelle des candidatures, des dossiers papiers, et du suivi des présences aux formations engendre :
- Une perte de temps administrative
- Un risque d'erreur dans le suivi des dossiers
- Une absence de traçabilité centralisée
- Une difficulté à générer des statistiques

### 1.3 Solution

Une application web centralisée qui digitalise l'intégralité du cycle de vie d'une candidature : de l'inscription à l'intégration dans un programme d'incubation, en passant par la gestion des formations et la communication.

---

## 2. Objectifs

### 2.1 Objectif général

Développer une plateforme web permettant la gestion complète du processus d'incubation des porteurs de projets, de la candidature initiale jusqu'au suivi des formations.

### 2.2 Objectifs spécifiques

1. Permettre aux candidats de soumettre et gérer leur fiche projet (modèle INDH)
2. Permettre aux candidats d'uploader des documents justificatifs
3. Permettre aux administrateurs de gérer les candidatures (examen, acceptation, rejet)
4. Permettre l'affectation des candidats à des programmes d'incubation
5. Permettre la création et la gestion de formations avec sessions et pointage QR
6. Assurer la communication bidirectionnelle entre candidats et administration
7. Fournir des statistiques sur le pipeline des candidatures
8. Supporter le multilingue (Français, Anglais, Arabe)

---

## 3. Acteurs et profils utilisateurs

### 3.1 Rôles

| Rôle | Description | Droits |
|------|-------------|--------|
| **Visiteur** | Utilisateur non connecté | Accès public (accueil, programmes, page À propos, changement de langue) |
| **Candidat** | Porteur de projet inscrit | Gestion de sa fiche projet, documents, messagerie, formations, profil |
| **Administrateur** | Gestionnaire de la plateforme | Gestion des candidatures, programmes, formations, statistiques, messagerie |

### 3.2 Périmètres fonctionnels par acteur

#### Visiteur
- Consulter la page d'accueil avec les statistiques et les programmes
- Consulter la page À propos
- Consulter la liste des programmes d'incubation
- Changer la langue (FR / EN / AR)
- S'inscrire ou se connecter

#### Candidat
- Tableau de bord personnalisé
- Gestion complète de la fiche projet INDH
- Upload et suppression de documents (PDF, DOC, images)
- Consultation des feedbacks du jury
- Messagerie avec l'administration
- Consultation des formations assignées et suivi de présence
- Pointage via QR code
- Modification du profil

#### Administrateur
- Tableau de bord avec métriques globales
- Gestion des candidatures (CRUD, changement de statut)
- Édition des fiches projets des candidats
- Affectation des programmes aux candidats
- Gestion des programmes d'incubation (CRUD)
- Gestion des formations et sessions (CRUD)
- Assignation des candidats aux formations
- Génération et affichage des QR codes
- Consultation des statistiques et funnel des candidatures
- Messagerie avec les candidats

---

## 4. Fonctionnalités détaillées

### 4.1 Module Public

#### 4.1.1 Page d'accueil
- Affichage d'un hero avec bannière
- Statistiques clés : nombre de programmes, candidats inscrits, startups incubées
- Cartes de fonctionnalités : Curriculums structurés, Mentorat individuel, Espace documents sécurisé
- Aperçu des programmes d'incubation
- Appel à l'action pour postuler

#### 4.1.2 Page À propos
- Présentation de Station A

#### 4.1.3 Page Programmes
- Liste des programmes d'incubation avec titre, description et image

#### 4.1.4 Changement de langue
- Sélection de la langue : Français, Anglais, Arabe
- Support RTL pour l'arabe

### 4.2 Module Authentification

#### 4.2.1 Inscription
- Formulaire : nom, email, mot de passe, confirmation
- Création automatique d'une candidature avec statut "pending"
- Connexion automatique après inscription

#### 4.2.2 Connexion
- Formulaire : email, mot de passe
- Redirection vers le dashboard candidat ou admin selon le rôle

#### 4.2.3 Déconnexion
- Invalidation de session, redirection vers l'accueil

### 4.3 Module Candidat

#### 4.3.1 Tableau de bord candidat
- Résumé : nombre de documents, feedbacks, messages non lus
- Badge de statut de la candidature (pending/accepted/rejected)
- Note de l'administrateur
- Timeline des feedbacks récents

#### 4.3.2 Fiche Projet INDH
Formulaire multi-sections :
- **Informations personnelles :** nom complet, CIN, date de naissance, adresse, téléphone, email, niveau d'études, profession
- **Thématiques :** Santé, Agriculture, Environnement, Éducation, Énergie, Services, Technologie, Artisanat, Autre (sélection multiple)
- **Avancement du projet :** Idée, En cours d'étude, Économie informelle, Nécessité de développement
- **Statut juridique :** Auto-Entrepreneur, SARL, Coopérative, Non-fixe
- **Description du projet :** texte libre
- **Bénéficiaires :** texte libre
- **Réalisations :** texte libre
- **Estimation budgétaire :** texte libre
- **Aspects innovants :** texte libre
- **Attentes :** texte libre

Actions disponibles :
- Sauvegarder la fiche
- Aperçu avant impression
- Télécharger en PDF (via dompdf)

#### 4.3.3 Gestion des documents
- Upload de fichiers (PDF, DOC, JPG, PNG, max 5 Mo)
- Affichage de la liste des documents avec titre et taille
- Suppression d'un document
- Compteur de documents

#### 4.3.4 Feedback
- Consultation de l'historique des feedbacks du jury
- Affichage du message et du nom de l'admin ayant écrit le feedback

#### 4.3.5 Messagerie
- Fil de discussion unique avec l'administration
- Envoi de message
- Affichage chronologique des messages
- Indicateur de lecture (lu/non lu)

#### 4.3.6 Formations
- Liste des formations assignées
- Pour chaque formation : sessions avec suivi présence/non présence
- Barre de progression globale (pourcentage de présence)
- Statistiques par formation : nombre total de sessions, sessions présentes, pourcentage

#### 4.3.7 Profil
- Modification du nom et de l'email
- Changement de mot de passe

### 4.4 Module Administration

#### 4.4.1 Tableau de bord admin
- Cartes métriques : total candidats, en attente, acceptés, refusés, programmes, documents, messages
- Tableau des dernières inscriptions
- Tableau des derniers uploads de documents

#### 4.4.2 Statistiques
- Funnel des candidatures (pending/accepted/rejected) en nombre et pourcentage
- Liste des feedbacks récents

#### 4.4.3 Gestion des candidats
- Liste paginée des candidats
- Recherche multi-critères : nom, email, CIN, téléphone, projet
- Filtre par statut : pending, accepted, rejected
- Changement de statut avec note interne
- Affectation d'un programme d'incubation
- Vue détaillée du dossier complet d'un candidat :
  - Informations de la fiche projet
  - Documents uploadés
  - Retours feedbacks
  - Messages échangés
  - Formations assignées avec progression

#### 4.4.4 Édition de candidature
- Modification complète de la fiche projet d'un candidat par l'admin
- Aperçu de la fiche projet en mode lecture

#### 4.4.5 Gestion des programmes
- CRUD complet
- Champs : titre, description, image

#### 4.4.6 Gestion des formations
- Création : titre, description, date de début, nombre de sessions
- Génération automatique des sessions avec jetons QR uniques (UUID)
- Liste des formations
- Détail d'une formation : sessions, candidats assignés

#### 4.4.7 Assignation des formations
- Sélection multiple de candidats
- Affichage des candidats déjà assignés

#### 4.4.8 QR Codes
- Page d'affichage des QR codes pour toutes les sessions d'une formation
- Impression des QR codes

### 4.5 Module Pointage QR

#### 4.5.1 Scan QR
- Page accessible sans authentification via URL unique avec token
- Affichage du formulaire : saisie du CIN
- Vérification : le CIN existe-t-il en base ? Le candidat est-il inscrit à la formation ?
- Enregistrement du pointage avec horodatage
- Prévention des doublons (contrainte UNIQUE)
- Page de succès ou d'erreur selon le résultat

---

## 5. Spécifications techniques

### 5.1 Stack technologique

| Composant | Technologie | Version |
|-----------|-------------|---------|
| Framework backend | Laravel | 12.x |
| Langage | PHP | 8.2+ |
| Base de données | SQLite (dev) / MySQL (prod) | - |
| Frontend | Blade + Bootstrap + Tailwind CSS | BS 5.3, TW 4 |
| Build | Vite | 7.x |
| Génération PDF | barryvdh/laravel-dompdf | ^3.1 |
| QR Codes | endroid/qr-code | ^6.0 |
| Localisation | Laravel Lang | ^6.8 |
| Serveur | Apache (Docker) | - |

### 5.2 Environnements

| Environnement | Base de données | URLs |
|---------------|-----------------|------|
| Développement | SQLite | http://localhost |
| Production | MySQL | Production URL |

### 5.3 Contraintes techniques

- **Pas de framework JavaScript frontend** : Blade pur + Vanilla JS
- **Pas de package admin panel** : interface admin custom
- **Pas d'API REST** : application web uniquement
- **Session + Cache + Queue** : driver base de données
- **Authentification** : Laravel native avec gestion manuelle des rôles

---

## 6. Architecture et modèle de données

### 6.1 Structure MVC

```
Navigateur → Routes (web.php) → Middleware (auth, admin, locale)
  ↓
Controllers (Public, Auth, Candidat, Admin)
  ↓
Models (Eloquent ORM) → Base de données (10 tables)
  ↓
Views (Blade) ← Lang (FR/EN/AR)
  ↓
Navigateur ← HTML + CSS + JS
```

### 6.2 Liste des tables

| Table | Description |
|-------|-------------|
| `users` | Utilisateurs (candidats + admins) |
| `candidatures` | Fiches projets INDH (centrale) |
| `programs` | Programmes d'incubation |
| `trainings` | Formations |
| `training_sessions` | Sessions de formation avec QR token |
| `attendances` | Pointages (UNIQUE user + session) |
| `documents` | Fichiers uploadés |
| `messages` | Communications |
| `feedback` | Retours du jury |
| `candidature_training` | Pivot candidature ↔ formation |

### 6.3 Relations entre entités

```
User ──1:1──> Candidature
Candidature ──N:1──> Program
Program ──1:N──> Training
Training ──1:N──> TrainingSession
TrainingSession ──1:N──> Attendance
User ──1:N──> Document
User ──1:N──> Feedback
User ──1:N──> Message (sender_id / receiver_id)
User ──1:N──> Attendance
Candidature ──N:N──> Training (via pivot candidature_training)
```

---

## 7. Workflows fonctionnels

### 7.1 Workflow : Parcours candidat

```
Inscription
  ↓
Création automatique de la candidature (statut: pending)
  ↓
Remplissage de la fiche projet INDH
  ↓
Upload des documents justificatifs
  ↓
[En attente de validation par l'admin]
  ↓
├── Admin examine la candidature
│   ├── Accepte → Affectation d'un programme
│   │   └── Candidat = intégré au programme
│   └── Rejette → Feedback envoyé au candidat
│       └── Candidat peut consulter le motif
```

### 7.2 Workflow : Formation

```
Admin crée une formation (titre, nb de sessions)
  ↓
Génération automatique des sessions avec tokens QR (UUID)
  ↓
Admin assigne des candidats à la formation
  ↓
[Phase de formation]
  ↓
Candidat scanne le QR code (ou visite le lien)
  ↓
Saisit son CIN
  ↓
Vérifications :
├── CIN valide ?
├── Candidat inscrit à la formation ?
└── Déjà pointé ? (pas de doublon)
  ↓
Enregistrement du pointage (horodatage)
  ↓
Admin consulte les statistiques de présence
```

### 7.3 Workflow : Communication

```
Candidat envoie un message
  ↓
Notification dans le dashboard admin
  ↓
Admin répond depuis la fiche du candidat
  ↓
Candidat voit la réponse dans son fil de discussion
  ↓
Indicateur lu/non lu
```

---

## 8. Diagrammes UML

Les diagrammes UML sont disponibles dans le dossier `diagrammes/` au format Draw.io :

| Fichier | Contenu |
|---------|---------|
| `use-cases.drawio` | Diagramme de cas d'utilisation (3 acteurs, 22 cas) |
| `class-diagram.drawio` | Diagramme de classes (10 entités, attributs, relations) |
| `sequence-candidature.drawio` | Diagramme de séquence (soumission fiche projet) |
| `sequence-pointage.drawio` | Diagramme de séquence (pointage QR) |
| `activity-candidature.drawio` | Diagramme d'activité (processus candidature) |
| `activity-formation.drawio` | Diagramme d'activité (gestion formation) |
| `deployment.drawio` | Diagramme de déploiement (architecture physique) |
| `components.drawio` | Diagramme de composants (architecture logicielle) |

### 8.1 Ouverture des diagrammes

1. Aller sur [app.diagrams.net](https://app.diagrams.net)
2. Menu **Fichier → Ouvrir depuis → Appareil**
3. Sélectionner le fichier `.drawio` souhaité

---

## 9. Contraintes et exigences non fonctionnelles

### 9.1 Sécurité
- Mots de passe hashés (bcrypt)
- Protection CSRF
- Middleware d'authentification sur toutes les routes protégées
- Middleware de vérification du rôle admin
- Validation des fichiers uploadés (type, taille ≤ 5 Mo)

### 9.2 Performance
- Pagination des listes (candidats, documents)
- Optimisation des requêtes avec relations Eloquent

### 9.3 Multilingue
- 3 langues : Français, Anglais, Arabe
- Support RTL pour l'arabe
- Stockage des traductions en fichiers JSON (307 clés FR)
- Session pour le maintien de la langue choisie

### 9.4 Compatibilité
- Navigateurs modernes (Chrome, Firefox, Safari, Edge)
- Responsive design (Bootstrap 5.3)

### 9.5 Maintenance
- Code structuré en MVC (Laravel)
- Migrations pour la gestion du schéma de base de données
- Seeders pour les données de test

---

*Document généré pour le projet Station A - Espace Candidat*
