# TODO projet Niceisnice


# liens
guide de réalisation du projet : https://www-inf.telecom-sudparis.eu/COURS/CSC4101/projet/index.html 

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