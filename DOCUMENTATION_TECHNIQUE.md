# Documentation Technique – Gestion de Courrier

## Contexte & Objectifs

L'objectif est de mettre en place une plateforme de gestion électronique de courrier inspirée de Maarch Courrier, adaptée au contexte métier de l'entreprise :

- Numérisation et upload des courriers (PDF, JPEG, PNG).
- Classement, catégorisation et imputation.
- Circulation et traitement des courriers (workflow).
- Suivi des statuts et réaffectations.
- Archivage et consultation historique.
- Recherche et reporting.

## Périmètre Fonctionnel

- Numérisation / Upload de courriers entrants.
- Paramétrage des catégories et des services/départements.
- Circuits de validation par service avec intervenants.
- Gestion des dossiers et classement multi-critères.
- Imputation et réaffectation des courriers aux agents.
- Gestion des tâches avec statuts (en cours, en attente, terminé).
- Recherche filtrée et plein texte, consultation et téléchargement.
- Archivage et audit des actions (historisation).
- Gestion des utilisateurs et des permissions.

## Prérequis & Environnement

- PHP 8.2+
- Composer 2.7+
- Symfony 6.4 (LTS)
- MySQL 8.0+ (hébergement Infomaniak)
- Node.js 18+ (optionnel pour les assets front)

## Architecture Applicative

- **Backend** : Symfony 6.4 (Controller + Service + Repository + Doctrine ORM).
- **Frontend** : Twig + Bootstrap (ou React si besoin).
- **Stockage des courriers** : système de fichiers (/var/courriers/) ou S3 compatible.
- **Sécurité** : Symfony Security (authentification + rôles + voters).

## Sécurité & Permissions

### Hiérarchie des rôles

- **ROLE_ADMIN** :
  - Accès complet.
  - Gestion des utilisateurs, des services et des catégories.
  - Imputation/réaffectation globale.
  - Paramétrage système.

- **ROLE_UTILISATEUR** :
  - Numérisation / enregistrement de courriers.
  - Classement initial et mise à jour des statuts.
  - Consultation et traitement des courriers affectés.

### Distinction interne

- Chef de service : attribut `isChefService` dans l'entité User, qui ajoute automatiquement le rôle ROLE_CHEF_SERVICE (incluant ROLE_UTILISATEUR).
  - Peut imputer les courriers aux membres de son service.
  - Peut réaffecter un courrier vers un autre service.
  - Peut valider/clôturer un courrier.
  - Peut accéder aux rapports/statistiques de son service.

## Modules et Fonctionnalités

### Gestion des courriers

- **Upload / scan** : Support pour PDF, JPEG, PNG via formulaire Symfony.
- **Métadonnées** : référence, type, catégorie, service, date.
- **Statuts** : NOUVEAU → ENREGISTRE → ASSIGNE → EN_COURS → EN_ATTENTE → TERMINE → REAFFECTE → ARCHIVE.
- **Historique des actions** : Via entité Historique liée aux courriers.
- **Workflow** : Implémenté via Symfony Workflow avec transitions définies.

### Gestion des dossiers

- Regroupement de plusieurs courriers.
- Classement par service / catégorie.

### Workflow / Tâches

- Création automatique de tâche lors de l'imputation.
- Statuts des tâches : en cours, en attente, terminé.
- Réaffectation possible par chef de service ou admin.

### Services & Départements

- Définition des pôles (RH, Juridique, Comptabilité…).
- Affectation des courriers et des utilisateurs aux services.

### Recherche

- Recherche multicritères : catégorie, service, statut, date, référence.
- Recherche plein texte via MySQL FULLTEXT (titre + contenu indexé).

### Paramétrage

- Gestion des catégories de courriers.
- Gestion des services/départements.
- Gestion des utilisateurs (admin ↔ utilisateur, chef de service = rôle).

## Formulaires

### CourrierType
- Formulaire principal pour la création et l'édition des courriers.
- Champs : référence, typeCourrier, priorite, date, statut, fichier, service, categorie, assigneA (EntityType pour sélectionner un utilisateur avec getNomComplet() comme label).
- Le champ assigneA permet l'assignation directe lors de la création/édition.

### Autres Formulaires
- UserType : Gestion des utilisateurs avec rôles et attribut isChefService.
- ServiceType : Gestion des services.
- CategorieType : Gestion des catégories.
- TacheType : Gestion des tâches.
- DossierType : Gestion des dossiers.
- DocumentJointType : Upload de documents joints.

## Modèle de Données

### Entités Principales

#### Courrier
- id : int (clé primaire)
- reference : string (255)
- typeCourrier : string (255)
- priorite : string (20, défaut 'normal')
- date : date
- statut : string (50, défaut 'nouveau')
- fichier : string (255, nullable)
- dateCreation : DateTimeImmutable
- dateModification : DateTimeImmutable (nullable)
- service : Service (ManyToOne)
- categorie : Categorie (ManyToOne)
- assigneA : User (ManyToOne)
- dossier : Dossier (ManyToOne)
- taches : Collection<Tache> (OneToMany)
- historiques : Collection<Historique> (OneToMany)
- documentsJoints : Collection<DocumentJoint> (OneToMany)

#### User
- id : int
- email : string (180, unique)
- roles : array (défaut ['ROLE_UTILISATEUR'])
- password : string
- nom : string (255)
- prenom : string (255)
- matricule : string (50, nullable)
- telephone : string (20, nullable)
- poste : string (100, nullable)
- signature : string (255, nullable)
- isActive : bool (défaut true)
- isChefService : bool (défaut false)
- dateCreation : DateTimeImmutable
- derniereConnexion : DateTimeImmutable (nullable)
- service : Service (ManyToOne)
- courriersAssignes : Collection<Courrier> (OneToMany)
- tachesAssignees : Collection<Tache> (OneToMany)
- tachesCrees : Collection<Tache> (OneToMany)
- documentsJointUploades : Collection<DocumentJoint> (OneToMany)
- historiques : Collection<Historique> (OneToMany)

#### Service
- id : int
- nom : string (255)
- description : string (500, nullable)
- users : Collection<User> (OneToMany)
- courriers : Collection<Courrier> (OneToMany)

#### Categorie
- id : int
- nom : string (255)
- description : string (500, nullable)
- courriers : Collection<Courrier> (OneToMany)

#### Tache
- id : int
- titre : string (255, nullable)
- description : text
- statut : string (50, défaut 'en_cours')
- dateCreation : DateTimeImmutable
- dateEcheance : DateTimeImmutable (nullable)
- dateModification : DateTimeImmutable (nullable)
- assigneA : User (ManyToOne)
- creePar : User (ManyToOne)
- courrier : Courrier (ManyToOne)

#### Historique
- id : int
- action : string (255)
- details : text (nullable)
- dateAction : DateTimeImmutable
- utilisateur : User (ManyToOne)
- courrier : Courrier (ManyToOne)

#### DocumentJoint
- id : int
- nom : string (255)
- chemin : string (500)
- type : string (100)
- taille : int
- dateUpload : DateTimeImmutable
- uploadPar : User (ManyToOne)
- courrier : Courrier (ManyToOne)

#### Dossier
- id : int
- nom : string (255)
- description : text (nullable)
- dateCreation : DateTimeImmutable
- courriers : Collection<Courrier> (OneToMany)

## Workflow des Courriers

### États
- nouveau
- enregistre
- assigne
- en_cours
- en_attente
- termine
- reaffecte
- archive

### Transitions
- enregistrer : nouveau → enregistre
- assigner : enregistre → assigne
- traiter : assigne → en_cours
- mettre_en_attente : en_cours → en_attente
- reprendre : en_attente → en_cours
- terminer : en_cours → termine
- reaffecter : termine → reaffecte
- archiver : termine → archive
- reassigner : reaffecte → assigne

## Contrôleurs et Routes

### CourrierController
- /courrier : Liste des courriers (ROLE_UTILISATEUR)
- /courrier/new : Création (ROLE_UTILISATEUR)
- /courrier/{id} : Affichage (ROLE_UTILISATEUR)
- /courrier/{id}/edit : Édition (ROLE_UTILISATEUR)
- /courrier/{id} : Suppression (ROLE_ADMIN)
- /courrier/{id}/workflow/{transition} : Transition workflow (ROLE_UTILISATEUR)
- /courrier/{id}/assigner/{userId} : Assignation (ROLE_CHEF_SERVICE)
- /courrier/{id}/reaffecter/{userId} : Réaffectation (ROLE_CHEF_SERVICE)

### Autres Contrôleurs
- CategorieController : Gestion des catégories (ROLE_ADMIN)
- ServiceController : Gestion des services (ROLE_ADMIN)
- UserController : Gestion des utilisateurs (ROLE_ADMIN)
- ChefServiceController : Fonctions spécifiques chef de service (ROLE_CHEF_SERVICE)
- TacheController : Gestion des tâches
- DossierController : Gestion des dossiers
- HistoriqueController : Consultation historique
- DocumentJointController : Gestion documents joints
- SearchController : Recherche
- HomeController : Dashboard

## Sécurité

### Configuration
- Provider : entity (User, property: email)
- Firewall : main avec form_login
- Role hierarchy :
  - ROLE_CHEF_SERVICE : ROLE_UTILISATEUR
  - ROLE_ADMIN : [ROLE_CHEF_SERVICE, ROLE_UTILISATEUR]

### Contrôles d'Accès
- /dashboard : ROLE_UTILISATEUR
- /courrier : ROLE_UTILISATEUR
- /dossier : ROLE_UTILISATEUR
- /tache : ROLE_UTILISATEUR
- /historique : ROLE_UTILISATEUR
- /document-joint : ROLE_UTILISATEUR
- /categorie : ROLE_ADMIN
- /service : ROLE_ADMIN
- /user : ROLE_ADMIN
- /chef-service : ROLE_CHEF_SERVICE

## Déploiement

### Environnement de Production
- Serveur web : Apache/Nginx
- Base de données : MySQL 8.0+
- PHP : 8.2+
- Stockage fichiers : /var/courriers/ ou S3

### Configuration
- Variables d'environnement pour DB, secrets
- Permissions sur dossiers uploads
- Optimisation cache Symfony

## Évolutions Futures

- Intégration OCR pour extraction automatique de métadonnées
- API REST pour intégrations tierces
- Notifications par email/SMS
- Signature électronique
- Statistiques avancées et tableaux de bord
- Migration vers React pour le frontend
- Support multi-tenant
