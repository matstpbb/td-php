# ToDo List (Projet PHP)

Application web de gestion de tâches en PHP 8.2+ avec une base de données MySQL/MariaDB.  
Chaque utilisateur dispose de son compte et gère ses propres listes de tâches (priorités, statuts, échéances, filtres, recherche, tri et tableau de bord).

## Fonctionnalités

- **Comptes** : inscription, connexion, déconnexion, sessions sécurisées (`password_hash`, `password_verify`, renouvellement d'ID de session).
- **Listes** : affichage des listes avec nombre de tâches et pourcentage d'avancement, création, renommage, suppression (avec suppression en cascade des tâches).
- **Tâches** : ajout (titre, description, priorité, échéance), changement de statut (`À faire`, `En cours`, `Terminée`), suppression, filtres par statut/priorité, recherche par mot-clé dans le titre et tri.
- **Tableau de bord** : résumé du nombre de listes, nombre de tâches par statut et 5 prochaines tâches non terminées classées par échéance.
- **Gestion des erreurs** : messages flash de confirmation/erreur, page 404 pour toute ressource inexistante ou appartenant à un autre utilisateur.

## Architecture des dossiers

- **Pages à la racine** :
  - `index.php` : accueil (visiteur) ou tableau de bord (utilisateur connecté).
  - `inscription.php`, `connexion.php`, `deconnexion.php` : gestion des comptes.
  - `listes.php`, `liste.php`, `liste-creer.php`, `liste-renommer.php`, `liste-supprimer.php` : gestion des listes.
  - `tache-ajouter.php`, `tache-statut.php`, `tache-supprimer.php` : gestion des tâches.
- **`inc/`** (fichiers inclus partagés) :
  - `inc/demarrage.php` : démarrage commun (désactivation de l'affichage des erreurs, session, chargement des fonctions et de la connexion BDD).
  - `inc/connexion-bdd.php` : création unique de l'objet `PDO` avec gestion d'erreur (`error_log()` + message neutre).
  - `inc/fonctions.php` : fonctions utilitaires (échappement XSS, session, messages flash, libellés, filtrage et tri).
  - `inc/requetes.php` : fonctions contenant toutes les requêtes SQL préparées.
  - `inc/entete.php`, `inc/pied.php`, `inc/introuvable.php` : gabarit HTML commun et page 404.
- **`css/`** : feuille de style (`css/style.css`).
- **`sql/`** : script de création de la base de données et des données de test (`sql/todo_list.sql`).

## Schéma de la base de données

La base comporte 3 tables liées par des clés étrangères (`ON DELETE CASCADE`) :

1. **`utilisateur`** : `id` (PK), `identifiant` (UNIQUE), `mdp_hash`, `date_inscription`.
2. **`liste`** : `id` (PK), `nom`, `utilisateur_id` (FK → `utilisateur.id`), `date_creation`.
3. **`tache`** : `id` (PK), `liste_id` (FK → `liste.id`), `titre`, `description`, `priorite` (`basse`, `normale`, `haute`), `statut` (`a_faire`, `en_cours`, `termine`), `echeance`, `date_creation`.

## Installation pas à pas (WampServer)

1. **Cloner le dépôt** dans le répertoire web de WampServer (par exemple `C:\wamp64\www\td-php`) :
   ```bash
   git clone https://github.com/matstpbb/td-php.git
   ```
2. **Créer et remplir la base de données** :
   - Démarrer WampServer et ouvrir **phpMyAdmin** (`http://localhost/phpmyadmin/`).
   - Créer une base de données vide nommée **`td-php`** (interclassement `utf8mb4_unicode_ci`).
   - Sélectionner la base `td-php`, puis importer le fichier `sql/todo_list.sql` (onglet **Importer**).
3. **Vérifier les identifiants de connexion** dans `inc/connexion-bdd.php` :
   - Par défaut pour WampServer : hôte `localhost`, base `td-php`, utilisateur `root`, mot de passe vide `''`.
   - Adapter ces valeurs si votre serveur MySQL utilise un autre identifiant ou mot de passe.
4. **Lancer l'application** :
   - Ouvrir `http://localhost/td-php/` dans votre navigateur.
   - Se connecter avec un compte de test ou créer un nouveau compte via **Inscription**.

## Comptes de test fournis

- `alice` / `Alice2026!` (3 listes et 7 tâches d'exemple)
- `bob` / `Bob2026!` (1 liste et 2 tâches d'exemple)
