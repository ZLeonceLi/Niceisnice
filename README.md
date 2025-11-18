# projet_Niceisnice

**NOM :** LI  
**PRENOM :** Zifan  
**THEME :** Sortir à Nice

Ce projet fait honneur à la ville de Nice.
Les utilisateurs recenseront leurs lieux de sortie dans leur Carnet de Nice. Ils pourront créer plusieurs top listes / guides thématiques pour mettre en avant certaines adresses dans le mur des partages.

- [objet] = Lieu
- [inventaire] = Catalogue
- [galerie] = Carnet

## Modélisation

### Lieu
| Nom propriété  |    Type    |     Contraintes     | Commentaires |
| :------------- |:----------:| :------------------:| ------------:|
| nom            | string     |  notnull            | Nom du lieu  |
| type           | string     |  notnull            | (bar, restaurant, musée, etc.) |
| catalogue      | Catalogue  |  notnull            | Son catalogue associé |
| carnets        | Carnet[]   |  notnull            | Les carnets contenant ce lieu |
| address        | string     |  nullable           | (optionel) Adresse complète |
| rating         | int        |  nullable           | (optionel) Note sur /5 |
| description    | string     |  nullable           | (optionel) Infos |
| photo          | string     |  nullable           | (optionel) nomURL ou chemin de l'image |

### Catalogue
| Nom propriété  |    Type    |     Contraintes     | Commentaires |
| :------------- |:----------:| :------------------:| ------------:|
| nom            | string     |  notnull            | Nom du carnet (ex: Carnet de Zifan)|
| user_id        | int        |  notnull            | Propriétaire du carnet |

### Carnet
| Nom propriété  |    Type    |     Contraintes     | Commentaires |
| :------------- |:----------:| :------------------:| ------------:|
| titre          | string     |  notnull            | Nom du guide public (ex : Top bar de Nice) |
| Description    | string     |  nullable           | Présentation du guide |
| lieux          | Lieu[]     |  notnull            | Lieux mis en avant |
| auteur_id      | int        |  notnull            | Créateur du partage |
| isPublic       | bloolean   |  default=true       | Galerie visible publiquement ou non |

## Relations

- Many-to-Many entre Carnet et Lieu
        - Un Carnet peut contenir plusieurs Lieux.
        - Un Lieu peut apparaître dans plusieurs Carnets.
- One to one entre Catalogue et User
        - Chaque User possède un seul Catalogue personnel.
        - Chaque Catalogue appartient à un seul User.
- One to many entre Catalogue et Lieu



## Commandes de base symphony
- lancer le serveur Web : *symfony server:start*

- En cas de soucis, on peut recréer la base de données (à vide) :
suppression de la base (*symfony console doctrine:database:drop --force*)
re-création de la base (*symfony console doctrine:database:create*),
re-création du schéma (*symfony console doctrine:schema:create*)

- Créez un fichier de base de données SQLite (vide), en exécutant la commande suivante : symfony console doctrine:schema:create --dump-sql ; symfony console doctrine:database:create ; ls -l *.sqlite

- Ajout de l’entité (par ex. [inventaire]) avec ses propriétés mono-valuées minimales.
Appel à make:entity pour générer le nouveau code PHP 
Application des changements sur le schéma de la base (commandes doctrine:database et doctrine:schema…)
Ajout dans le code PHP des Fixtures du code de chargement de données de tests minimales (via yield, etc.)
Chargement des nouvelles données de tests pour cette entité, pour vérifier que ça fonctionne (avec fixtures:load)


## avancé 
à faire : 13