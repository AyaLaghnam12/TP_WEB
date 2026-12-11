# Travaux pratiques Web

Exercices de programmation web en **HTML, JavaScript et PHP** : structuration de pages, formulaires, manipulation du DOM, sessions, cookies et initiation au CRUD.

## Découvrir les exercices

La [galerie des démos](https://ayalaghnam12.github.io/TP_WEB/) donne accès aux exercices **HTML et JavaScript uniquement**. Elle ne déploie ni PHP, ni base de données.

| Démonstration | Ce que l’on peut essayer | Source |
| --- | --- | --- |
| Liste de tâches | Ajouter, terminer et filtrer des tâches ; retrouver leur état après rechargement | [Exercice 6](Java%20Script/execice6.html) |
| Validation de formulaire | Afficher les erreurs de saisie et vérifier les champs avant validation | [Exercice 5](Java%20Script/Exercice5.html) |
| Gestion d’équipe | Manipulation d’une liste avec JavaScript | [Exercice 4](Java%20Script/Exercice4.html) |
| Tableaux HTML | Tableaux de présentation et planning | [Planning](HTML/Exercice%203/tableau2.html) |

## Lancer les démos en local

Prérequis : Python 3 et un navigateur récent. Depuis la racine du dépôt :

```bash
git clone https://github.com/AyaLaghnam12/TP_WEB.git
cd TP_WEB
python3 -m http.server 8000 --bind 127.0.0.1
```

Ouvrir **http://127.0.0.1:8000/**. Le serveur Python sert uniquement des fichiers : il **n’exécute pas PHP**. Ne pas l’exposer sur Internet, car il peut rendre le code PHP téléchargeable.

### Parcours de démonstration

1. Ouvrir la liste de tâches depuis la galerie.
2. Ajouter une tâche, puis recharger la page : son texte doit rester présent grâce au `localStorage` du navigateur.
3. Terminer la tâche et choisir « Complétées », puis « Non complétées » pour comparer les filtres.
4. Ouvrir le formulaire et cliquer sur « M’inscrire » à vide pour afficher les erreurs.
5. Utiliser uniquement des données fictives : ce formulaire est un exercice côté navigateur, sans inscription sur un serveur.

## Organisation

```text
HTML/          Listes, liens, tableaux et formulaires
Java Script/   Exercices DOM, validation et liste de tâches
PHP/           Sessions, cookies et exemple de gestion de livres
index.html     Galerie des exercices statiques
```

Les noms et chemins d’origine sont conservés pour rester cohérents avec les travaux pratiques.

## Exercices PHP : état actuel

Ils nécessitent un serveur PHP ; l’exercice de livres utilise aussi MySQL et PDO MySQL. Les points d’entrée se trouvent dans `PHP/Exercice1/connexion.php`, `PHP/Exercice2/cookie_ajout.php` et `PHP/Exercice3/index.php`.

**Le CRUD de livres n’est pas prêt à lancer tel quel** : `PHP/Exercice3/index.php` utilise `_DIR_` au lieu de `__DIR__` et référence `controllers/LivreController.php`, alors que le dossier publié est `Contollers/livrecontroller.php`. La configuration attend une base `crud_livres`, mais aucun script SQL n’est fourni. La connexion se configure dans `PHP/Exercice3/BDD/connexion.php`.

Les exercices PHP ne font donc pas partie de la démo publique. Leur exécution n’est pas vérifiée ici.

## Limites connues

- Exercices pédagogiques, pas une application de production.
- La liste de tâches utilise la clé générique `tasks` du stockage local ; pas de compte ni de synchronisation. Une tâche terminée ne peut plus être supprimée depuis cette interface ; son horodatage est recréé au chargement.
- Certaines pages HTML d’origine pointent vers des fichiers absents (`video.mp4`, `test.html`) ou comportent des liens d’exercice non résolus. La galerie privilégie les pages autonomes.
- La validation JavaScript ne remplace pas une validation serveur.

## Publication de la galerie

GitHub Pages utilise une branche **`gh-pages` séparée**, contenant seulement `index.html`, `HTML/`, `Java Script/` et `.nojekyll`. La branche `main` conserve les sources complètes. Cette séparation évite de rendre les sources PHP téléchargeables depuis le site de démonstration.

Pour actualiser la démo, reporter les seuls fichiers statiques modifiés dans `gh-pages`, puis pousser cette branche. Ne pas y copier `PHP/`, de dump SQL ou de fichier de configuration. Aucun workflow personnalisé n’est nécessaire ; la publication est assurée par GitHub Pages depuis la branche.

[Retour au portfolio](https://github.com/AyaLaghnam12)
