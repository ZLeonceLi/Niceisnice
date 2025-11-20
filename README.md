# projet_Niceisnice

**NOM :** LI  
**PRENOM :** Zifan Léonce  
**THEME :** Sortir à Nice

Ce projet fait honneur à la ville de Nice.
Les utilisateurs recenseront leurs lieux de sortie dans leurs carnets. Ils pourront créer plusieurs top listes / guides thématiques pour mettre en avant certaines adresses dans le mur des partages.

- [objet] = Lieu
- [inventaire] = Catalogue
- [galerie] = Carnet

## Modélisation

### Lieu (objet)
| Nom propriété  |    Type    |     Contraintes     | Commentaires |
| :------------- |:----------:| :------------------:| ------------:|
| id             | int        |  auto               | Identifiant unique |
| nom            | string     |  notnull            | Nom du lieu  |
| type           | string     |  notnull            | Type de lieu (bar, restaurant, musée, etc.) |
| catalogue      | Catalogue  |  notnull            | Son catalogue associé (relation ManyToOne) |
| carnets        | Carnet[]   |  nullable           | Les carnets contenant ce lieu (relation ManyToMany) |
| imageName      | string     |  nullable           | Nom du fichier image uploadé |
| imageSize      | int        |  nullable           | Taille du fichier image |
| updatedAt      | datetime   |  nullable           | Date de dernière modification de l'image |

### Catalogue (inventaire)
| Nom propriété  |    Type    |     Contraintes     | Commentaires |
| :------------- |:----------:| :------------------:| ------------:|
| id             | int        |  auto               | Identifiant unique |
| nom            | string     |  notnull            | Nom du catalogue (ex: Catalogue de Zifan) |
| lieux          | Lieu[]     |  nullable           | Collection des lieux du catalogue (relation OneToMany) |
| member         | Member     |  notnull            | Propriétaire du catalogue (relation OneToOne) |

### Carnet (galerie)
| Nom propriété  |    Type    |     Contraintes     | Commentaires |
| :------------- |:----------:| :------------------:| ------------:|
| id             | int        |  auto               | Identifiant unique |
| titre          | string     |  notnull            | Nom du guide public (ex: Top bars de Nice) |
| description    | string     |  notnull            | Présentation du guide |
| lieux          | Lieu[]     |  nullable           | Lieux mis en avant (relation ManyToMany) |
| auteur         | Member     |  notnull            | Créateur du carnet (relation ManyToOne) |
| isPublic       | boolean    |  notnull            | Carnet visible publiquement ou non |

### Member (utilisateur)
| Nom propriété  |    Type    |     Contraintes     | Commentaires |
| :------------- |:----------:| :------------------:| ------------:|
| id             | int        |  auto               | Identifiant unique |
| email          | string     |  notnull, unique    | Email utilisé pour la connexion |
| password       | string     |  notnull            | Mot de passe hashé |
| name           | string     |  notnull            | Nom d'affichage du membre |
| roles          | array      |  notnull            | Rôles de l'utilisateur (ROLE_USER, ROLE_ADMIN) |
| catalogue      | Catalogue  |  nullable           | Catalogue personnel (relation OneToOne) |
| carnets        | Carnet[]   |  nullable           | Carnets créés par le membre (relation OneToMany) |

## Relations

### Many-to-Many : Carnet ↔ Lieu
- Un Carnet peut contenir plusieurs Lieux (0..n)
- Un Lieu peut apparaître dans plusieurs Carnets (0..n)
- Permet de créer des guides thématiques avec des lieux sélectionnés

### OneToOne : Member ↔ Catalogue
- Chaque Member possède un seul Catalogue personnel (1..1)
- Chaque Catalogue appartient à un seul Member (1..1)
- Le Catalogue est l'inventaire personnel de tous les lieux d'un utilisateur

### OneToMany : Catalogue → Lieu
- Un Catalogue contient plusieurs Lieux (1..n)
- Chaque Lieu appartient à un seul Catalogue (n..1)

### OneToMany : Member → Carnet
- Un Member peut créer plusieurs Carnets (1..n)
- Chaque Carnet a un seul auteur (n..1)

## Réalisations obligatoires

1. #### Utilisation de templates pour les pages de consultation
- Consultation de lieu : `templates/lieu/show.html.twig`
- Liste des lieux d'un catalogue : `templates/catalogue/show.html.twig`
- Consultation de lieu dans un carnet : `templates/carnet/lieu_show.html.twig`
- Navigation avec liens entre pages (`index.html.twig`, `carnet/index.html.twig`, etc.)

2. #### Intégration CSS avec Bootstrap dans les templates Twig
Bootstrap est bien intégré dans `templates/base.html.twig` et utilisé dans tous les templates avec les classes Bootstrap

3. #### Ajout de l'entité [galerie] et association M-N avec [objet]
- [galerie] = Carnet
- [objet] = Lieu
- Association Many-to-Many bien configurée dans Carnet.php:30 (#[ORM\ManyToMany(targetEntity: Lieu::class)])

4. #### Fonctions CRUD pour [galeries]
Toutes les fonctions CRUD sont présentes dans `src/Controller/CarnetController.php`:
- Create : new() (ligne 83)
- Read : index() (ligne 72), show() (ligne 104)
- Update : edit() (ligne 119)
- Delete : delete() (ligne 146)

5. #### Création contextualisée d'[objet] en fonction d'[inventaire]
Dans `src/Controller/LieuController.php`, la méthode new() prend bien le Catalogue en paramètre et associe automatiquement le lieu au catalogue (ligne 75) :
$lieu->setCatalogue($catalogue);

6. #### Implémentation de l'upload d'images
VichUploaderBundle est configuré :
Configuration dans config/packages/vich_uploader.yaml
Annotations dans src/Entity/Lieu.php (#[Vich\Uploadable])
Affichage dans les templates

7. #### Implémentation de l'authentification avec documentation 
Configuration dans config/packages/security.yaml
Template de connexion : templates/login/index.html.twig
Documentation dans README.md des comptes et des rôles

## Réalisations facultatives 
1. #### Protection des routes interdites aux non-authentifiés
Dans src/Controller/LieuController.php:
- Méthode canAccessLieu() (ligne 23) vérifie l'authentification (ligne 28)
- Les utilisateurs anonymes ne peuvent pas accéder aux lieux (ligne 29: return false)

2. #### Protection de l'accès CRUD aux propriétaires des données
Dans src/Controller/CarnetController.php:
- Méthode canModifyCarnet() (ligne 54) vérifie que l'utilisateur est soit admin soit propriétaire (ligne 69)
- Appliqué dans edit() (ligne 123), delete() (ligne 150)
- Même logique dans src/Controller/LieuController.php

3. #### Gestion de l'ajout d'[objets] dans [galeries]
Dans src/Form/CarnetType.php :
- Champ lieux avec sélection multiple
- Query builder filtrant les lieux appartenant au membre connecté (lignes 28-34)
- L'utilisateur peut sélectionner uniquement ses propres lieux depuis son catalogue


#### Comptes de test disponibles

**Administrateur :**
- Email : `leonce@localhost`
- Mot de passe : `123456`
- Rôle : ROLE_ADMIN
- Accès complet à toutes les fonctionnalités

**Utilisateurs normaux :**

- Email : `laura@localhost`
  - Mot de passe : `123456`
  - Rôle : ROLE_USER

- Email : `elisa@localhost`
  - Mot de passe : `123456`
  - Rôle : ROLE_USER

## Fonctionnalités

### Upload d'images
- Bundle : VichUploaderBundle
- Mapping : `lieux`
- Destination : `public/images/lieux/`
- Namer : SmartUniqueNamer (génère des noms uniques)

### Authentification
- Gestion des utilisateurs avec Symfony Security
- Login par email et mot de passe
- Contrôle d'accès basé sur les rôles (ROLE_USER, ROLE_ADMIN)
- Protection des routes et des données par propriétaire

### Contrôles d'accès
- **Carnets privés** : accessibles uniquement par leur auteur et les admins
- **Carnets publics** : accessibles par tous
- **Lieux** : accessibles uniquement via leur catalogue (propriétaire) ou via les carnets publics
- **CRUD** : modifications réservées aux propriétaires des données et aux admins

