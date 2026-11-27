# ToDo List (Projet PHP)

Application web de gestion de tâches en PHP 8.2+ avec une base de données MySQL/MariaDB.  
Chaque utilisateur dispose de son compte et gère ses propres listes de tâches (priorités, statuts, échéances, filtres et tableau de bord).

## Architecture des dossiers

- `index.php` (et futures pages à la racine) : écrans et actions de l'application.
- `inc/` : fichiers inclus partagés :
  - `inc/demarrage.php` : démarrage commun (session, désactivation de l'affichage des erreurs, chargement des fonctions et de la connexion BDD).
  - `inc/connexion-bdd.php` : création unique de l'objet `PDO` avec gestion d'erreur (`error_log()` + message neutre).
  - `inc/fonctions.php` : fonctions utilitaires (échappement XSS, session, messages flash, libellés).
  - `inc/requetes.php` : fonctions contenant les requêtes SQL préparées.
  - `inc/entete.php` et `inc/pied.php` : gabarit HTML commun (en-tête avec menu et pied de page).
- `css/` : feuilles de style (`css/style.css`).
- `sql/` : script de création de la base de données et des données de test (`sql/todo_list.sql`).

## Schéma de la base de données

La base comporte 3 tables liées par des clés étrangères (`ON DELETE CASCADE`) :

1. **`utilisateurs`** : `id` (PK), `identifiant` (UNIQUE), `mot_de_passe`, `date_creation`.
2. **`listes`** : `id` (PK), `utilisateur_id` (FK → `utilisateurs.id`), `nom`, `date_creation`.
3. **`taches`** : `id` (PK), `liste_id` (FK → `listes.id`), `titre`, `description`, `echeance`, `priorite` (`basse`, `normale`, `haute`), `statut` (`a_faire`, `en_cours`, `termine`), `date_creation`.

## Installation en local (WampServer)

1. **Cloner le dépôt** dans le répertoire web de WampServer (par exemple `C:\wamp64\www\td-php`) :
   ```bash
   git clone https://github.com/matstpbb/td-php.git
   ```
2. **Créer la base de données** :
   - Ouvrir **phpMyAdmin**.
   - Créer une base vide nommée `todo_list` (interclassement `utf8mb4_unicode_ci`).
   - Importer le fichier `sql/todo_list.sql` dans cette base.
3. **Vérifier la connexion** dans `inc/connexion-bdd.php` (par défaut pour WampServer : hôte `localhost`, base `todo_list`, utilisateur `root`, mot de passe vide).
4. **Lancer l'application** : ouvrir `http://localhost/td-php/` dans le navigateur.

## Comptes de test fournis

- `alice` / `Alice2026!`
- `bob` / `Bob2026!`
