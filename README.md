# Pokédex de poche

Une application pédagogique pour découvrir les 151 premiers Pokémon et, à terme, composer une équipe de six Pokémon. Ce projet fil rouge évolue au fil d'une formation en JavaScript, PHP, Git et Docker.

## État du projet

L'étape 1 est terminée : l'application charge les données des 151 Pokémon et les transforme dans un format adapté à l'interface. Les noms, types, capacités et descriptions sont en français ; les tailles et poids sont convertis en mètres et kilogrammes.

Les étapes suivantes ajouteront la liste des Pokémon, la recherche, le tri, les fiches détaillées et la composition d'une équipe. La persistance des données et la mise en conteneurs sont prévues pour la suite de la formation.

## Lancer le projet

Ouvre `index.html` dans ton navigateur. Une connexion Internet est nécessaire pour charger les données. À cette étape, la page indique le nombre de Pokémon chargés et affiche les informations de Carapuce.

Si le réseau bloque les données distantes, une copie est disponible dans le dossier `data/`. Pour l'utiliser, suis les indications au début de `js/data.js` et lance le projet avec un serveur local.

## Tests

Ouvre `tests.html` dans ton navigateur, puis sélectionne l'étape 1. Ses 15 tests vérifient les transformations et le chargement des données. Les tests des étapes suivantes concernent des fonctionnalités encore en cours de réalisation.

## Organisation

```text
index.html        Interface de l'application
css/style.css     Styles fournis
js/data.js        Chargement et transformation des données
js/pokedex.js     Liste, recherche, tri et fiches (étape 2)
js/team.js        Gestion de l'équipe (étape 3)
js/main.js        Initialisation de l'application
data/             Copie locale des données
tests.html        Interface des tests
tests/            Tests fournis pour les différentes étapes
```

## Ressources et crédits

- [Brief du projet](https://formation.mickaellambert.fr/projects/pokedex/) et [étape 1](https://formation.mickaellambert.fr/projects/pokedex/01-fetch/).
- Jeu de données : [pokedex-data](https://github.com/mickaellambert-training/pokedex-data), à partir de [PokéAPI](https://pokeapi.co/).
- Design adapté du [Pokédex de Ricardo Schiniegoski](https://www.figma.com/community/file/979132880663340794), sous licence CC BY 4.0.
- Pokémon et les noms des personnages sont des marques de Nintendo, Game Freak et The Pokémon Company. Ce projet est réalisé à des fins pédagogiques.
- Code sous licence MIT : voir [LICENSE](LICENSE).
