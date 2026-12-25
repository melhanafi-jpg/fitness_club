# Fitness Club

Application web de gestion des inscriptions d’une salle de sport (PHP, MySQL, HTML, CSS, JavaScript).

## Équipe
- [Ayoub zahouani] : base de données
- [Sami nachate] : authentification
- [Mohamed elhanafi] : administration
- [Adam gagua] : pages publiques

## Fonctionnalités
**Visiteur** : accueil, catalogue, contact, inscription à un abonnement, création d’un compte.

**Administrateur** : connexion, liste paginée des inscriptions, modification, suppression avec confirmation, déconnexion.

**Limite actuelle** : un compte utilisateur peut être créé, mais la connexion des utilisateurs n’est pas encore disponible.

## Installation (XAMPP)
1. Copier le dossier du projet dans `htdocs`.
2. Démarrer Apache et MySQL.
3. Dans phpMyAdmin, importer `sql/base.sql` (il crée la base `fitness_club`).
4. Vérifier les identifiants dans `includes/config.php`.
5. Ouvrir http://localhost/ suivi du chemin du dossier.

## Compte de test
| Rôle | Identifiant | Mot de passe |
|---|---|---|
| Administrateur | admin | Club2026! |

## Structure du projet
- `index.php`, `catalogue.php`, `apropos.php`, `contact.php` : pages publiques
- `inscription.php` : inscription à un abonnement
- `register.php` : création d’un compte
- `login.php`, `logout.php` : connexion et déconnexion de l’administrateur
- `admin.php`, `modifier.php`, `supprimer.php` : gestion des inscriptions
- `includes/` : connexion PDO, fonctions, abonnements, en-tête et pied de page
- `css/`, `js/` : mise en forme et scripts
- `sql/base.sql` : structure et données de test
- `JOURNAL-IA.md`, `AUDIT.md` : journal de l’IA et tests

## Base de données
Tables : `abonnements`, `inscriptions`, `contacts`, `administrateurs`, `utilisateurs`.
Relation 1-N : un abonnement concerne plusieurs inscriptions (`inscriptions.id_abonnement`).

## Sécurité
- Requêtes préparées PDO pour les données saisies
- Mots de passe hachés avec `password_hash`
- Affichage échappé avec `htmlspecialchars`
- Jeton CSRF sur les formulaires POST
- Pages d’administration protégées par la session

## Usage de l’IA
Claude a servi d’assistant de résolution de problèmes : évaluation du projet, repérage et explication des erreurs.
Il a aussi fourni du code et des textes intégrés au projet : connexion administrateur, protection CSRF,
validation des formulaires, table `utilisateurs` et trame de la documentation.
Détails dans `JOURNAL-IA.md` et `AUDIT.md`.